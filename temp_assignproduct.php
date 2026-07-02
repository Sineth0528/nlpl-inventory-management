<?php
require('header.php');

//to fetch data to table
$sql = "SELECT a.id AS temp_id,  a.issuedate, b.*, c.fname, c.department, c.epfno
            FROM temp_assign a
            INNER JOIN item b ON a.item_serial = b.serial
            INNER JOIN user c ON a.empno = c.epfno
            WHERE a.status = '1'
            ORDER BY b.id DESC";


$res = mysqli_query($con, $sql);

$removedate = date('Y-m-d');

if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    //return item
    if ($type == 'return') {
        $id = get_safe_value($con, $_GET['id']);

        $res_return = mysqli_query($con, "select * from temp_assign where id='$id'");
        $rowreturn = mysqli_fetch_assoc($res_return);

        $serialkey = $rowreturn['item_serial'];
        $typeproduct = $rowreturn['type'];

        //check job to return because when item repair to vendor
        $job_check     = mysqli_query($con, "SELECT order_status, repaired_date, id FROM jobs WHERE productid = '$serialkey' AND order_status IS NOT NULL ORDER BY id DESC LIMIT 1");
        $job_row       = mysqli_fetch_assoc($job_check);

        if (mysqli_num_rows($job_check) == 0) {
            $checkrow = 0;
        } else {
            $checkrow = 1;
        }

        if (($checkrow != 0) && ($job_row['repaired_date'] == null)) {
            echo "<script> alert('Item Cant Returned! Because Its Out of Repair!'); window.location.href='assignproduct.php'; </script>";
        } else {
            if ($typeproduct == 'item') {
                mysqli_query($con, "UPDATE item SET item_status='USED' WHERE serial='$serialkey'");
                mysqli_query($con, "UPDATE buffer_stock SET proassign='1' WHERE item_serial = '$serialkey'");
                mysqli_query($con, "UPDATE `ip` SET `available` = '1', `device`='' , `itemserial`='', `type` = '' WHERE `ip`.`itemserial` = '$serialkey'");
            } else {
                mysqli_query($con, "UPDATE spare_parts SET status='1' WHERE serial='$serialkey'");
            }

            mysqli_query($con, "UPDATE temp_assign SET status = '0' WHERE id='$id'");

            echo "<script> alert('Item Returend!'); window.location.href='temp_assignproduct.php'; </script>";
        }
    }
}

?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h3 align="center">Tempory Assign Product</h3>
        <div class="card mb-4">

            <div class="card-body border-top">
                <a style='text-decoration:none; font-size: 1.25rem;margin-top: 0; margin-bottom: 0.5rem;font-weight: 500; line-height: 1.2;' href="tempory_item_assign.php">
                    Assign Item
                </a>
            </div>

            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>EMPNO</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Categorie</th>
                            <th>Serial Key</th>
                            <th>Isuue Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>


                        <?php
                        while ($row = mysqli_fetch_assoc($res)) {
                        ?>
                            <tr>
                                <td><?php echo $row['epfno'] ?></td>
                                <td><?php echo $row['fname'] ?></td>
                                <td><?php echo $row['department'] ?></td>
                                <td><?php echo $row['categorie']; ?></td>
                                <td><?php echo $row['serial'] ?></td>
                                <td><?php echo $row['issuedate'] ?></td>
                                <td>
                                    <?php echo "<a class='btn btn-primary btn-sm' href='?type=return&id=" . $row['temp_id'] . "'>Return</a> &nbsp; &nbsp; &nbsp;"; ?>
                                </td>
                            </tr>
                        <?php
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php
require('footer.php');
?>