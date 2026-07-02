<?php
require("connection.php");
require("function.php");

$removedate = date('Y-m-d');

if (isset($_POST['action']) && $_POST['action'] == 'towaste') {
    $item_id = $_POST['item_id'];

    $res = mysqli_query($con, "SELECT `itempart_id` FROM `item_specifiaction` WHERE `id`= '$item_id' ");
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
                    <input class="form-control form-control-sm" type="text" name="serial_no" id="serial_no" value="<?php echo $inventoryId ?>" required />
                    <label>Add Serial</label>
                </div>

                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                    <input class="form-control form-control-sm" type="text" name="modelname" id="modelname" />
                    <label>Add Model Name</label>
                </div>

                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                    <input class="form-control form-control-sm" type="hidden" name="sitemid" id="sitemid" value="<?php echo $item_id ?>" />
                </div>
            </div>
            <br>
            <button type="button" class="btn btn-danger" id="add_new_serial">Remove</button>

<?php

        } else {
            echo "<script>alert('Cant ewaste! Because S.Part warrenty sended!')</script>";
        }
    } else {

        $check_warrenty_send_query = mysqli_query($con, "SELECT * FROM job_spareparts WHERE sparepart_id = '$sparepartsid' AND add_date IS NULL");
        $count_check_warrenty_send = mysqli_num_rows($check_warrenty_send_query);

        if ($count_check_warrenty_send == 0) {

            $res          = mysqli_query($con, "SELECT * FROM spare_parts WHERE id = '$sparepartsid' ");
            $row          = mysqli_fetch_assoc($res);

            $category     = $row['categorie'];
            $name         = "Spare Part";
            $serial_key   = $row['serial'];
            $modelname    = $row['name'];


            mysqli_query($con, "INSERT INTO `ewaste`(`category`, `name`, `serialkey`, productkey, `date`) 
              VALUES ('$category','$name','$serial_key', '$modelname' , '$removedate')");
            mysqli_query($con, "UPDATE `spare_parts` SET available = '0' WHERE id = '$sparepartsid' ");
            mysqli_query($con, "UPDATE `item_specifiaction` SET status = '0' , remove_date='$removedate' WHERE `id` = '$item_id' ");

            echo 1;
        } else {
            echo "<script>alert('Cant ewaste! Because S.Part warrenty sended!')</script>";
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'add_serial') {
    $serial_key = $_POST['serial_no'];
    $item_id = $_POST['item_id'];
    $modelname = $_POST['modelname'];

    $res      = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE id = '$item_id' ");
    $row      = mysqli_fetch_assoc($res);

    $category = $row['item_part'];
    $name     = "Spare Part";

    //add serial query
    $test = mysqli_query($con, "INSERT INTO `ewaste`(`category`, `name`, `serialkey`,productkey, `date` , reason) 
                                VALUES ('$category','$name','$serial_key','$modelname','$removedate' , 'Broken')");
    mysqli_query($con, "UPDATE `item_specifiaction` SET status = '0' , remove_date='$removedate' WHERE `id` = '$item_id' ");
    if ($test) {
        echo 1;
    }
}


?>