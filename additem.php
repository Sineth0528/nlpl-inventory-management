<?php
require('header.php');

$manu      = null;
$serial    = null;
$purchase  = null;
$startlic  = null;
$endoflic  = null;
$vendor    = null;
$daterman  = null;
$model     = null;
$price     = 0;
$mod = null;
$cat = null;
$venue = null;
$shwoserial = null;
$key = null;

$extranote = null;
$proc = null;
$ram = null;
$hdd = null;
$ssd = null;
$dvd = null;
$grn_number = null;

$msg = "";
$same_serial = array();
$date = date('Ym');



if (isset($_GET['id']) && $_GET['id'] != '') {

    $id    = get_safe_value($con, $_GET['id']);
    $res   = mysqli_query($con, "select * from item where id='$id'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        $row    = mysqli_fetch_assoc($res);
        $serial = $row["serial"];
    } else {
        header('location:item.php');
        die();
    }
} else {
    $grn_number = docno($con, $date, "grn_number", "item"); // called function to get grn number
}

if (isset($_POST['additem'])) {

    $cat      = $_POST['cat'];
    $manu     = strtoupper($_POST['manuf']);
    $model    = strtoupper($_POST['model']);
    $purchase = $_POST['purchaseddate'];
    $startlic = $_POST['startlicence'];
    $endoflic = $_POST['endoflic'];
    $vendor   = $_POST['vendor'];
    $price    = $_POST['price'];
    $mod    = strtoupper($_POST['mod']);
    $extranote = $_POST['extranote'];
    $venue = $_POST['venue'];

    $adddate = date('Y-m-d');

    if (!empty($_POST['key'])) {
        $key = $_POST['key'];
    }

    $proc = strtoupper($_POST['processor']);
    $ram  = strtoupper($_POST['ram']);
    $hdd  = strtoupper($_POST['hdd']);
    $ssd  = strtoupper($_POST['ssd']);
    $dvd  = strtoupper($_POST['dvd']);

    $res = mysqli_query($con, "SELECT * FROM item WHERE serial='$serial' ");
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

            $inventoryId = getlastinventoryid($con);
            $serial   = $_POST['serialk'];

            if ($serial == null) {
                $serial = $inventoryId;
            }

            $tempserial = $_SESSION['tempserial'];

            mysqli_query($con, "UPDATE `item` SET `serial`='$serial',`manufacture`='$manu',
            `model`='$mod',`model_number`='$model',`categorie`='$cat',`price`='$price',
            `purchased_date`='$purchase',`startlicence`='$startlic',`endlicene`='$endoflic',`vendor`='$vendor' , `extranote`='$extranote' , venue = '$venue' WHERE id = '$id'");

            $updatequery = mysqli_query($con, "SELECT * FROM item  WHERE id = '$id'");
            $updaterow = mysqli_fetch_assoc($updatequery);
            $inv = $updaterow['inventoryId'];

            mysqli_query($con, "UPDATE item_specifiaction SET `item_serial` = '$serial' WHERE item_serial = '$tempserial'");
            mysqli_query($con, "UPDATE item SET `serial` = '$serial' WHERE inventoryId = '$tempserial'");
            mysqli_query($con, "UPDATE buffer_stock SET item_serial='$serial' WHERE inventoryId = '$inv' ");
            mysqli_query($con, "UPDATE assign_product SET item_serial = '$serial' WHERE item_serial = '$tempserial'");
            mysqli_query($con, "UPDATE assign_software SET item_serial = '$serial' WHERE item_serial = '$tempserial'");
        } else {

            if ($key == "havekey") {

                if (isset($_POST['num'])) {
                    $num = $_POST['num']; //get hidden input value
                } else {
                    $num = 1;
                }

                $x = 1;
                while ($x <= $num) {
                    $serial  = $_POST['serialk' . $x]; //get serial key from input field

                    $checkquery = mysqli_query($con, "SELECT * FROM item WHERE serial='$serial' ");
                    $checkrow = mysqli_num_rows($checkquery);

                    if ($checkrow == 0) {

                        $inventoryId = getlastinventoryid($con); //call function
                        $print =  mysqli_query($con, "INSERT INTO `item`(`serial`, `manufacture`, `model`, `model_number`, `categorie`, `price`, `purchased_date`, `startlicence`, `endlicene`, `vendor`, `item_status`, `ipassign`, `extranote`, inventoryId , venue, grn_number) 
                    VALUES ('$serial','$manu','$mod','$model','$cat','$price','$purchase','$startlic','$endoflic','$vendor', 'NEW','1', '$extranote' , '$inventoryId' , '$venue', '$grn_number')");
                        //to stock
                        mysqli_query($con, "INSERT INTO `buffer_stock` (`item_serial`, `categorie`, `proassign`,status , inventoryId) VALUES ('$serial', '$cat', '1','1' , '$inventoryId')");
                        itemspec($proc, $ram, $hdd, $ssd, $dvd, $con, $serial, $adddate); //spec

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

                    mysqli_query($con, "INSERT INTO `item`(`serial`, `manufacture`, `model`, `model_number`, `categorie`, `price`, `purchased_date`, `startlicence`, `endlicene`, `vendor`, `item_status`, `ipassign`, `extranote`, inventoryId , venue,  grn_number) 
                    VALUES ('$serial','$manu','$mod','$model','$cat','$price','$purchase','$startlic','$endoflic','$vendor', 'NEW','1', '$extranote' , '$inventoryId' , '$venue', '$grn_number')");
                    //to stock
                    mysqli_query($con, "INSERT INTO `buffer_stock` (`item_serial`, `categorie`, `proassign`,status , inventoryId) VALUES ('$serial', '$cat', '1','1' , '$inventoryId')");
                    itemspec($proc, $ram, $hdd, $ssd, $dvd, $con, $serial, $adddate); //spec
                    $x = $x + 1;
                }
            }
        }
        if (!empty($same_serial)) {
            $display_arr = implode(" , ", $same_serial);
            echo '<script type="text/javascript">alert("Same Serial: ' . $display_arr . '")</script>';
        } else {
            //echo '<script">alert("' . $display_arr . '")</script>';
            echo "<script> alert('Data Added! Thank You'); window.location.href='item.php'; </script>";
            die();
        }
    }
}

// show edit data
if (isset($_GET['id']) && $_GET['id'] != '') {

    $id       = get_safe_value($con, $_GET['id']);
    $res      = mysqli_query($con, "select * from item where id='$id'");
    $row      = mysqli_fetch_assoc($res);
    $cat      = $row['categorie'];
    $manu     = $row['manufacture'];
    $model    = $row['model_number'];
    $serial   = $row['serial'];
    $_SESSION['tempserial'] = $serial;
    $purchase = $row['purchased_date'];
    $startlic = $row['startlicence'];
    $endoflic = $row['endlicene'];
    $vendor   = $row['vendor'];
    $price    = $row['price'];
    $mod = $row['model'];
    $venue = $row['venue'];
    $extranote = $row['extranote'];
    $grn_number = $row['grn_number'];

    $shwoserial = "True";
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

                                <div class="field_error" style='color:red'>
                                    <?php echo $msg ?>
                                </div>
                                <div class="form-group row">
                                    <div class="form-floating">
                                        <h6 style='float: right;'>GRN: <?php echo $grn_number ?></h6>
                                    </div>
                                </div>


                                <form method="POST" action="">

                                    <div class="form-group row">
                                        <?php
                                        //categorie db  
                                        $sql = "SELECT * FROM itemcat WHERE status IS NULL ORDER BY name ASC";
                                        $res = mysqli_query($con, $sql);
                                        ?>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <?php
                                            //this if check for onchange function
                                            if ($cat <> null) { ?>

                                                <select class="form-control" name="cat" id="defect" required>
                                                    <option value="Not Selected"> Not selected </option>
                                                    <?php while ($row = mysqli_fetch_assoc($res)) {
                                                        if ($row['name'] == $cat) {
                                                            echo '<option selected value="' . $row["name"] . '">' . $row["name"] . '</option>';
                                                        } else {
                                                            echo '<option value="' . $row["name"] . '">' . $row["name"] . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select> <?php } else {
                                                            ?>

                                                <select class="form-control" name="cat" onchange='checkIfYes()' id="defect">
                                                    <option value="Not Selected"> Not selected </option>
                                                    <?php while ($row = mysqli_fetch_assoc($res)) {
                                                                echo '<option value="' . $row["name"] . '">' . $row["name"] . '</option>';
                                                            }
                                                    ?>
                                                </select>
                                            <?php
                                                        } ?>
                                            <label>Categorie</label>
                                        </div>
                                        <?php if ($shwoserial == "True") { ?>
                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                <input class="form-control form-control-sm" type="text" name="serialk" value="<?php echo $serial ?>" />
                                                <label>Serial Key</label>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <br>

                                    <div class="form-group row">

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="mod" value="<?php echo $mod ?>" />
                                            <label>Model</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="model" value="<?php echo $model ?>" />
                                            <label>Model Number</label>
                                        </div>

                                    </div>
                                    <br>

                                    <div class="form-group row">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="manuf" value="<?php echo $manu ?>" />
                                            <label>Manufacture</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="price" value="<?php echo $price ?>" />
                                            <label>Price</label>
                                        </div>
                                    </div>
                                    <br>

                                    <div class="form-group row">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" id="pdate" type="date" name="purchaseddate" value="<?php echo $purchase ?>" />
                                            <label>Purchased Date</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" id="sdate" type="date" name="startlicence" value="<?php echo $startlic ?>" />
                                            <label>Start Warrenty</label>
                                        </div>

                                    </div>
                                    <br>

                                    <div class="form-group row">

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="date" name="endoflic" value="<?php echo $endoflic ?>" />
                                            <label>End Warrenty</label>
                                        </div>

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
                                    </div>
                                    <br>

                                    <div class="form-group row">

                                        <?php
                                        //vendor db  
                                        $sql = "SELECT venue FROM item";
                                        $res = mysqli_query($con, $sql);
                                        ?>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="venue" id="exampleFormControlSelect1">
                                                <?php
                                                if ($venue <> null) {
                                                    echo '<option selected value="' . $venue . '">' . $venue . '</option>'; ?>

                                                    <option value="Not Selected"> Not selected </option>
                                                    <option value="Matale"> Matale </option>';
                                                    <option value="Matale SR"> Matale SR </option>
                                                    <option value="Pannala"> Pannala </option>
                                                    <option value="Peliyagoda"> Peliyagoda </option>
                                                    <option value="Pepiliyana"> Pepiliyana </option>
                                                    <option value="City Show Room"> City Show Room</option>

                                                <?php
                                                } else { ?>
                                                    <option value="Not Selected"> Not selected </option>
                                                    <option value="Matale"> Matale </option>';
                                                    <option value="Matale SR"> Matale SR </option>
                                                    <option value="Pannala"> Pannala </option>
                                                    <option value="Peliyagoda"> Peliyagoda </option>
                                                    <option value="Pepiliyana"> Pepiliyana </option>
                                                    <option value="City Show Room"> City Show Room</option>
                                                    <option value="Wattala Show Room"> Wattala Show Room</option>
                                                <?php }
                                                ?>

                                            </select>
                                            <label>Venue</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="extranote" value="<?php echo $extranote ?>" />
                                            <label>Extra Note</label>
                                        </div>
                                    </div>

                                    <!------------------------------------------------------------------------------------------------------------------------------------------------- -->
                                    <?php if ($shwoserial == null) { ?>
                                        <hr>
                                        <div>
                                            <div id="myRadioGroup">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="key" value="havekey" required="required" />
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
                                                    <button type="button" class="btn btn-success btn-sm" id="addInputs"> + </button>
                                                </div>

                                                <div id="nokey" class="desc">
                                                    <div class="form-group row">
                                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                            <input class="form-control form-control-sm" type="number" name="serialk" value="<?php echo 1 ?>" />
                                                            <label>Serial Key QTY?</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <!------------------------------------------------------------------------------------------------------------------------------------------------- -->

                                    <br>
                                    <div>
                                        <hr>
                                        <div class="form-group row">

                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="proc" value="<?php echo $proc ?>">
                                                <input class="form-control form-control-sm" type="text" name="processor" />
                                                <label>Processor</label>
                                            </div>

                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="ram" value="<?php echo $ram ?>">
                                                <input class="form-control form-control-sm" type="text" name="ram" />
                                                <label>Ram</label>
                                            </div>
                                            <br>
                                        </div>


                                        <div class="form-group row">
                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="hdd" value="<?php echo $hdd ?>">
                                                <input class="form-control form-control-sm" type="text" name="hdd" />
                                                <label>HDD</label>
                                            </div>

                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="sdd" value="<?php echo $ssd ?>">
                                                <input class="form-control form-control-sm" type="text" name="ssd" />
                                                <label>SDD</label>
                                            </div>
                                            <br>
                                        </div>

                                        <div class="form-group row">
                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="dvd" value="<?php echo $dvd ?>">
                                                <input class="form-control form-control-sm" type="text" name="dvd" />
                                                <label>DVD</label>
                                            </div>
                                            <br>
                                        </div>
                                    </div>


                                    <button class="btn btn-primary" type="submit" name="additem">Submit</button>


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

    function checkIfYes() {
        if (document.getElementById('defect').value == 'Laptops') {
            document.getElementById('proc').style.display = '';
            document.getElementById('ram').style.display = '';
            document.getElementById('hdd').style.display = '';
            document.getElementById('sdd').style.display = '';
            document.getElementById('dvd').style.display = '';
        } else if (document.getElementById('defect').value == 'Desktops') {
            document.getElementById('proc').style.display = '';
            document.getElementById('ram').style.display = '';
            document.getElementById('hdd').style.display = '';
            document.getElementById('sdd').style.display = '';
            document.getElementById('dvd').style.display = '';
        } else if (document.getElementById('defect').value == 'APPLE SYSTEM') {
            document.getElementById('proc').style.display = '';
            document.getElementById('ram').style.display = '';
            document.getElementById('hdd').style.display = '';
            document.getElementById('sdd').style.display = '';
            document.getElementById('dvd').style.display = '';
        } else if (document.getElementById('defect').value == 'NAS') {
            document.getElementById('proc').style.display = '';
            document.getElementById('ram').style.display = '';
            document.getElementById('hdd').style.display = '';

        } else if (document.getElementById('defect').value == 'Server') {
            document.getElementById('proc').style.display = '';
            document.getElementById('ram').style.display = '';
            document.getElementById('hdd').style.display = '';

        } else {
            document.getElementById('proc').style.display = 'none';
            document.getElementById('ram').style.display = 'none';
            document.getElementById('hdd').style.display = 'none';
            document.getElementById('sdd').style.display = 'none';
            document.getElementById('dvd').style.display = 'none';
        }
    }

    $(document).ready(function() {
        $("div.desc").hide();
        $("input[name$='key']").click(function() {
            var test = $(this).val();
            $("div.desc").hide();
            $("#" + test).show();
        });

    });

    var num = 2;
    // $('#addInputs').click(function() {
    //     var zzz = '<input type="text" class="form-control form-control-sm"  name= "serialk' + num + '" required /> <br>';
    //     var hide = '<input type="hidden" name="num" value=" ' + num + '" />';
    //     $('#inputList').append(zzz);
    //     $('#inputList').append(hide);
    //     num++;
    // });

    $('#addInputs').click(function() {
        var inputField = $('<input type="text" class="form-control form-control-sm" name="serialk' + num + '" required /> <br>');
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