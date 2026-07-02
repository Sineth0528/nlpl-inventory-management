<?php
require('header.php');
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Buffer Stock</h1>
        <div class="card mb-4">
            <div class="card-body border-top">
                <form method="POST" action="formhandle.php">
                    <div>
                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getstock"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Stock Details</button>
                    </div>
                </form>

            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Buffer Stock
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Qty</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>

                        <tr>
                            <?php
                            //fetch data to show
                            $res = mysqli_query($con, "SELECT `categorie`,COUNT(*) AS qty FROM buffer_stock WHERE proassign='1' AND status = '1' AND NOT `categorie`='Software' GROUP BY categorie");
                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                <td><?php echo $row['categorie'] ?></td>
                                <td><?php echo $row['qty'] ?></td>
                                <!-- <td align="center"><?php //echo "<a class='btn btn-primary btn-sm' href='viewstockitem.php?id=" . $row['categorie'] . "'>View</a>"; 
                                                        ?></td> -->
                                <td></td>

                        </tr>
                    <?php } ?>

                    <tr>
                        <td>Software</td>
                        <td>-</td>
                        <td align="center"><?php echo "<a class='btn btn-primary btn-sm' href='viewstocksoft.php'>View</a>"; ?></td>
                    </tr>

                    <tr>
                        <td>Computer Spare Parts Item</td>
                        <td>-</td>
                        <td align="center"><?php echo "<a class='btn btn-primary btn-sm' href='viewstockspareparts.php'>View</a>"; ?></td>
                    </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php
require('footer.php');
?>