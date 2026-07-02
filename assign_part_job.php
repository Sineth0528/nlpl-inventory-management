<?php
require("connection.php");

if (isset($_POST['action']) && $_POST['action'] == 'add_item') {
    $id = $_POST['id']; //item serial
    $jobid = $_POST['jobid']; //job id

    $date = date('Y-m-d');

    $job_query = mysqli_query($con, "SELECT * FROM jobs WHERE id = '$jobid'");
    $row_job = mysqli_fetch_assoc($job_query);
    $userempno = $row_job['empno'];
    $old_serial = $row_job['productid'];

    //insert new item
    mysqli_query($con, "INSERT INTO `assign_product`(`item_serial`, `empno`, `issuedate`, `status` , type) VALUES ('$id','$userempno','$date' , '1' , 'item')");
    mysqli_query($con, "UPDATE `buffer_stock` SET proassign='0' WHERE item_serial='$id'");
    mysqli_query($con, "UPDATE `item` SET last_user='$userempno' WHERE serial='$id'");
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

    //check double insert ewaste item
    $check_ewaste_query = mysqli_query($con, "SELECT * FROM ewaste WHERE serialkey = '$old_serial'");
    $count_ewaste = mysqli_num_rows($check_ewaste_query);
    if ($count_ewaste == 0) {
        mysqli_query($con, "INSERT INTO`ewaste` (`id`, `category`, `name`, `serialkey`, `productkey`, `lastuser`, `date`, `status`, `reason` , transfer_date)
             VALUES (NULL , '$cat','$name','$old_serial', NULL , '$empno','$date','1' , '$reason' , NULL)");
    }
    //end of old item update

    echo 1;
}
