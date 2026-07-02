<?php
require('header.php');

$serial = "";

$res = mysqli_query($con, "SELECT `categorie`,COUNT(*) AS qty FROM spare_parts WHERE status='1' AND `available` IS NULL GROUP BY categorie");

$count = mysqli_num_rows($res);

if (isset($_GET['serial']) && $_GET['serial'] != '') {
    $serial = get_safe_value($con, $_GET['serial']); //serial 
}

?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Computer Spare Parts</h1>
        <div class="card mb-4">

        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>

            </div>
            <div class="card-body">
                <?php if ($count >= 1) { ?>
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
                                while ($row = mysqli_fetch_assoc($res)) { ?>

                                    <td><?php echo ucfirst($row['categorie']) ?></td>
                                    <td><?php echo $row['qty'] ?></td>
                                    <td align="center"><?php echo "<a class='btn btn-primary btn-sm' href='viewstockspareparts_item.php?id=" . $row['categorie'] . "&serial=" . $serial . "'>View</a>"; ?></td>
                            </tr>

                        <?php } ?>

                        </tbody>
                    </table>
                <?php } else {
                    echo "<h3 align='center'>No Data to View</h3>";
                } ?>
            </div>
        </div>
    </div>
</main>
<?php
require('footer.php');
?>