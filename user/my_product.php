<?php
require('header.php');

$empno = $_SESSION['empno'];

//query for tabel view item
$sql_item   = "SELECT item.*, assign_product.issuedate, assign_product.removedday FROM item, assign_product WHERE item.serial=assign_product.item_serial AND assign_product.empno='$empno' AND assign_product.status = '1' ORDER BY categorie";
$res_item    =  mysqli_query($con, $sql_item);
$count_item = mysqli_num_rows($res_item);

//query for tabel tempory item
$sql_item_temp   = "SELECT item.* FROM item, temp_assign WHERE item.serial=temp_assign.item_serial AND temp_assign.empno='$empno' AND temp_assign.status = '1' ORDER BY categorie";
$res_item_temp   = mysqli_query($con, $sql_item_temp);
$count_item_temp = mysqli_num_rows($res_item_temp);

//query for tabel view software
$sql_soft   = "SELECT softwear.*, assign_software.issuedate, assign_software.removedday  FROM softwear, assign_software WHERE softwear.productkey=assign_software.productkey AND assign_software.empno='$empno' ";
$res_soft   =  mysqli_query($con, $sql_soft);
$count_soft = mysqli_num_rows($res_soft);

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
        <div class="container-xl">
            <?php if (($count_item > 0) || ($count_item_temp > 0)) { ?>
                <div class="row row-deck row-cards">
                    <div class="col-12">
                        <div class="card border-success">
                            <div class="card-header">
                                <h3 class="card-title">My Items</h3>
                            </div>
                            <div class="table-responsive">
                                <table id="example" class="table card-table table-vcenter text-nowrap cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Categorie</th>
                                            <th>Manufacturer</th>
                                            <th>Item Model Name </th>
                                            <th>Serial</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <?php
                                            if ($count_item > 0) {
                                                while ($row = mysqli_fetch_assoc($res_item)) { ?>
                                                    <td><?php echo "<span class='badge bg-success me-1'></span>" . $row['categorie'] ?></td>
                                                    <td><?php echo $row['manufacture'] ?></td>
                                                    <td><?php echo $row['model_number'] ?></td>
                                                    <td><?php echo $row['serial'] ?></td>
                                        </tr>
                                    <?php  }
                                            }

                                            if ($count_item_temp > 0) {
                                                while ($row1 = mysqli_fetch_assoc($res_item_temp)) { ?>
                                        <td><?php echo "<span class='badge bg-secondary me-1'></span>" . $row1['categorie'] ?></td>
                                        <td><?php echo $row1['manufacture'] ?></td>
                                        <td><?php echo $row1['model_number'] ?></td>
                                        <td><?php echo $row1['serial'] ?></td>
                                        </tr>
                                <?php }
                                            } ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else {
                echo "<h3 class='card-title'>No Data To View</h3>";
            } ?>

            <?php if ($count_soft > 0) { ?>
                <hr>
                <div class="row row-deck row-cards">
                    <div class="col-12">
                        <div class="card border-success">
                            <div class="card-header">
                                <h3 class="card-title">My Software</h3>
                            </div>
                            <div class="table-responsive">
                                <table id="example" class="table card-table table-vcenter text-nowrap cell-border" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Package Name</th>
                                            <th>Product Key</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <?php
                                            while ($row = mysqli_fetch_assoc($res_soft)) { ?>
                                                <td><?php echo $row['package'] ?></td>
                                                <td><?php echo $row['productkey'] ?></td>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <?php
    require('footer.php');
    ?>