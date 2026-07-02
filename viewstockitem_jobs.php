<?php
require('header.php');

if (isset($_GET['jobid']) && $_GET['jobid'] != '') {

    $jobid = get_safe_value($con, $_GET['jobid']);
    $cat = get_safe_value($con, $_GET['cat']);
    $res = mysqli_query($con, "SELECT item.* FROM buffer_stock,item WHERE item.categorie='$cat' AND item.serial=buffer_stock.item_serial AND `proassign`='1' AND buffer_stock.status != '0'");
}

//add item
if (isset($_POST['add'])) {
    $new_serial = $_POST['id']; //new item serial
    // $model_new = $_POST['model_new'];

    //getting model type
    $model_type_query = mysqli_query($con, "SELECT * FROM item WHERE serial= '$new_serial'");
    $model_type_row   = mysqli_fetch_assoc($model_type_query);
    $model_new        = $model_type_row['model'];

    $date = date('Y-m-d');

    $job_query = mysqli_query($con, "SELECT * FROM jobs WHERE id = '$jobid'");
    $row_job = mysqli_fetch_assoc($job_query);
    $userempno = $row_job['empno'];
    $old_serial = $row_job['productid'];

    //insert new item
    mysqli_query($con, "INSERT INTO `assign_product`(`item_serial`, `empno`, `issuedate`, `status` , type) VALUES ('$new_serial','$userempno','$date' , '1' , 'item')");
    mysqli_query($con, "UPDATE `buffer_stock` SET proassign='0' WHERE item_serial='$new_serial'");
    mysqli_query($con, "UPDATE `item` SET last_user='$userempno' WHERE serial='$new_serial'");
    //end of insert new item

    //old item update
    $result = mysqli_query($con, "select  b.model , b.categorie as itemcat , b.model_number , b.serial ,c.fname , c.epfno , c.department ,a.issuedate ,a.status, a.id AS assignid , a.type , d.name , d.serial as spareserial, d.categorie as sparecat from assign_product a 
                                    left join item b on a.item_serial=b.serial 
                                    left join user c on a.empno=c.epfno 
                                    left join spare_parts d on a.item_serial = d.serial
                                    WHERE a.item_serial= '$old_serial'");
    $rowresult = mysqli_fetch_assoc($result);


    $name = $rowresult['model'] . " - " . $rowresult['model_number'];
    $cat = $rowresult['itemcat'];
    $model = $rowresult['model_number'];

    mysqli_query($con, "UPDATE item SET item_status = '0' WHERE serial='$old_serial'");
    mysqli_query($con, "UPDATE `buffer_stock` SET `status` = '1' , proassign = '1' WHERE `buffer_stock`.`item_serial` = '$old_serial'");
    mysqli_query($con, "UPDATE assign_product SET removedday = '$date' , status = '0' WHERE item_serial='$old_serial'");

    //check if ip assign or not 
    $check_ip_asign = mysqli_query($con, "SELECT * FROM ip WHERE itemserial = '$old_serial'");

    if (mysqli_num_rows($check_ip_asign) > 0) {
        $check_ip_row = mysqli_fetch_assoc($check_ip_asign);
        $ip_address   = $check_ip_row['ipaddress'];
        mysqli_query($con, "UPDATE `ip` SET device = '$model_new', itemserial = '$new_serial' WHERE ipaddress = '$ip_address'");
    }

    echo "<script>alert('Replaced!!'); window.open('', '_self').close();</script>";
}

//remove and add item
if (isset($_POST['delete'])) {

    $new_serial = $_POST['id']; //new item serial

    $date = date('Y-m-d');

    $job_query = mysqli_query($con, "SELECT * FROM jobs WHERE id = '$jobid'");
    $row_job = mysqli_fetch_assoc($job_query);
    $userempno = $row_job['empno'];
    $old_serial = $row_job['productid'];

    //insert new item
    mysqli_query($con, "INSERT INTO `assign_product`(`item_serial`, `empno`, `issuedate`, `status` , type) VALUES ('$new_serial','$userempno','$date' , '1' , 'item')");
    mysqli_query($con, "UPDATE `buffer_stock` SET proassign='0' WHERE item_serial='$new_serial'");
    mysqli_query($con, "UPDATE `item` SET last_user='$userempno' WHERE serial='$new_serial'");
    //end of insert new item

    //old item update
    $result = mysqli_query($con, "select  b.model , b.categorie as itemcat , b.model_number , b.serial ,c.fname , c.epfno , c.department ,a.issuedate ,a.status, a.id AS assignid , a.type , d.name , d.serial as spareserial, d.categorie as sparecat from assign_product a 
                                    left join item b on a.item_serial=b.serial 
                                    left join user c on a.empno=c.epfno 
                                    left join spare_parts d on a.item_serial = d.serial
                                    WHERE a.item_serial= '$old_serial'");
    $rowresult = mysqli_fetch_assoc($result);


    $name = $rowresult['model'] . " - " . $rowresult['model_number'];
    $cat = $rowresult['itemcat'];

    mysqli_query($con, "UPDATE item SET item_status = '0' WHERE serial='$old_serial'");
    mysqli_query($con, "UPDATE `buffer_stock` SET `status` = '0' , proassign = '0' WHERE `buffer_stock`.`item_serial` = '$old_serial'"); //buffer stock status = 0
    mysqli_query($con, "UPDATE assign_product SET removedday = '$date' , status = '0' WHERE item_serial='$old_serial'");
    mysqli_query($con, "UPDATE `ip` SET `device`='',`available`='1',`itemserial`='' WHERE `itemserial`='$old_serial'"); //remove from ip tabel

    //check double insert ewaste item
    $check_ewaste_query = mysqli_query($con, "SELECT * FROM ewaste WHERE serialkey = '$old_serial'");
    $count_ewaste = mysqli_num_rows($check_ewaste_query);
    if ($count_ewaste == 0) {
        mysqli_query($con, "INSERT INTO`ewaste` (`id`, `category`, `name`, `serialkey`, `productkey`, `lastuser`, `date`, `status`, `reason` , transfer_date)
             VALUES (NULL , '$cat','$name','$old_serial', NULL , '$userempno','$date','1' , 'OLD' , NULL)");
    }

    $check_ip_asign = mysqli_query($con, "SELECT * FROM ip WHERE itemserial = '$old_serial'");
    if (mysqli_num_rows($check_ip_asign) > 0) {
        $check_ip_row = mysqli_fetch_assoc($check_ip_asign);
        $ip_address   = $check_ip_row['ipaddress'];
        mysqli_query($con, "UPDATE `ip` SET device = NULL , itemserial = NULL, available = 1, type = NULL WHERE ipaddress = '$ip_address'");
    }

    echo "<script>alert('Replaced & Ewasted!!'); window.open('', '_self').close();</script>";
}


?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><?php echo $cat ?></h1>
        <div class="card mb-4">

        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>

            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>Inventory Id</th>
                            <th>Manufacturer</th>
                            <th>Serial</th>
                            <th>Model</th>
                            <th>Model_Number</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            while ($row = mysqli_fetch_assoc($res)) {
                                //$new_model = $row['model'];
                            ?>
                                <td><?php echo $row['inventoryId'] ?></td>
                                <td><?php echo $row['manufacture'] ?></td>
                                <td><?php echo $row['serial'] ?></td>
                                <td><?php echo $row['model'] ?></td>
                                <td><?php echo $row['model_number'] ?></td>
                                <td>
                                    <button id="<?php echo $row['serial']; ?>" type="button" class="btn btn-success btn-sm push" data-toggle="modal" data-target="#exampleModalCenter" onclick="passid(this.id)">
                                        Add
                                    </button>
                                </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Model -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Select Your Choice!!</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="POST">
                <div class="modal-body text-center">
                    <div class="form-floating mb-3">
                        <button type="submit" name="add" class="btn btn-success">Only Replace</button>
                        &nbsp;
                        <button type="submit" name="delete" class="btn btn-danger">Ewaste Old Item & Replace</button>
                    </div>
                    <div class="fetched-data"></div>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    // function passid(id, jobid) {
    //     var id = id; //serial
    //     var jobid = jobid;
    //     $.ajax({
    //         type: 'post',
    //         url: 'assign_part_job.php', //Here you will fetch records 
    //         data: {
    //             id: id,
    //             jobid: jobid,
    //             action: 'add_item'
    //         },
    //         success: function(response) {
    //             if (response) {
    //                 alert('Serial added!!')
    //                 window.open('', '_self').close();
    //             } else {
    //                 alert('Not Assigend');
    //             }
    //         }
    //     });
    // }

    function passid(id) {
        var id = id; // This line is redundant since 'id' is already declared as a parameter
        var model = "Test" //Ask Kushan
        $.ajax({
            type: 'post',
            url: 'ewasteidfetch.php', // URL of the PHP script
            data: {
                rowid: id,
                model: model // Pass 'id' and 'model' as data to the PHP script
            },
            success: function(data) {
                $('.fetched-data').html(data); // Show fetched data from database in the element with class 'fetched-data'
            },
            error: function() {
                alert('Error fetching data'); // Handle error if AJAX request fails
            }
        });
    }
</script>

<?php
require('footer.php');
?>