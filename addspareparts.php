<?php
require('header.php');

$manu = "";
$purchase = "";
$startlic = "";
$endoflic = "";
$vendor = "";
$model = "";
$price = 0;
$msg = "";
$spec = "";
$serial = "";
$type = null;
$shwoserial = null;

$same_serial = array();

$date = date("Y-m-d");


if (isset($_GET['id']) && $_GET['id'] != '') {

    $id    = get_safe_value($con, $_GET['id']);
    $res   = mysqli_query($con, "select * from spare_parts where id='$id'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        $row    = mysqli_fetch_assoc($res);
        $serial = $row["serial"];
    } else {
        header('location:spareparts.php');
        die();
    }
}

if (isset($_POST['addspareparts'])) {

    $cat      = $_POST['cat'];
    $manu     = strtoupper($_POST['manuf']);
    $model    = strtoupper($_POST['model']);
    $purchase = $_POST['purchaseddate'];
    $startlic = $_POST['startlicence'];
    $endoflic = $_POST['endoflic'];
    $vendor   = $_POST['vendor'];
    $price    = $_POST['price'];
    $spec     = $_POST['spec'];
    $type     = $_POST['type'];
    $key = $_POST['key'];

    $res = mysqli_query($con, "SELECT * FROM spare_parts WHERE serial='$serial' ");
    $check = mysqli_num_rows($res);

    if ($check > 0) {

        if (isset($_GET['id']) && $_GET['id'] != '') {
            $getData = mysqli_fetch_assoc($res);
            if ($id == $getData['id']) {
            } else {
                $msg = "Item already exist!";
            }
        } else {

            $msg = "Item already exist!";
        }
    }

    //Item details add and update
    if ($msg == '') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            mysqli_query($con, "UPDATE `spare_parts` SET `name`= '$model' ,`serial`='$serial',specifiaction`='$spec',`categorie`='$cat',`type`='$type',`date`='$purchase',`startlicence`='$startlic',`endlicene`='$endoflic',`price`='$price',`manufacture`='$manu',`vendor`='$vendor' WHERE id = '$id'");
            mysqli_query($con, "UPDATE `item_specifiaction` SET `item_serial`='$serial',`item_part`='$cat'WHERE `itempart_id` = '$id'");
            echo "<script> alert('Data Updated! Thank You'); window.location.href='spareparts.php'; </script>";
        } else {

            if ($key == "havekey") {
                if (isset($_POST['num'])) {
                    $num = $_POST['num']; //get hidden input value
                } else {
                    $num = 1;
                }

                $x = 1;
                while ($x <= $num) {
                    $serial  = $_POST['serialk' . $x];

                    $checkquery = mysqli_query($con, "SELECT * FROM spare_parts WHERE serial='$serial'");
                    $checkrow = mysqli_num_rows($checkquery);

                    if ($checkrow == 0) {

                        $inventoryId = getlastinventoryid($con); //call function
                        mysqli_query($con, "INSERT INTO `spare_parts`(`name`, `serial`, `specifiaction`, `categorie`, `type`, `date`, `startlicence`, `endlicene`, `price`, `manufacture`, `vendor`, `status` , `inventoryId`) 
                    VALUES ('$model','$serial','$spec','$cat','$type','$purchase','$startlic','$endoflic','$price','$manu','$vendor','1' , '$inventoryId')");
                    } else {
                        $same_serial[] = $serial;
                    }
                    $x = $x + 1;
                }
            } else {
                $serialcount = $_POST['serialk'];
                $x = 1;
                while ($x <= $serialcount) {
                    $inventoryId = getlastinventoryid($con); //call function
                    $serial = $inventoryId;

                    mysqli_query($con, "INSERT INTO `spare_parts`(`name`, `serial`, `specifiaction`, `categorie`, `type`, `date`, `startlicence`, `endlicene`, `price`, `manufacture`, `vendor`, `status` , `inventoryId`) 
                    VALUES ('$model','$serial','$spec','$cat','$type','$purchase','$startlic','$endoflic','$price','$manu','$vendor','1' , '$inventoryId')");
                    $x = $x + 1;
                }
            }


            if (!empty($same_serial)) {
                $display_arr = implode(" , ", $same_serial);
                echo '<script type="text/javascript">alert("Same Serial: ' . $display_arr . '")</script>';
            } else {

                //meka else eka athulata dala thyenne same serial udin check karala ewana hinda!!
                //add real cost to tabel from job 2023-07-11
                if (isset($_GET['jobid'])) {
                    $job_id = $_GET['jobid'];
                    $reqpartid = $_GET['reqpartid'];

                    //update real cost in tabel
                    $update_cost = $con->prepare('UPDATE spare_parts_cost SET real_cost = ? WHERE job_id = ? AND id = ? ');
                    $update_cost->bind_param("sss", $price, $job_id, $reqpartid);
                    $update_cost->execute();

                    ////insert into item specificaion

                    //get product id
                    $get_product_serial_query = mysqli_query($con, "SELECT DISTINCT b.productid FROM spare_parts_cost a 
                                                                INNER JOIN jobs b ON a.job_id = b.id");
                    $get_product_id_fetch     = mysqli_fetch_assoc($get_product_serial_query);
                    $product_id               = $get_product_id_fetch['productid'];

                    //get max id for item spec and spare parts update
                    $get_max_spare_id = mysqli_query($con, "SELECT MAX(id) AS id FROM spare_parts");
                    $row_max_spare_id = mysqli_fetch_assoc($get_max_spare_id);
                    $maxid = $row_max_spare_id['id'];

                    mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date` , status, itempart_id) 
                                        VALUES ('$product_id','$cat','$spec' , '$date' , '1', '$maxid')");
                    mysqli_query($con, "UPDATE `spare_parts` SET status = '0' WHERE id = '$maxid' ");
                }

                //when item go to the outside and add spare parts!! then run thos code!!
                if (isset($_GET['serial_job'])) {

                    $item_serial = $_GET['serial_job'];

                    $get_max_spare_id = mysqli_query($con, "SELECT MAX(id) AS id FROM spare_parts");
                    $row_max_spare_id = mysqli_fetch_assoc($get_max_spare_id);
                    $maxid = $row_max_spare_id['id'];

                    mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`,  `status` , `itempart_id`) 
                                            VALUES ('$item_serial','$cat','$spec','$date', '1' , '$maxid')");
                    mysqli_query($con, "UPDATE `spare_parts` SET status = '0' WHERE id='$maxid'");
                }

                if ((isset($_GET['jobid'])) || (isset($_GET['serial_job']))) {
                    echo "<script> alert('Data Added! Thank You'); window.close(); </script>";
                } else {
                    echo "<script> alert('Data Added! Thank You'); window.location.href='spareparts.php'; </script>";
                }

                die();
            }
        }
    }
}


