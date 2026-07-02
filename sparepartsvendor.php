<?php
require('header.php');
if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']); //sparepart_id
    $jobid = get_safe_value($con, $_GET['jobid']);

    //spare part tabel query for fetchdata
    $sparepartsquery = mysqli_query($con, "SELECT * FROM `spare_parts` WHERE id = '$id'");
    $sparepartsrow = mysqli_fetch_assoc($sparepartsquery);

    //to get item serial
    $itemquery = mysqli_query($con, "SELECT productid FROM jobs WHERE id = '$jobid'");
    $itemrow = mysqli_fetch_assoc($itemquery);
}

//add vendor to db
if (isset($_POST['addvendor'])) {
    $vendor = $_POST['vendors'];
    $date = date('Y-m-d');

    $insertquery = mysqli_query($con, "INSERT INTO `job_spareparts`(`sparepart_id`, `vendor`, job_id , `send_date`) 
    VALUES ('$id','$vendor','$jobid','$date')");

    if ($insertquery) {
        echo "<script> alert('Done!'); window.location.href='partpending.php?id=" . $jobid . "';</script>";
    } else {
        echo "<script> alert('Not Done!'); window.location.href='partpending.php?id=" . $jobid . "';</script>";
    }
}


//add same spare part to item
if (isset($_POST['same_spare_part'])) {
    $date = date('Y-m-d');

    //update_date (job_spareparts tabel)
    mysqli_query($con, "UPDATE `job_spareparts` SET `add_date`='$date' WHERE `sparepart_id`='$id' ");

    echo "<script> alert('Done!'); window.location.href='partpending.php?id=" . $jobid . "';</script>";
}

//add new spareparts
if (isset($_POST['addspareparts'])) {

    $serial = $_POST['serial'];
    $name = $_POST['name'];
    $maufac = $_POST['manufacture'];
    $date = date('Y-m-d');
    $spec = $sparepartsrow['specifiaction'];
    $cat = $sparepartsrow['categorie'];
    $startlic = $sparepartsrow['startlicence'];
    $endlic = $sparepartsrow['endlicene'];
    $price = $sparepartsrow['price'];
    $type = "New";
    $vendor = $sparepartsrow['vendor'];
    $itemserial = $itemrow['productid']; //get serial key of main item
    $inventoryId = getlastinventoryid($con); //call function

    //insert new sparepart (spare_parts tabel)
    mysqli_query($con, "INSERT INTO `spare_parts`(`name`, `serial`, `specifiaction`, `categorie`, `type`, `date`, `startlicence`, `endlicene`, `price`, `manufacture`, `vendor`, `status` , `inventoryId`) 
                    VALUES ('$name','$serial','$spec','$cat','$type','$date','$startlic','$endlic','$price','$maufac','$vendor','0' , '$inventoryId')");

    //update last spare part (spare_parts tabel)
    mysqli_query($con, "UPDATE `spare_parts` SET mainserial='$itemserial' , status = 'USED(Broken)' ,available = '0',  WHERE id='$id'");

    //update_date and new_status (job_spareparts tabel)
    mysqli_query($con, "UPDATE `job_spareparts` SET `add_date`='$date', new_status = '1' WHERE `sparepart_id`='$id' ");

    //for get latest id from insert data
    $maxidquery = mysqli_query($con, "SELECT MAX(`id`) as idfromspare FROM spare_parts");
    $maxid = mysqli_fetch_assoc($maxidquery);
    $idfromspare = $maxid['idfromspare'];

    //insert to item_spec tabel new spare_part
    mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`,  `status` , `itempart_id`) 
        VALUES ('$itemserial','$cat','$spec','$date','1','$idfromspare')");

    //update removed spareparts status = 0
    mysqli_query($con, "UPDATE `item_specifiaction` set status = '0' , remove_date='$date' WHERE itempart_id='$id'");

    //ewsate 
    $ewatekey = $sparepartsrow['serial'];
    mysqli_query($con, "INSERT INTO `ewaste`(`category`, `name`, `serialkey`,  `date`) 
    VALUES ('$cat','$name,'$ewatekey','$date',)");

    echo "<script> alert('Done!'); window.location.href='partpending.php?id=" . $jobid . "';</script>";
}

?>
<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">
                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class=" card-body">

                                <?php
                                $checkquery = mysqli_query($con, "SELECT * FROM job_spareparts WHERE sparepart_id='$id'");
                                $check = mysqli_num_rows($checkquery);

                                //show select vendor 
                                if ($check == 0) { ?>
                                    <form method="POST" action="">
                                        <div class="form-group row">

                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                <select class="form-control" name="type" id="type">
                                                    <option value="">Not Selected</option>
                                                    <option value="vendor"> Vendor </option>
                                                    <option value="other"> Other Vendor </option>
                                                    <!-- <option value="other"> Other </option> -->
                                                </select>
                                                <label>Select Type</label>
                                            </div>

                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" id="pro">
                                                <select class="form-control" name="vendors" id="vendors">

                                                </select>
                                                <label>Vendor</label>
                                            </div>
                                        </div> <br>
                                        <button class="btn btn-primary" type="submit" name="addvendor">OK</button>
                                    </form>

                                <?php }
                                //show details and insert data and update data
                                elseif (($check == 1)) {
                                    $row = mysqli_fetch_assoc($checkquery); //job_sparepart fetch code
                                ?>
                                    <h6><?php echo "Warranty Period: " . $sparepartsrow['startlicence'] . " -> " . $sparepartsrow['endlicene']; ?></h6>
                                    <h6>Vendor: <?php echo $row['vendor']; ?> </h6>
                                    <h6>Send Date: <?php echo $row['send_date']; ?> </h6>

                                    <?php if (($row['add_date'] <> null) && (isset($_GET['again']) != "again")) {
                                    ?>
                                        <h6>Add Date: <?php echo $row['add_date']; ?> </h6>

                                        <br>
                                        <div class="alert alert-success" align="center" role="alert">
                                            <b>Done!</b>
                                        </div>

                                    <?php
                                    } else { ?>

                                        <form method="POST" action="">

                                            <hr>
                                            <button class="btn btn-secondary" type="submit" name="same_spare_part">Add Same Spare Part</button>
                                            <hr>

                                            <h5 align="center"><u>Add Details (New Spare Part)</u></h5><br>

                                            <div class="form-group row">
                                                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                    <input class="form-control form-control-sm" type="text" name="serial" />
                                                    <label>Item Serial</label>
                                                </div>

                                                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                    <input class="form-control form-control-sm" type="text" name="name" />
                                                    <label>Model Name</label>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                    <input class="form-control form-control-sm" type="text" name="manufacture" value="<?php echo $sparepartsrow['manufacture'] ?> " />
                                                    <label>Manufacture</label>
                                                </div>
                                            </div>

                                            <button class="btn btn-primary" type="submit" name="addspareparts">Add New Spare Part</button>
                                        </form>
                                <?php }
                                }
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    $(document).ready(function() {
        $("#type").on("change", function() {
            var type = $("#type").val();
            var spareid = <?php echo json_encode($id); ?>;
            var getURL = "get-vendor-spare.php?type=" + type + "&spareid=" + spareid;
            $.get(getURL, function(data, status) {
                $("#vendors").html(data);
            });
        });
    });
</script>

<?php
require('footer.php');
?>