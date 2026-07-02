<?php
require('header.php');

$date = date("Y-m-d");
$empno = $_SESSION['jobempname'];
if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "SELECT * FROM `jobs` WHERE `id`='$id'");
    $row = mysqli_fetch_assoc($res);
    $productid = $row['productid']; //this is serial of item


    $warrentyquery = mysqli_query($con, "SELECT * FROM `item` WHERE serial = '$productid' ");
    $warrenryres = mysqli_fetch_assoc($warrentyquery);

    $itemid = $warrenryres['id'];
    $war_end = $warrenryres['endlicene'];


    if ($war_end <> null) {
        $date1 = date_create(date("Y-m-d"));
        $date2 = date_create($war_end);
        $diff = date_diff($date1, $date2);
        $datecheck = $diff->format("%R%a");


        if ($datecheck < 0) {
            $msg = "<h5 style='color: red;'> Warranty Expired! </h5>";
        } else {
            $msg = "<h5 style='color: green;'> Warranty is not expire! </h5>";
        }
    } else {
        $datecheck = 0;
        $msg = "<h5 style='color: red;'> This item does not have a warranty end date! </h5>";
    }
}

if (isset($_POST['addvendor'])) {
    $vendor = $_POST['vendors'];

    mysqli_query($con, "UPDATE jobs SET `repair_vendor`='$vendor',  `repair_outdate` = '$date' WHERE id='$id'");
    mysqli_query($con, "UPDATE `jobs` SET order_status = '1' , status = '4'  WHERE `jobs`.`id` = '$id'");

    $brands = $_POST['chkl'];

    foreach ($brands as $item) {
        $query = "UPDATE `jobs` SET `order_status`= '$item' WHERE id='$id'";
        $query_run = mysqli_query($con, $query);
    }

    echo "<script> alert('Done');
        window.location.href='repairitem.php?id=" . $id . "';</script>";
}

if (isset($_POST['completedate'])) {

    mysqli_query($con, "UPDATE jobs SET `repaired_date`='$date', order_status = '8' WHERE id='$id'");
    echo "<script> alert('Done');
        window.location.href='repairitem.php?id=" . $id . "';</script>";
}


if (isset($_POST['submit'])) {
    $brands = $_POST['chkl'];

    foreach ($brands as $item) {

        //because when not approved job cant be complete it shows not approved
        if ($item == 99) {
            $query = "UPDATE `jobs` SET `order_status`= '$item', `repaired_date`='0000-00-00' WHERE id='$id'";
            $query_run = mysqli_query($con, $query);
            echo "<script> alert('Done');
                    window.location.href='repairitem.php?id=" . $id . "';</script>";
        } elseif ($item == 8) {
            mysqli_query($con, "UPDATE jobs SET `repaired_date`='$date', order_status = '8' WHERE id='$id'");
            echo "<script> alert('Done');
        window.location.href='repairitem.php?id=" . $id . "';</script>";
        } else {
            $query = "UPDATE `jobs` SET `order_status`= '$item' WHERE id='$id'";
            $query_run = mysqli_query($con, $query);
            echo "<script> alert('Done');
                    window.location.href='repairitem.php?id=" . $id . "';</script>";
        }
    }
}

