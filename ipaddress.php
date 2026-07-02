<?php
require('header.php');

//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {

        $id         = get_safe_value($con, $_GET['id']); //ip tabel ipadress

        $sql        = mysqli_query($con, "SELECT * FROM `ip` where `ip`.`ipaddress`='$id' ");
        $row        = mysqli_fetch_assoc($sql);

        $itemserial = $row['itemserial']; //to get update item table ipavilibale
        $device     = $row['device']; //to get update other device tabel ipavialabe

        if ($row['type'] == 'IT') {
            mysqli_query($con, "UPDATE item set ipassign='1' WHERE serial= '$itemserial' ");
        } else {
            mysqli_query($con, "UPDATE `other_device` SET `ipassign`= '1' WHERE `id`='$device' ");
        }

        $update_sql = " UPDATE `ip` SET `available` = '1', `device`= NULL , `itemserial`= NULL, `type` = NULL WHERE `ip`.`ipaddress` = '$id' ";
        mysqli_query($con, $update_sql);

        echo "<script> alert('ip address Deleted!'); window.location.href='ipaddress.php'; </script>";
    }
}

?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Ip Address Details Table</h1>
        <div class="card mb-4">
            <div class="card-body border-top">

                <form method="POST" action="formhandle.php">
                    <div>
                        <button style='float: right;' class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getip"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Assign Ip address details</button>
                    </div>
                </form>

                <a style='text-decoration:none;' href="addip.php">
                    <h5>Assign Ip address</h5>
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                IP Address
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>IP</th>
                            <th>Device</th>
                            <th>User</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            //fetch data to show
                            $sql = "select a.*, b.*, c.categorie , d.empno ,d.status, b.categorie as othercat from ip a left join other_device b on a.device=b.id left join item c on a.itemserial=c.serial left join assign_product d on a.itemserial = d.item_serial where d.status = '1' OR d.status IS NULL AND a.available='0' ORDER BY a.id ";
                            $res = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                <td><?php echo $row['ipaddress'] ?></td>
                                <td><?php
                                    if ($row['type'] == 'IT') {
                                        echo $row['device'] . " - " . $row['itemserial'];
                                    } else {
                                        echo $row['name'] . " - " . $row['othercat'];
                                    }
                                    ?></td>

                                <td><?php
                                    if ($row['type'] == 'IT') {
                                        $empno  = $row['empno'];
                                        $empres = mysqli_query($con, "SELECT * FROM `user` WHERE epfno = '$empno' ");
                                        $numrows = mysqli_num_rows($empres);

                                        if ($numrows > 0) {
                                            $emprow = mysqli_fetch_assoc($empres);
                                            echo $empno . " - " . $emprow['fname'] . " - " . $emprow['department'];
                                        }
                                    } else {
                                        echo $row['belong'];
                                    }
                                    ?></td>

                                <td align="center">
                                    <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();' href='?type=delete&id=" . $row['ipaddress'] . "'>Remove</a>"; ?>
                                </td>

                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script>
    function myConfirm() {
        var result = confirm("Want to delete?");
        if (result) {
            return true;
        } else {
            return false;
        }
    }
</script>

<?php
require('footer.php');
?>