<?php
require('header.php');

//fro delete button
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);

        mysqli_query($con, "UPDATE `jobs` SET delete_status = '0' , `status`='0' WHERE id='$id' ");

        echo "<script> alert('Job Removed!'); window.location.href='jobs.php'; </script>";
    }
}

//query for tabel view
$empno = $_SESSION['empno'];
$sql   = "select a.*,b.model , b.model_number, b.categorie, c.package, d.name , e.fname  from jobs a 
                                        left join item b on a.productid=b.serial 
                                        left join softwear C on a.productid=c.productkey 
                                        left join job_status d on a.status = d.id 
                                        left join user e on a.assigned_person = e.id 
                                        WHERE a.delete_status IS NULL AND a.empno='$empno' ORDER BY a.id DESC";
$res   =  mysqli_query($con, $sql);
$count = mysqli_num_rows($res);

?>

<div class="page-wrapper">
    <!-- Page header -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <!-- Page pre-title -->
                    <div class="page-pretitle" id="runningTime">
                        <!-- real show time -->
                    </div>
                    <h2 class="page-title">
                        <a href="index.php"><img style='float: left;' src="images/back.png" alt="" height="50"></a>
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <!-- Page body -->
    <div class="page-body">
        <div class="container-xxl">
            <?php if ($count > 0) {
            ?>
                <div class="row row-deck row-cards">
                    <div class="col-16">
                        <div class="card border-success">
                            <div class="card-header">
                                <h3 class="card-title">Requested Jobs</h3>
                            </div>
                            <div class="table-responsive">
                                <table id="example" class="table card-table table-vcenter text-nowrap cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>JobID</th>
                                            <th>Product</th>
                                            <th>Type</th>
                                            <th>Job</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th>Solution</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>

                                            <?php
                                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                                <td><?php echo $row['id'] ?></td>

                                                <td><?php

                                                    if ($row['type'] == 'item') {
                                                        echo $row['model'] . " - " . $row['model_number'] . " (" . $row['categorie'] . ")";
                                                    } else if ($row['type'] == 'software') {
                                                        echo $row['package'];
                                                    }

                                                    ?></td>
                                                <td><?php echo ($row['type'] == '0') ? "Pending" : ucwords($row['type'])  ?></td>
                                                <td><?php echo ucwords($row['details']) ?></td>
                                                <td><?php echo $row['date'] ?></td>
                                                <td><?php
                                                    $status = $row['name'];
                                                    switch ($status) {
                                                        case "New":
                                                            echo "<span class='badge bg-primary me-1'></span>" . $row['name'];
                                                            break;
                                                        case "Assigend":
                                                            echo "<span class='badge bg-info me-1'></span>" . $row['name']  . " ( " . $row['fname'] . " ) ";
                                                            break;
                                                        case "Processing":
                                                            echo "<span class='badge bg-secondary me-1'></span>" . $row['name']  . " ( " . $row['fname'] . " ) ";
                                                            break;
                                                        case "Out for Repair":
                                                            echo "<span class='badge bg-warning me-1'></span>" . $row['name']  . " ( " . $row['fname'] . " ) ";
                                                            break;
                                                        case "Broken - Not Fixable":
                                                            echo "<span class='badge bg-danger me-1'></span>" . $row['name']  . " ( " . $row['fname'] . " ) ";
                                                            break;
                                                        default:
                                                            echo "<span class='badge bg-success me-1'></span>" . $row['name']  . " ( " . $row['fname'] . " ) ";
                                                    }
                                                    ?></td>
                                                <td>
                                                    <?php if ($status == "Out for Repair") {
                                                        $order_status = $row['order_status'];
                                                        if ($order_status != "99") {
                                                            $order_status = $order_status - 1;
                                                        }
                                                        $repair_query = mysqli_query($con, "SELECT status_name_after FROM item_repair_outside_status WHERE id = '$order_status'");
                                                        $repair_row   = mysqli_fetch_assoc($repair_query);
                                                        echo $repair_row['status_name_after'];
                                                    } ?>


                                                </td>
                                                <td><?php echo $row['solution'] ?></td>

                                                <td>
                                                    <?php
                                                    if ($row['status'] == 6) {
                                                        echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();'  href='?type=delete&id=" . $row['id'] . "'> Delete</a>";
                                                    }
                                                    ?>
                                                </td>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else {
                echo "<h3 class='card-title'>No Data To View</h3>";
            } ?>
        </div>
    </div>


    <?php
    require('footer.php');
    ?>