if (isset($_POST['add'])) {

    //get from form
    $serial = $_POST['serial'];
    $mod = $_POST['model'];
    $model = $_POST['model_num'];
    $manu = $_POST['manu'];
    $extranote = $_POST['extra'];

    //fetch data from item tabel
    $item_query = mysqli_query($con, "SELECT * FROM item WHERE serial = '$productid'");
    $item_row = mysqli_fetch_assoc($item_query);

    $price = $item_row['price'];
    $purchase = $item_row['purchased_date'];
    $startlic = $item_row['startlicence'];
    $endoflic = $item_row['endlicene'];
    $vendor = $item_row['vendor'];
    $venue = $item_row['venue'];
    $cat = $item_row['categorie'];

    $inventoryId = getlastinventoryid($con); //call function

    //fetch data from spec tabel
    $spec_query = mysqli_query($con, "SELECT * FROM `item_specifiaction` WHERE item_serial = '$productid'");

    //item spec
    while ($spec_row = mysqli_fetch_assoc($spec_query)) {

        $item_spec = $spec_row['item_part'];
        $proc = $spec_row['description'];

        mysqli_query($con, "INSERT INTO `item_specifiaction`(`item_serial`, `item_part`, `description`, `add_date`, `status`) 
                VALUES ('$serial','$item_spec','$proc','$date','1')");
    }

    //old item
    mysqli_query($con, "UPDATE item SET item_status='0' WHERE serial='$productid'"); //item tabel status = 0
    mysqli_query($con, "UPDATE `buffer_stock` SET `status` = '0' WHERE `buffer_stock`.`item_serial` = '$productid'"); //buffer stock status = 0
    mysqli_query($con, "UPDATE `assign_product` SET `status` = '0' , removedday = '$date' WHERE `assign_product`.`item_serial` = '$productid'"); //update assign tabel

    //new item
    mysqli_query($con, "INSERT INTO `item`(`serial`, `manufacture`, `model`, `model_number`, `categorie`, `price`, `purchased_date`, `startlicence`, `endlicene`, `vendor`, `item_status`, `ipassign`, `extranote`, inventoryId , venue) 
                    VALUES ('$serial','$manu','$mod','$model','$cat','$price','$purchase','$startlic','$endoflic','$vendor', 'NEW','0', '$extranote' , '$inventoryId' , '$venue')");
    mysqli_query($con, "INSERT INTO `buffer_stock` (`item_serial`, `categorie`, `proassign`,status , inventoryId) VALUES ('$serial', '$cat', '0','1' , '$inventoryId')");
    mysqli_query($con, "INSERT INTO `assign_product`(`item_serial`, `empno`, `issuedate`, `status` , type) VALUES ('$serial','$empno','$date' , '1' , 'item')");
    mysqli_query($con, "UPDATE `ip` SET available='0', device='$model', itemserial='$serial', type='IT' WHERE `itemserial`='$productid'"); //update ip tabel
    mysqli_query($con, "UPDATE jobs SET `repaired_date` = '0' WHERE id='$id'");

    echo "<script> alert('Replaced'); window.location.href='repairitem.php?id=" . $id . "';</script>";
}

//add cost
if (isset($_POST['addcost'])) {
    $cost = $_POST['cost'];
    $note = $_POST['note'];

    mysqli_query($con, "INSERT INTO `item_cost`(`item_id`, `job_id`, `note`, `cost`) VALUES ('$itemid', '$id', '$note', '$cost')");
    echo "<script> alert('Cost Added'); </script>";
}

?>

<div class="card-body">
    <a href="javascript:window.open('','_self').close();"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
    <main>
        <div class="container">
            <div class="row justify-content-left">

                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Repair Item</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-11">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">
                                <?php echo $msg ?>

                                <div class=" card-body">
                                    <?php
                                    //show not expired-item and vendor
                                    if ($datecheck > 0) {
                                        if ($row['order_status'] == NULL) { ?>
                                            <form method="POST" action="">
                                                <div class="form-group row">

                                                    <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                        <select class="form-control" name="type" id="type">
                                                            <option value="Not Selected">Not Selected</option>
                                                            <option value="vendor"> Vendor </option>
                                                            <option value="other"> Other </option>
                                                        </select>
                                                        <label>Select Type</label>
                                                    </div>

                                                    <div class="form-floating col-sm-6 mb-3 mb-sm-0" id="pro">
                                                        <select class="form-control" name="vendors" id="vendors" required>

                                                        </select>
                                                        <label>Vendor</label>
                                                    </div>
                                                </div> <br>
                                                <button class="btn btn-primary" type="submit" name="addvendor">OK</button>
                                            </form>

                                        <?php } else { ?>
                                            <form method="POST" action="">
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Vendor</th>
                                                            <th>Repair Out Date</th>
                                                            <th>Repaired Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $row['repair_vendor'] ?></td>
                                                            <td><?php echo $row['repair_outdate'] ?></td>
                                                            <?php if ($row['repaired_date'] <>  NULL) { ?>
                                                                <td><?php echo $row['repaired_date'] ?></td>
                                                            <?php } else { ?>
                                                                <td><?php echo "" ?></td>
                                                            <?php } ?>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <?php if (!isset($row['repaired_date'])) { ?>
                                                    <button class="btn btn-success" type="submit" name="completedate">Job done</button>
                                                    <?php if ($row['repaired_date'] == NULL) { ?>
                                                        <button type="button" style="float: right;" class="btn btn-secondary" data-toggle="modal" data-target="#exampleModalCenter" id="<?php echo $productid ?>" onclick="passid(this.id)">Replacement Item</button>
                                                    <?php } ?>
                                                <?php } else {
                                                ?>
                                                    <a class="btn btn-success" href="javascript:window.open('','_self').close();">Job done</a>
                                                <?php
                                                } ?>
                                            </form>
                                        <?php }
                                    }
                                    //charged part show
                                    else {
                                        ?>
                                        <?php

                                        $status_query = mysqli_query($con, "SELECT * FROM item_repair_outside_status ORDER BY id ASC");
                                        while ($status_row = mysqli_fetch_assoc($status_query)) {
                                            $db_order[] = [
                                                'id' => $status_row['id'],
                                                'name' => $status_row['status_name'],
                                                'after' => $status_row['status_name_after']
                                            ];
                                        }

                                        if ($row['order_status'] == NULL) {
                                        ?>
                                            <form method="post">
                                                <?php
                                                $item_req_form_query = mysqli_query($con, "SELECT * FROM item_req_form WHERE job_id = '$id'");
                                                if (mysqli_num_rows($item_req_form_query) > 0) {
                                                ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="chkl[ ]" value="2" id="flexCheckDefault" />
                                                        <label class="form-check-label" for="flexCheckDefault">Waiting for initial Approve</label>
                                                    </div>
                                                    <br>
                                                    <button type="submit" name="submit" class="btn btn-success">Apply</button>
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                <?php } else { ?>
                                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter1">Repair Send Pdf</button>
                                                <?php } ?>
                                            </form>
                                        <?php
                                        } else {
                                            $order_status      = $row['order_status'];
                                            $next_order_status = $order_status + 1;
                                            $next_order        = $order_status - 1; //db id
                                        ?>
                                            <form method="post">
                                                <?php
                                                if ($order_status != "99") {
                                                    for ($x = 2; $x <= $order_status; $x++) {
                                                        $array_count = $x - 2;
                                                ?>
                                                        <div class="form-check">
                                                            <input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                            <label class="form-check-label" for="flexCheckDefault"><?php echo $db_order[$array_count]['after'] ?></label>
                                                        </div>
                                                    <?php }
                                                    if ($next_order != (mysqli_num_rows($status_query) - 1)) {
                                                    ?>

                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="chkl[ ]" value="<?php echo $next_order_status ?>" id="flexCheckDefault" <?php if ($next_order_status != "6") {
                                                                                                                                                                                                echo "required";
                                                                                                                                                                                            } ?> />
                                                            <label class="form-check-label" for="flexCheckDefault"><?php echo $db_order[$next_order]['name'] ?></label>
                                                        </div>

                                                        <?php
                                                        if ($order_status == "5") {
                                                        ?>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" name="chkl[ ]" value="99" id="flexCheckDefault" />
                                                                <label class="form-check-label" for="flexCheckDefault">Qutation Not Approve</label>
                                                            </div>
                                                        <?php }
                                                        if ($order_status != "2") {
                                                        ?>
                                                            <br>
                                                            <button type="submit" name="submit" class="btn btn-success">Apply</button>
                                                        <?php }
                                                    }
                                                    if ($order_status == "2") { ?>
                                                        <br>
                                                        <div class="form-group row">
                                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                                <?php
                                                                $get_vendor_query = mysqli_query($con, "SELECT repair_vendor FROM jobs WHERE id = '$id'");
                                                                $get_vendor_row   = mysqli_fetch_assoc($get_vendor_query);
                                                                ?>

                                                                <input class="form-control border border-success" name="vendors" type="text" id="flexCheckDefault" value="<?php echo $get_vendor_row['repair_vendor']; ?>" readonly />

                                                            </div>


                                                        </div>
                                                        <button class="btn btn-success" type="submit" name="addvendor">Apply</button>

                                                    <?php }

                                                    if ($order_status > 2) { ?>
                                                        <hr style="height:2px;border-width:0;">
                                                        <form method="POST" action="">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Vendor</th>
                                                                        <th>Repair Out Date</th>
                                                                        <th>Repaired Date</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><?php echo $row['repair_vendor'] ?></td>
                                                                        <td><?php echo $row['repair_outdate'] ?></td>
                                                                        <td><?php echo $row['repaired_date'] ?></td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>

                                                            <?php
                                                            if (($order_status <> NULL) && ($order_status >= 7)) { ?>
                                                                <?php
                                                                //check previous add cost 
                                                                $check_cost = mysqli_query($con, "SELECT * FROM item_cost WHERE job_id = '$id'");
                                                                $count_cost = mysqli_num_rows($check_cost);
                                                                if ($count_cost == 0) {
                                                                ?>
                                                                    <button type="button" style="float: right;" class="btn btn-secondary" data-toggle="modal" data-target="#addcost">Add Cost</button>
                                                                    <a type="button" target="_blank" style="float: right; margin-right: 15px;" class="btn btn-primary" href='addspareparts.php?serial_job=<?php echo $productid; ?>'>Add Spare Part</a>
                                                                <?php }
                                                            }
                                                            if ($order_status == 8) { ?>
                                                                <h6 style='color: Green;'>*Quotation Approved & Job Completed</h6>
                                                    <?php }
                                                        }
                                                    } else {
                                                        echo '<input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                            <label class="form-check-label" for="flexCheckDefault">Qutation Not Approved</label>';
                                                    } ?>
                                                        </form>
                                                    <?php
                                                }
                                                    ?>
                                                <?php
                                            } ?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </main>
</div>

<!-- Modal for replacement -->
<div class=" modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Enter Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="POST">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="serial" required />
                        <label>Serial Key</label>
                    </div>
                    <div class="fetched-data"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="add" class="btn btn-primary">Add</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal for add cost -->
<div class="modal fade" id="addcost" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Enter Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="POST">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="cost" required />
                        <label>Cost</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="note" />
                        <label>Note</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="addcost" class="btn btn-primary">Add</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Req Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id='req' method="POST">
                <div class="modal-body">

                    <label>Problem:-</label>
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="problem" required />
                    </div>

                    <label>ICT Comments:-</label>
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="comment" required />
                    </div>

                    <label>Select Type</label>
                    <div class="form-floating mb-3">
                        <select class="form-control" name="type" id="type" required>
                            <option value="">Not Selected</option>
                            <option value="vendor"> Vendor </option>
                            <option value="other"> Other </option>
                        </select>
                    </div>

                    <label>Vendor</label>
                    <div class="form-floating mb-3" id="pro">
                        <select class="form-control" name="vendors" id="vendors">
                        </select>
                    </div>



                    <label>ICT Budget Main Category:-</label>
                    <div class="form-floating mb-3">
                        <select class="form-control form-control-sm border border-primary" name="bdgt" id="bdgt" required>
                            <option value=""> Not selected </option>
                            <?php
                            $res = mysqli_query($con, "SELECT * FROM ict_budget_cat WHERE status = '1' ");
                            while ($row = mysqli_fetch_assoc($res)) { ?>
                                <option> <?php echo $row['name'] ?> </option> <?php } ?>
                        </select>
                    </div>

                    <label>Budget Category:-</label>
                    <div class="form-floating mb-3">
                        <select class="form-control form-control-sm border border-primary" name="subbudjet" id="subbudjet" required>

                        </select>
                    </div>

                    <!-- job id -->
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="hidden" name="id" value="<?php echo $id ?>" />
                    </div>
                </div>

                <div id="add" class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>

                <div class="modal-footer" id="msg">
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $("#type").on("change", function() {
            var type = $("#type").val();
            var jobid = <?php echo json_encode($productid); ?>;
            var getURL = "get-vendor.php?type=" + type + "&jobid=" + jobid;
            $.get(getURL, function(data, status) {
                $("#vendors").html(data);
            });
        });
    });

    $('input[type="checkbox"]').on('change', function() {
        $('input[type="checkbox"]').not(this).prop('checked', false);
    });

    function passid(id) {
        var id = id;
        $.ajax({
            type: 'post',
            url: 'replace_item.php', //Here you will fetch records 
            data: 'rowid=' + id, //Pass $id
            success: function(data) {
                $('.fetched-data').html(data); //Show fetched data from database
            }
        });
    }

    $(document).on('submit', '#req', function(e) {
        e.preventDefault();

        $.ajax({
            method: "POST",
            url: "insert_item_req_pdf.php",
            data: $(this).serialize(),
            success: function(data) {
                $('#add').hide(data);
                $('#msg').html(data);
                $('#req').find('input').val('')
            }
        });
    });

    //Budget cat ajax
    $("#bdgt").on("change", function() {
        var budjet = $("#bdgt").val();
        var getURL = "get-budget-cat.php?budjet=" + budjet;
        $.get(getURL, function(data, status) {
            $("#subbudjet").html(data);
        });
    });
</script>

<?php
require('footer.php');
?>