// show edit data
if (isset($_GET['id']) && $_GET['id'] != '') {

    $id       = get_safe_value($con, $_GET['id']);
    $res      = mysqli_query($con, "select * from spare_parts where id='$id'");
    $row      = mysqli_fetch_assoc($res);
    $cat      = $row['categorie'];
    $manu     = $row['manufacture'];
    $model    = $row['name'];
    $serial   = $row['serial'];
    $purchase = $row['date'];
    $startlic = $row['startlicence'];
    $endoflic = $row['endlicene'];
    $vendor   = $row['vendor'];
    $price    = $row['price'];
    $spec     = $row['specifiaction'];
    $type     = $row['type'];
    $shwoserial = "True";
}

?>

<div class="card-body">

    <main>
        <a href="spareparts.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
        <div class="container">
            <div class="row justify-content-left">

                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <div class="field_error" style='color:red'><?php echo $msg ?></div>


                                <form method="POST" action="">

                                    <div class="form-group row">
                                        <?php
                                        //categorie db  
                                        $sql = "SELECT * FROM spare_partscat where status IS NULL";
                                        $res = mysqli_query($con, $sql);
                                        ?>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="cat" onchange='checkIfYes()' id="defect">
                                                <option value="Not Selected"> Not selected </option>
                                                <?php while ($row = mysqli_fetch_assoc($res)) {
                                                    if ($row['name'] == $cat) {
                                                        echo '<option selected value="' . $row["name"] . '">' . $row["name"] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $row["name"] . '">' . $row["name"] . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <label>Categorie</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="manuf" value="<?php echo $manu ?>" />
                                            <label>Manufacture</label>
                                        </div>
                                    </div>
                                    <br>

                                    <div class="form-group row">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="model" value="<?php echo $model ?>" />
                                            <label>Model Number</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="price" value="<?php echo $price ?>" />
                                            <label>Price (Rs)</label>
                                        </div>

                                    </div>
                                    <br>

                                    <div class="form-group row">

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="spec" value="<?php echo $spec ?>" required />
                                            <label>Specifiation</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" id="pdate" type="date" name="purchaseddate" value="<?php echo $purchase ?>" />
                                            <label>Purchased Date</label>
                                        </div>
                                    </div>

                                    <br>
                                    <div class="form-group row">

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="date" id="sdate" name="startlicence" value="<?php echo $startlic ?>" />
                                            <label>Start Warrenty</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="date" name="endoflic" value="<?php echo $endoflic ?>" />
                                            <label>End Warrenty</label>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="form-group row">
                                        <?php
                                        //vendor db  
                                        $sql = "SELECT * FROM vendor ORDER BY name ASC";
                                        $res = mysqli_query($con, $sql);
                                        ?>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="vendor" id="exampleFormControlSelect1">
                                                <option value="Not Selected"> Not selected </option>
                                                <?php while ($row = mysqli_fetch_assoc($res)) {

                                                    if ($row['name'] == $vendor) {
                                                        echo '<option selected value="' . $row["name"] . '">' . $row["name"] . '</option>';
                                                    } else {
                                                        echo '<option value="' . $row["name"] . '">' . $row["name"] . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <label>Vendor</label>
                                        </div>


                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="type" id="exampleFormControlSelect1">

                                                <?php if (!isset($_GET['id'])) {
                                                ?>
                                                    <option value='Not Selected'> Not Selected </option>
                                                    <option value='New'> New </option>
                                                    <option value='Used'> Used </option>
                                                <?php
                                                } ?>

                                                <?php if (isset($_GET['id']) && $_GET['id'] != '') {
                                                    $sql = "SELECT type FROM spare_parts where id='$id'";
                                                    $res = mysqli_query($con, $sql);
                                                }
                                                while ($row = mysqli_fetch_assoc($res)) {
                                                    if ($row['type'] == $type) {
                                                        echo "<option selected value=" . $row['type'] . ">" . $row['type'] . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <label>Type</label>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <?php if ($shwoserial == "True") { ?>
                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                <input class="form-control form-control-sm" type="text" name="serialk" value="<?php echo $serial ?>" />
                                                <label>Serial Key</label>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <!------------------------------------------------------------------------------------------------------------------------------------------------- -->
                                    <?php if ($shwoserial == null) { ?>
                                        <hr>
                                        <div>
                                            <div id="myRadioGroup">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="key" value="havekey" />
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Have Serial
                                                    </label>
                                                </div>

                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="key" value="nokey" />
                                                    <label class="form-check-label" for="flexRadioDefault1">
                                                        Haven't Serial
                                                    </label>
                                                </div>

                                                <br>

                                                <div id="havekey" class="desc">
                                                    <div class="form-group row">
                                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                            <input class="form-control form-control-sm" type="text" name="serialk1" />
                                                            <label>Serial Key</label>
                                                        </div>
                                                    </div>

                                                    <div class="form-group row">
                                                        <div id="inputList">
                                                        </div>
                                                    </div>

                                                    <?php if ((isset($_GET['jobid'])) || (isset($_GET['serial_job']))) { ?>

                                                    <?php } else { ?>
                                                        <button type="button" class="btn btn-success btn-sm" id="addInputs"> + </button>
                                                    <?php } ?>

                                                </div>

                                                <div id="nokey" class="desc">
                                                    <div class="form-group row">
                                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                            <input class="form-control form-control-sm" type="number" name="serialk" value="<?php echo 1 ?>" <?php echo isset($_GET['jobid']) || isset($_GET['serial_job'])  ? 'readonly' : ''; ?> />
                                                            <label>Serial Key QTY?</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <!------------------------------------------------------------------------------------------------------------------------------------------------- -->

                                    <br>
                                    <button class="btn btn-primary" type="submit" name="addspareparts">Add Spare Part</button>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    document.addEventListener('keydown', function(event) {
        // Check if the pressed key is the Enter key (key code 13)
        if (event.key === 'Enter') {
            event.preventDefault();
            var focusedElement = document.activeElement;
            var formFocusables = Array.from(focusedElement.form.elements).filter(function(element) {
                return element.tagName.toLowerCase() === 'input' || element.tagName.toLowerCase() === 'select';
            });
            var currentIndex = formFocusables.indexOf(focusedElement);
            var nextIndex = (currentIndex + 1) % formFocusables.length;
            formFocusables[nextIndex].focus();
        }
    });


    $(document).ready(function() {
        $("div.desc").hide();
        $("input[name$='key']").click(function() {
            var test = $(this).val();
            $("div.desc").hide();
            $("#" + test).show();
        });
    });

    var num = 2;

    $('#addInputs').click(function() {
        var inputField = $('<input type="text" class="form-control form-control-sm"  name= "serialk' + num + '" required /> <br>');
        var hide = '<input type="hidden" name="num" value="' + num + '" />';
        var removeButton = $('<button type="button" class="btn btn-danger btn-sm removeInput">-</button>');
        var div = $('<div class="form-floating col-sm-6 mb-3 mb-sm-0 text-end"></div>').append(inputField, removeButton, hide);
        $('#inputList').append(div);
        num++;

        // Hide the remove button for all inputs except the last one
        $('#inputList').children('div').not(':last').find('.removeInput').hide();
    });

    $('#inputList').on('click', '.removeInput', function() {
        $(this).parent().remove();
        num--;

        // Show the remove button for the new last input
        $('#inputList').children('div').last().find('.removeInput').show();
    });

    jQuery(document).ready(() => {
        jQuery('#pdate').change(() => {
            var _date = jQuery('#pdate').val();
            jQuery('#sdate').val(_date);
        })
    })
</script>


<?php
require('footer.php');
?>