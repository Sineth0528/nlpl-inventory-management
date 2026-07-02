<?php
require('header.php');
if (isset($_GET['id']) && $_GET['id'] != '') {

    $empno = get_safe_value($con, $_GET['id']); //empno

    //item query
    $res = mysqli_query($con, "select a.* , b.categorie as itemcat , b.inventoryId as itemid from assign_product a
                                left join item b on a.item_serial=b.serial
                                where a.empno = '$empno' AND `status` = '1'");

    //emp details
    $emp_query = mysqli_query($con, "SELECT * FROM user WHERE epfno = '$empno'");
    $emp_row   = mysqli_fetch_assoc($emp_query);
}




?>
<main>
    <div class="container-fluid px-4">
        <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
        <h1 class="mt-4">&nbsp;</h1>
        <div class="card mb-4">
            <div class="card-body">

                <div class="container">
                    <h6>EPF NO: <?php echo $empno ?></h6>
                    <h6>Name: <?php echo $emp_row['fname'] . " " . $emp_row['lname'] ?></h6>
                    <h6>Department: <?php echo $emp_row['department'] ?></h6>
                </div>
            </div>
            <hr>


            <div class="card-body">
                <!-- assign_item -->
                <?php if (mysqli_num_rows($res) > 0) { ?>
                    <h5 style="text-align: center;">USING ITEM</h5>
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Inventory ID</th>
                                <th>Item Serial</th>
                                <th>Categorie</th>
                                <th>Item Issue Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <form action="selected_item_assign_pdf.php" method="post">
                                <input type="text" name="epf" value="<?php echo $empno ?>" hidden>
                                <tr>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        $x = 1;
                                        if ($row['checkremovesoft'] != "0") { ?>
                                            <td><input type="checkbox" id="item<?php echo $x ?>" name="items[]" value="<?php echo $row['item_serial'] ?>"></td>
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
                                        <?php
                                        }
                                        ?>
                                </tr>

                            <?php
                                        $x++;
                                    } ?>

                        </tbody>
                    </table>

                    <input type="submit" value="Submit">
                    </form>
                <?php } ?>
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