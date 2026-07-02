<?php
require('header.php');

$id = "";

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
}

$res = mysqli_query($con, "SELECT * FROM softwear WHERE remaningqty>0 AND `status`='1' ");
$count = mysqli_num_rows($res);

?>
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Software</h1>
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
                                <th>Package</th>
                                <th>Product Key</th>
                                <th>Remaning Qty</th>
                                <td></td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>

                                <?php
                                while ($row = mysqli_fetch_assoc($res)) { ?>

                                    <td><?php echo $row['package'] ?></td>
                                    <td><?php echo $row['productkey'] ?></td>
                                    <td><?php echo $row['remaningqty'] ?></td>
                                    <?php
                                    if (isset($_GET['id']) && $_GET['id'] != '') { ?>
                                        <td align="center"><?php echo "<a  class='btn btn-success btn-sm' href='assignsoftwarejobs.php?id=" . $row['productkey'] . "&jobid=" . $id . "'>Assign</a>"; ?></td>
                                    <?php } else { ?>
                                        <td align="center"><?php echo "<a  class='btn btn-success btn-sm' href='assignsoftware.php?id=" . $row['productkey'] . "&jobid=" . $id . "'>Assign</a>"; ?></td>
                                    <?php } ?>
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