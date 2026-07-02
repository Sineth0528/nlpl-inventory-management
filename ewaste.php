<?php
require('header.php');

$sql = "SELECT * FROM ewaste WHERE status = '1' ORDER BY date DESC , id desc";
$res = mysqli_query($con, $sql);


if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);
        $date = date('Y-m-d');

        mysqli_query($con, "UPDATE `ewaste` SET `transfer_date` = '$date' , status = '0'  WHERE `ewaste`.`id` = '$id'");
        echo "<script> alert('Item Transferd!'); window.location.href='ewaste.php'; </script>";
    }

    /*
    if ($type == 'alldelete') {

        mysqli_query($con, "UPDATE `ewaste` SET `status`= '0'");
        echo "<script> alert('All Item Deleted!'); window.location.href='ewaste.php'; </script>";
    } */
}
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">E waste Table</h1>
        <div class="card mb-4">
        </div>
        <div class="card mb-4">
            <div class="card-header border-top">
                <form method="POST" action="formhandle.php">
                    <div>
                        <!-- <div class="form-floating mb-3">
                            <input class="form-control form-control-sm" type="date" name="ewastedate" />
                            <label>Date</label>
                        </div> -->
                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getewaste" value="<?php echo null ?>"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Ewaste List</button>
                </form>
                <?php //echo "<a style='float: right; ' class='btn btn-danger btn-sm' onclick='return myConfirm();' href='?type=alldelete'>Remove All</a>"; 
                ?>
            </div>

        </div>


        <div class="card-body">
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Categorie</th>
                        <th>Model</th>
                        <th>Serial Key</th>
                        <th>Reason</th>
                        <th>Ewasted Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>

                        <?php
                        while ($row = mysqli_fetch_assoc($res)) {
                            $serial = $row['serialkey'];
                            if ("Item" == $row['name']) {
                                $count_query = mysqli_query($con, "SELECT id FROM item WHERE serial = '$serial'");
                                $count = mysqli_num_rows($count_query);
                            } else {
                                $count_query = mysqli_query($con, "SELECT id FROM spare_parts WHERE serial = '$serial'");
                                $count = mysqli_num_rows($count_query);
                            }

                            if ($count == 1) {
                                $fetchdata = mysqli_fetch_assoc($count_query);
                                $id = $fetchdata['id'];
                            }

                        ?>
                            <td><?php echo $row['name'] ?></td>
                            <td><?php echo $row['category'] ?></td>
                            <td><?php echo $row['productkey'] ?></td>

                            <td><?php if (("Item" == $row['name']) && ($count == 1)) {
                                    echo "<a style='text-decoration:none; color: #000000; font-weight:bold;' href='itemspec.php?id=" . $id . "&showtype=ewaste'>" . $serial . "</a>";
                                } else if (("Spare Part" == $row['name']) && ($count == 1)) {
                                    echo "<a style='text-decoration:none; color: #000000; font-weight:bold;' href='sparepartsspec.php?id=" . $id . "&showtype=spareewaste'>" . $serial . "</a>";
                                } else if ($count == 0) {
                                    echo "<a style='text-decoration:none; color: #000000; font-weight:bold;'>" . $serial . "</a>";
                                }
                                ?>
                            </td>

                            <td><?php echo $row['reason'] ?></td>
                            <td><?php echo $row['date'] ?></td>
                            <?php if (!isset($row['transfer_date'])) { ?>
                                <td>
                                    <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();' href='?type=delete&id=" . $row['id'] . "'>Transfer</a>"; ?>
                                </td>
                            <?php } ?>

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