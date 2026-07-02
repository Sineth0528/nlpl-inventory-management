<?php
require('header.php');
if (isset($_GET['id']) && $_GET['id'] != '') {

    $empno = get_safe_value($con, $_GET['id']); //empno

    //item query
    $res = mysqli_query($con, "select a.* , b.categorie as itemcat , b.inventoryId as itemid, c.softpackage, c.productkey, c.status as checkremovesoft from assign_product a
                                left join item b
                                on a.item_serial=b.serial
                                LEFT JOIN assign_software c ON a.item_serial = c.item_serial
                                where a.empno = '$empno'");

    //software query emp wise
    $restwo = mysqli_query($con, "SELECT * FROM assign_software WHERE empno = '$empno'");

    //emp details
    $emp_query = mysqli_query($con, "SELECT * FROM user WHERE epfno = '$empno'");
    $emp_row   = mysqli_fetch_assoc($emp_query);

    //free software
    if (isset($_POST['updatefree'])) {

        //check all check off
        if (empty($_POST['chkl'])) {
            mysqli_query($con, "UPDATE user_writes SET status = '0' WHERE epfno = '$empno'");
            echo "<script>window.location.href='userused.php;</script>";
        } else {
            $free = $_POST['chkl'];
            //check deactive checkboxes
            $get_free_query = mysqli_query($con, "SELECT * FROM user_writes WHERE epfno = '$empno'");
            while ($row = mysqli_fetch_assoc($get_free_query)) {
                $name = $row['name'];
                $matchingItems = array_filter($free, function ($item) use ($name) {
                    // Case-insensitive search (change to '===' for case-sensitive)
                    return stripos($item, $name) !== false;
                });

                // Convert the matching items to a new array or do further processing
                $matchingItems = array_values($matchingItems); // Re-index the array if needed

                if (empty($matchingItems)) {
                    // Matching items were found
                    mysqli_query($con, "UPDATE user_writes SET status = '0' WHERE name = '$name' and epfno = '$empno'");
                }
            }

            //check and insert
            foreach ($free as $item) {
                //check if avialabe or not
                $check_free_query = mysqli_query($con, "SELECT * FROM user_writes WHERE epfno = '$empno' AND name = '$item'");
                if (mysqli_num_rows($check_free_query) == 0) {
                    //if not input tabel
                    mysqli_query($con, "INSERT INTO user_writes(epfno, name) VALUES('$empno', '$item')");
                } else {
                    mysqli_query($con, "UPDATE user_writes SET status = '1' WHERE epfno = '$empno' AND name = '$item'");
                }
            }
            echo "<script>window.location.href='userused.php;</script>";
        }
    }
}





?>
<main>
    <div class="container-fluid px-4">
        <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
        <h1 class="mt-4">&nbsp;</h1>
        <div class="card mb-4">
            <!-- <div class="card-body">

                <form method="POST" action="formhandle.php">
                    <div>
                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getuserused"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save <?php echo "EMP " . $empno ?> Used Items details</button>
                    </div>
                </form>
                <hr>
            </div> -->
            <div class="card-body">

                <div class="container">
                    <form method="POST" action="formhandle.php">
                        <div>
                            <button style='float: right;' class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getitemexel">
                                <i class="fa fa-arrow-down" aria-hidden="true"></i> Save as PDF
                            </button>
                        </div>
                    </form>

                    <h6>EPF NO: <?php echo $empno ?></h6>
                    <h6>Name: <?php echo $emp_row['fname'] . " " . $emp_row['lname'] ?></h6>
                    <h6>Department: <?php echo $emp_row['department'] ?></h6>

                    <hr>

                    <!-- free software start -->

                    <form action="" method="POST">
                        <div class="row">
                            <h5>Select Free Software</h5>
                            <?php
                            $get_free_soft_query = mysqli_query($con, "SELECT * FROM free_software WHERE status = '1'");
                            while ($get_free_soft_row = mysqli_fetch_assoc($get_free_soft_query)) {
                                $name = $get_free_soft_row['name'];

                                //to checked to buttons
                                $chk_btn = mysqli_query($con, "SELECT * FROM user_writes WHERE epfno = '$empno' AND name = '$name' AND status = '1'")

                            ?>
                                <div class="col-12 col-md-6 col-lg-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="checkbox1" name="chkl[ ]" value="<?php echo $name; ?>" <?php echo (mysqli_num_rows($chk_btn) == 1) ? "checked" : ""; ?>>
                                        <label class="form-check-label" for="checkbox1"><?php echo $name ?></label>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary btn-sm" name="updatefree">UPDATE</button>
                    </form>

                    <!-- free software end -->
                </div>
            </div>
            <hr>


            <div class="card-body">
                <!-- assign_item -->
                <?php if (mysqli_num_rows($res) > 0) { ?>
                    <h5 style="text-align: center;">USING ITEM</h5>
                    <table id="userusedtabel" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Inventory ID</th>
                                <th>Item Serial</th>
                                <th>Categorie</th>
                                <th>Item Issue Date</th>
                                <th>Item Remove Date</th>
                                <th>Package</th>
                                <th>Productkey</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <?php
                                while ($row = mysqli_fetch_assoc($res)) {

                                    if ($row['checkremovesoft'] != "0") { ?>
                                        <td><?php
                                            $check = $row['status'];
                                            if ($check == 0) {
                                                echo "Used";
                                            } else {
                                                echo "Using";
                                            }
                                            ?>
                                        </td>

                                        <td><?php
                                            $check = $row['type'];
                                            if ($check == 'item') {
                                                echo $row['itemid'];
                                            } else {
                                                echo $row['spareid'];
                                            }
                                            ?>
                                        </td>

                                        <td><?php echo $row['item_serial'] ?></td>

                                        <td><?php
                                            $check = $row['type'];
                                            if ($check == 'item') {
                                                echo $row['itemcat'];
                                            } else {
                                                echo $row['sparecat'];
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo $row['issuedate'] ?></td>
                                        <td><?php echo $row['removedday'] ?></td>
                                        <td><?php echo $row['softpackage'] ?></td>
                                        <td><?php echo $row['productkey'] ?></td>
                                    <?php
                                    }
                                    ?>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                <?php }
                if (mysqli_num_rows($restwo) > 0) { ?>
                    <br>
                    <hr>
                    <h5 style="text-align: center;">USING SOFTWARE</h5>
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Package Name</th>
                                <th>Product Key</th>
                                <th>Issue Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                            <?php
                            while ($rowtwo = mysqli_fetch_assoc($restwo)) {
                                echo "<td>" . $rowtwo['softpackage'] . "</td>";
                                echo "<td>" . $rowtwo['productkey'] . "</td>";
                                echo "<td>" . $rowtwo['issuedate'] . "</td>";
                            }
                            echo "</tr>";
                        } ?>
                        </tbody>
                    </table>
            </div>
        </div>
    </div>
</main>


<script>
    function myConfirm() {
        var result = confirm("Want to delete?");
        if (result) {
            return true;
        } else {
            return false;
        }
    }
</script>

<?php
require('footer.php');
?>