<?php
require('header.php');



if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']);
    $_SESSION['id'] = $id;

    $itemquery = mysqli_query($con, "SELECT * FROM item WHERE id = '$id'");
    $itemres = mysqli_fetch_assoc($itemquery);
    $serial = $itemres['serial'];
    $itemid = $itemres['id'];
}

if (isset($_GET['showtype']) && $_GET['showtype'] != '') {
    $ewaste =  $_GET['showtype'];
} else {
    $ewaste = false;
}

if (isset($_POST['addspec'])) {
    $cat = $_POST['cat'];
    $spec = $_POST['spec'];
    $date = date('Y-m-d');
    $query = mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`, `status`)
     VALUES ('$serial','$cat','$spec','$date','1')");
    echo "<script> alert('Data Added! Thank You'); window.location.href='itemspec.php?id= " . $id . "'; </script>";
    die();
}

//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $specid = get_safe_value($con, $_GET['specid']);
        $spec_query = mysqli_query($con, "DELETE FROM `item_specifiaction` WHERE id= '$specid'");
    }

    //cant pass id that is why make session id 
    if ($spec_query) {
        $id = $_SESSION['id'];
        echo "<script> alert('Spec Removed! Thank You'); window.location.href='itemspec.php?id= " . $id . "'; </script>";
    }
}

?>

<div class="card-body">

    <main>
        <a href="item.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
        <div class="container">
            <div class="row justify-content-left">


                <div class="row justify-content-center">
                    <div class="col-lg-11">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <!-- show more details about item -->
                                <?php
                                echo "<h6 style='float: right; color: #2E8B57;'> ID: " . $itemres['inventoryId']  . "</h6>";
                                echo "<h6> Item: " . $itemres['model'] . " - " . $itemres['model_number'] . " (" . $serial . ") </h6>";
                                ?>

                                <h6>
                                    <?php
                                    if ($itemres['price'] <> null) {
                                        echo "Price: " .  number_format((float)$itemres['price'], 2) . '&nbsp' . '|' . '&nbsp';
                                        echo "<br>";
                                    }

                                    if ($itemres['purchased_date'] <> null) {
                                        echo "Purchased_Date: " . $itemres['purchased_date'] . '&nbsp' . '|' . '&nbsp';
                                        echo "<br>";
                                    }

                                    if ($itemres['vendor'] <> null) {
                                        echo "Vendor: " . $itemres['vendor'];
                                        echo "<br>";
                                    }

                                    if ($itemres['venue'] <> null) {
                                        echo "Venue: " . $itemres['venue'];
                                        echo "<br>";
                                    }
                                    ?>
                                </h6>

                                <?php
                                if ($itemres['extranote'] <> null) {
                                ?>
                                    <h6><?php
                                        echo "Extra Note: " . $itemres['extranote'];
                                        echo "<hr>";
                                    }
                                        ?>
                                    </h6>
                                    <!-- End show more details about item -->

                                    <!-- Start Item spec show -->
                                    <?php
                                    if ($itemres['categorie'] == 'Desktops' || $itemres['categorie'] == 'Laptops' || $itemres['categorie'] == 'APPLE SYSTEM' || $itemres['categorie'] == 'NAS' || $itemres['categorie'] == 'Virtual Server') {
                                    ?>
                                        <hr>
                                        <h6> Item Spec: </h6> <br>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Item Part</th>
                                                    <th>Description</th>
                                                    <th>Add Date</th>
                                                    <th>Remove Date</th>
                                                    <th>Update Date</th>
                                                    <th>Status</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>

                                                    <?php
                                                    $res    = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE `item_serial`= '$serial' ORDER BY item_part ASC ");
                                                    while ($row = mysqli_fetch_assoc($res)) { ?>

                                                        <td><?php echo ucfirst($row['item_part'])  ?></td>
                                                        <td><?php echo $row['description'] ?></td>
                                                        <td><?php echo $row['add_date'] ?></td>
                                                        <td><?php echo $row['remove_date'] ?></td>
                                                        <td><?php echo $row['update_date'] ?></td>
                                                        <td><?php
                                                            if ($row['status'] == 1) {
                                                                echo "Include";
                                                            } else {
                                                                echo "Removed";
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php echo "<a style='color:red;' onclick='return myConfirm();'  href='?type=delete&specid=" . $row['id'] . "'> 
                                                                <i class='fa fa-times' aria-hidden='true'></i>
                                                                </a>"; ?>
                                                        </td>
                                                </tr>
                                            <?php } ?>

                                            <tr>
                                                <?php
                                                if ($ewaste == "spareewaste") {
                                                    $ewastespare = mysqli_query($con, "SELECT * FROM ewaste WHERE lastuser = '$serial' ");
                                                    while ($ewaterow = mysqli_fetch_assoc($ewastespare)) { ?>
                                                        <td><?php echo ucfirst($ewaterow['category'])  ?></td>
                                                        <td><?php echo ucfirst($ewaterow['category'])  ?></td>
                                                        <td><?php echo  " - " ?></td>
                                                        <td><?php echo $ewaterow['date'] ?></td>
                                                        <td><?php echo $ewaterow['date'] ?></td>
                                                        <td><?php echo "Removed" ?></td>
                                            </tr>
                                    <?php }
                                                } ?>


                                            </tbody>
                                        </table>

                                        <!-- end Item spec show -->
                                        <?php if ($ewaste != "ewaste") { ?>
                                            <!-- Start add Item spec -->
                                            <hr>
                                            <form action="" method="POST">
                                                <div class="form-group row">
                                                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">

                                                        <?php
                                                        //check nas and show select
                                                        if ($itemres['categorie'] == 'NAS' || $itemres['categorie'] == 'Virtual Server') { ?>
                                                            <select class="form-control" name="cat">
                                                                <option value="Ram"> Ram </option>
                                                                <option value="Processor"> Processor </option>
                                                                <option value="HDD"> HDD </option>
                                                            </select>
                                                        <?php
                                                        } else { ?>
                                                            <select class="form-control" name="cat">
                                                                <option value="Ram"> Ram </option>
                                                                <option value="Processor"> Processor </option>
                                                                <option value="HDD"> HDD </option>
                                                                <option value="SDD"> SDD </option>
                                                                <option value="DVD"> DVD </option>
                                                            </select>
                                                        <?php
                                                        } ?>
                                                        <label>Categorie</label>
                                                    </div>

                                                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                        <input class="form-control form-control-sm" type="text" name="spec" required />
                                                    </div>
                                                </div>

                                                <br>
                                                <button class="btn btn-primary" type="submit" name="addspec">Submit</button>
                                            </form>
                                    <?php }
                                    } ?>

                                    <!-- end add Item spec -->

                                    <!-- Assign software assign start -->
                                    <?php

                                    $sofres = mysqli_query($con, "SELECT * FROM assign_software WHERE item_serial = '$serial' AND `status` = '1'");
                                    if (mysqli_num_rows($res) > 0) { ?>
                                        <hr>
                                        <h6 style="text-align: center;">USING SOFTWARE</h6>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Package</th>
                                                    <th>Productkey</th>
                                                    <th>Issue Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <?php
                                                    while ($row = mysqli_fetch_assoc($sofres)) { ?>
                                                        <td><?php echo $row['softpackage'] ?></td>
                                                        <td><?php echo $row['productkey'] ?></td>
                                                        <td><?php echo $row['issuedate'] ?></td>
                                                </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php } ?>
                                    <!-- Assign software assign end -->


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function myConfirm() {
        var result = confirm(" Want to Remove?");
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