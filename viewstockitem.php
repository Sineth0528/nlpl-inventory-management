<?php
require('header.php');

if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "SELECT item.* FROM buffer_stock,item WHERE item.categorie='$id' AND item.serial=buffer_stock.item_serial AND `proassign`='1' AND buffer_stock.status != '0'");
}

?>
<main>
    <div class="container-fluid px-4">
        <a href="bufferstock.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
        <h1 class="mt-4"><?php echo $id ?></h1>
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
                            while ($row = mysqli_fetch_assoc($res)) { ?>
                                <td><?php echo $row['inventoryId'] ?></td>
                                <td><?php echo $row['manufacture'] ?></td>
                                <td><?php echo $row['serial'] ?></td>
                                <td><?php echo $row['model'] ?></td>
                                <td><?php echo $row['model_number'] ?></td>
                                <td align="center"><?php echo "<a class='btn btn-success btn-sm' href='assignitem.php?id=" . $row['serial'] . "'>Assign</a>"; ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
<?php
require('footer.php');
?>