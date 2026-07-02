<?php
require("connection.php");
require("function.php");

$removedate = date('Y-m-d');

if (isset($_POST['action']) && $_POST['action'] == 'tostock') {
    $item_id = $_POST['item_id'];

    $res = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE `id`= '$item_id' ");
    $row = mysqli_fetch_assoc($res);

    $sparepartsid = $row['itempart_id'];

    if ($sparepartsid == NULL) {
        $check_warrenty_send_query = mysqli_query($con, "SELECT * FROM to_vendor_include_s_part WHERE spare_part_id = '$item_id' AND status = '1'");
        $count_check_warrenty_send = mysqli_num_rows($check_warrenty_send_query);

        if ($count_check_warrenty_send == 0) {
            $inventoryId = getlastinventoryid($con); //call function
?>


            <!-- <div class="card-body input-group">
            <input type="text" name="serial_no" id="serial_no" class="form-control">
            <button type="button" class="btn btn-success" id="add_new_serial">Add Serial</button>
        </div>

        <div class="card-body input-group">
            <input type="text" name="modelname" id="modelname" class="form-control">
            <button type="button" class="btn btn-success" id="add_new_modelname">Add Model Name</button>
        </div> -->

            <hr>
            <h5>Add Details</h5>
            <div class="form-group row">

                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                    <input class="form-control form-control-sm" type="text" name="name" id="name" />
                    <label>Model Name</label>
                </div>

                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                    <input class="form-control form-control-sm" type="text" name="serial_no" id="serial_no" value="<?php echo $inventoryId ?>" required />
                    <label>Serial</label>
                </div>

                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                    <input class="form-control form-control-sm" type="hidden" name="sitemid" id="sitemid" value="<?php echo $item_id ?>" />
                </div>

            </div>
            <br>
            <div class="form-group row">

                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                    <input class="form-control form-control-sm" type="text" name="manufac" id="manufac" />
                    <label>Manufacturer</label>
                </div>
            </div>

            <br>
            <button type="button" class="btn btn-success" id="add_new_serial">Add</button>

<?php

        } else {
            echo "<script>alert('Cant to stock! Because S.Part warrenty sended!')</script>";
        }
    } else {

        $check_warrenty_send_query = mysqli_query($con, "SELECT * FROM job_spareparts WHERE sparepart_id = '$sparepartsid' AND add_date IS NULL");
        $count_check_warrenty_send = mysqli_num_rows($check_warrenty_send_query);

        if ($count_check_warrenty_send == 0) {

            mysqli_query($con, "UPDATE `item_specifiaction` SET `status`='0' , remove_date = '$removedate' WHERE itempart_id = '$sparepartsid'");
            mysqli_query($con, "UPDATE `spare_parts` SET status = '1' WHERE id='$sparepartsid' ");

            echo 1;
        } else {
            echo "<script>alert('Cant to stock! Because S.Part warrenty sended!')</script>";
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'add_serial') {

    $item_id = $_POST['item_id'];
    $serial_key = $_POST['serial_no'];
    $name = $_POST['name'];
    $manufac = $_POST['manufac'];

    $res      = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE id = '$item_id' ");
    $row      = mysqli_fetch_assoc($res);

    $mainserial = $row['item_serial'];
    $specifiaction = $row['description'];
    $categorie = ucfirst($row['item_part']);
    $type = "Used";
    $inventoryId = getlastinventoryid($con); //call function

    //add serial query
    $test = mysqli_query($con, "INSERT INTO `spare_parts`(`name`, `serial`, `mainserial`, `specifiaction`, `categorie`, `type`, `date`, `manufacture`, `status` , `inventoryId`) 
    VALUES ('$name','$serial_key','$mainserial','$specifiaction','$categorie','$type','$removedate','$manufac','1' , '$inventoryId')");
    mysqli_query($con, "UPDATE `item_specifiaction` SET status = '0' , remove_date='$removedate' WHERE `id` = '$item_id' ");
    if ($test) {
        echo 1;
    }
}


?>