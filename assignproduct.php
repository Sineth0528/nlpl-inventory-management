<?php
require('header.php');

//to fetch data to table
$sql = "select  b.inventoryId , b.categorie as itemcat , b.model , b.model_number , b.serial ,c.fname , c.epfno , c.department ,a.issuedate ,a.status, a.id AS assignid , a.type , d.name , d.serial as spareserial, d.categorie, a.asset_name from assign_product a 
left join item b on a.item_serial=b.serial 
left join user c on a.empno=c.epfno 
left join spare_parts d on a.item_serial = d.serial 
WHERE a.status = '1' ORDER BY a.id DESC";

//to fetch data to table
//$sql = "select 1 model , 1 model_number , 1 `serial` ,1 fname , 1 epfno , 1 department ,'2000-10-10' issuedate ,1 `status`, 1 id , 1 `type` , 1 `name` ,1 `spareserial`, 1 `categorie`";

$res = mysqli_query($con, $sql);

$removedate = date('Y-m-d');

//delete data 
if (isset($_POST['delete'])) {

    $id = $_POST['id'];
    $reason = $_POST['reason'];

    $resassign = mysqli_query($con, "select * from assign_product where id='$id'");
    $rowwaste = mysqli_fetch_assoc($resassign);

    $serialkey = $rowwaste['item_serial'];
    $empno = $rowwaste["empno"];
    $typeproduct = $rowwaste['type'];

    //check job to return because when item repair to vendor
    $job_check = mysqli_query($con, "SELECT order_status, repaired_date, id FROM jobs WHERE productid = '$serialkey' ORDER BY id DESC LIMIT 1");
    $job_row   = mysqli_fetch_assoc($job_check);

    if (mysqli_num_rows($job_check) == 0) {
        $checkrow = 0;
    } else {
        $checkrow = 1;
    }

    if (($checkrow != 0) && ($job_row['repaired_date'] == null)) {
        echo "<script> alert('Item Cant Ewaste! Because Its Out of Repair!!'); window.location.href='assignproduct.php'; </script>";
    } else {
        //for insert ewaste tabel
        $result = mysqli_query($con, "select  b.model , b.categorie as itemcat , b.model_number , b.serial ,c.fname , c.epfno , c.department ,a.issuedate ,a.status, a.id AS assignid , a.type , d.name , d.serial as spareserial, d.categorie as sparecat from assign_product a 
                                    left join item b on a.item_serial=b.serial 
                                    left join user c on a.empno=c.epfno 
                                    left join spare_parts d on a.item_serial = d.serial
                                    WHERE a.id= '$id'");
        $rowresult = mysqli_fetch_assoc($result);

        if ($typeproduct == 'item') {

            $name = $rowresult['model'] . " - " . $rowresult['model_number'];
            $cat = $rowresult['itemcat'];

            mysqli_query($con, "UPDATE item SET item_status = '0' WHERE serial='$serialkey'");
            mysqli_query($con, "UPDATE `buffer_stock` SET `status` = '0' , proassign = '0' WHERE `buffer_stock`.`item_serial` = '$serialkey'"); //buffer stock status = 0
            mysqli_query($con, "INSERT INTO`ewaste` (`id`, `category`, `name`, `serialkey`, `productkey`, `lastuser`, `date`, `status`, `reason` , transfer_date)
             VALUES (NULL , '$cat','$name','$serialkey', NULL , '$empno','$removedate','1' , '$reason' , NULL)");
            mysqli_query($con, "UPDATE `ip` SET `available` = '1', `device`='' , `itemserial`='', `type` = '' WHERE `ip`.`itemserial` = '$serialkey'"); //set ip address to avilabale
        } else {

            $name = $rowresult['name'];
            $cat = $rowresult['sparecat'];
            mysqli_query($con, "INSERT INTO`ewaste` (`id`, `category`, `name`, `serialkey`, `productkey`, `lastuser`, `date`, `status`, `reason` ,  transfer_date)
             VALUES (NULL , '$cat','$name','$serialkey', NULL , '$empno','$removedate', '1' , '$reason' , NULL)");
            mysqli_query($con, "UPDATE spare_parts SET status='USED(Broken)' , `available` = '0' WHERE serial='$serialkey'"); //set ip address to avilabale
        }

        mysqli_query($con, "UPDATE assign_product SET removedday = '$removedate' , status = '0'   WHERE id='$id'");
        echo "<script> alert('Item Ewasted!'); window.location.href='assignproduct.php'; </script>";
    }
}


if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    //return item

    if ($type == 'return') {

        $id = get_safe_value($con, $_GET['id']); //

        $res_return = mysqli_query($con, "select * from assign_product where id='$id'");
        $rowreturn = mysqli_fetch_assoc($res_return);

        $serialkey = $rowreturn['item_serial'];
        $typeproduct = $rowreturn['type'];

        //check job to return because when item repair to vendor
        $job_check     = mysqli_query($con, "SELECT order_status, repaired_date, id FROM jobs WHERE productid = '$serialkey' AND order_status IS NOT NULL ORDER BY id DESC LIMIT 1");
        $job_row       = mysqli_fetch_assoc($job_check);

        if (mysqli_num_rows($job_check) == 0) {
            $checkrow = 0;
        } else {
            $checkrow = 1;
        }

        if (($checkrow != 0) && ($job_row['repaired_date'] == null)) {
            echo "<script> alert('Item Cant Returned! Because Its Out of Repair!'); window.location.href='assignproduct.php'; </script>";
        } else {
            if ($typeproduct == 'item') {
                mysqli_query($con, "UPDATE item SET item_status='USED' WHERE serial='$serialkey'");
                mysqli_query($con, "UPDATE buffer_stock SET proassign='1' WHERE item_serial = '$serialkey'");
                mysqli_query($con, "UPDATE `ip` SET `available` = '1', `device`='' , `itemserial`='', `type` = '' WHERE `ip`.`itemserial` = '$serialkey'");
            } else {
                mysqli_query($con, "UPDATE spare_parts SET status='1' WHERE serial='$serialkey'");
            }

            mysqli_query($con, "UPDATE assign_product SET removedday = '$removedate' , status = '0' WHERE id='$id'");

            echo "<script> alert('Item Returend!'); window.location.href='assignproduct.php'; </script>";
        }
    }
}

?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Assign Product</h1>
        <div class="card mb-4">

            <div class="card-body border-top">
                <form method="POST" action="formhandle.php">
                    <div>
                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getasspro"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Assign Product details</button>
                    </div>
                </form>

            </div>
        </div>

        <div class="card mb-4">

            <div class="row">
                <div class="col-md-2 well">

                </div>
            </div>

            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Assign Product
                <div style="float: right;">
                    <span class="rows_selected" id="select_count">0 Selected</span>
                    &nbsp;
                    <a style="color:white;" type="button" id="delete_records" class="btn btn-primary btn-sm">Return Multiple</a>
                </div>

            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select_all"></th>
                            <th>Asset Name</th>
                            <th>EMPNO</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Categorie</th>
                            <th>Inv ID</th>
                            <th>Product Name</th>
                            <th>Serial Key</th>
                            <th>Isuue Date</th>
                            <th></th>
                            <th></th>

                        </tr>
                    </thead>
                    <tbody>


                        <?php
                        while ($row = mysqli_fetch_assoc($res)) {
                        ?>
                            <tr id="<?php echo $row["assignid"]; ?>">
                                <td><input type="checkbox" class="emp_checkbox" data-emp-id="<?php echo $row["assignid"]; ?>"></td>
                                <td><?php echo $row['asset_name'] ?></td>
                                <td><?php echo $row['epfno'] ?></td>
                                <td><?php echo $row['fname'] ?></td>
                                <td><?php echo $row['department'] ?></td>

                                <?php if ($row['categorie'] == null) { ?>
                                    <td><?php echo $row['itemcat']; ?></td>
                                <?php } else { ?>
                                    <td><?php echo $row['categorie']; ?></td>
                                <?php  } ?>

                                <td><?php echo $row['inventoryId'] ?></td>

                                <?php if ($row['categorie'] == null) { ?>
                                    <td><?php echo $row['model_number'] ?></td>
                                <?php } else { ?>
                                    <td><?php echo $row['name']  . " (" .  $row['categorie'] . ")" ?></td>
                                <?php  } ?>

                                <?php if ($row['categorie'] == null) { ?>
                                    <td><?php echo $row['serial'] ?></td>
                                <?php } else { ?>
                                    <td><?php echo $row['spareserial'] ?></td>
                                <?php  } ?>

                                <td><?php echo $row['issuedate'] ?></td>
                                <td>
                                    <?php echo "<a class='btn btn-primary btn-sm' href='?type=return&id=" . $row['assignid'] . "'>Return</a> &nbsp; &nbsp; &nbsp;"; ?>
                                </td>
                                <td>
                                    <button id="<?php echo $row['assignid']; ?>" type="button" class="btn btn-danger btn-sm push" data-toggle="modal" data-target="#exampleModalCenter" onclick="passid(this.id)">
                                        Broken
                                    </button>
                                </td>

                            </tr>
                        <?php
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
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
                        <input class="form-control form-control-sm border border-primary" type="text" name="reason" />
                    </div>
                    <div class="fetched-data"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="delete" class="btn btn-danger">Ewaste</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function passid(id) {
        var id = id;
        $.ajax({
            type: 'post',
            url: 'ewasteidfetch.php', //Here you will fetch records 
            data: 'rowid=' + id, //Pass $id
            success: function(data) {
                $('.fetched-data').html(data); //Show fetched data from database
            }
        });
    }

    $('document').ready(function() {
        // select all checkbox	
        $(document).on('click', '#select_all', function() {
            $(".emp_checkbox").prop("checked", this.checked);
            $("#select_count").html($("input.emp_checkbox:checked").length + " Selected");
        });
        $(document).on('click', '.emp_checkbox', function() {
            if ($('.emp_checkbox:checked').length == $('.emp_checkbox').length) {
                $('#select_all').prop('checked', true);
            } else {
                $('#select_all').prop('checked', false);
            }
            $("#select_count").html($("input.emp_checkbox:checked").length + " Selected");
        });
        // delete selected records
        jQuery('#delete_records').on('click', function(e) {
            var employee = [];
            $(".emp_checkbox:checked").each(function() {
                employee.push($(this).data('emp-id'));
            });
            if (employee.length <= 1) {
                alert("Please select 2 or more records.");
            } else {
                WRN_PROFILE_DELETE = "Are you sure you want to Return? " + (employee.length > 1 ? "these" : "this") + " row?";
                var checked = confirm(WRN_PROFILE_DELETE);
                if (checked == true) {
                    var selected_values = employee.join(",");
                    $.ajax({
                        type: "POST",
                        url: "return_item_multiple.php",
                        cache: false,
                        data: 'emp_id=' + selected_values,
                        success: function(response) {
                            // // remove deleted employee rows
                            // var emp_ids = response.split(",");
                            // for (var i = 0; i < emp_ids.length; i++) {
                            //     // $("#" + emp_ids[i]).remove();
                            //     if (emp_ids[i] != 0) {
                            //         var showserial = emp_ids[i];
                            //     }
                            // }
                            // var showserial1 = showserial.split(",");
                            // console.log(showserial1);
                            // alert(showserial1);
                            // location.reload();
                            alert(response);
                            location.reload();
                        }
                    });
                }
            }
        });
    });
</script>
<?php
require('footer.php');
?>