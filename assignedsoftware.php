<?php
require('header.php');

//delete data 
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']); //assignsoftware id

        $resassisofware = mysqli_query($con, "SELECT * FROM assign_software WHERE id = '$id'");
        $rowassisoftware = mysqli_fetch_assoc($resassisofware);
        $empno = $rowassisoftware['empno'];
        $itemserial = $rowassisoftware['item_serial'];
        $typedb = $rowassisoftware['type'];

        if ($typedb == "user") {

            $res = mysqli_query($con, "SELECT softwear.* FROM softwear,assign_software WHERE softwear.productkey=assign_software.productkey AND empno='$empno'");
            $row = mysqli_fetch_assoc($res);

            $productkey = $row['productkey'];
            $softid = $row['id'];

            $removedday = date('Y-m-d');

            if ($row['endlicene'] == 0) {
                $expiredate = 0;;
            } else {
                $date1 = date_create(date("Y-m-d"));
                $date2 = date_create($row['endlicene']);
                $diff = date_diff($date1, $date2);
                $expiredate = $diff->format("%R%a");
            }

            if ($expiredate >= 0) {
                $remqty = $row['remaningqty'] + 1;
                mysqli_query($con, "UPDATE `softwear` SET `remaningqty`='$remqty' WHERE `productkey`='$productkey'");
                mysqli_query($con, "UPDATE assign_software SET status='0' , removedday = '$removedday' WHERE empno='$empno' AND `productkey`='$productkey' ");
                echo "<script> alert('Item Return to stock!'); window.location.href='assignedsoftware.php'; </script>";
            } else {
                mysqli_query($con, "UPDATE assign_software SET status='0' , removedday = '$removedday' WHERE empno='$empno'"); //delete from assign tabel
                mysqli_query($con, "UPDATE `softwear` SET `status`='0' WHERE `productkey`='$productkey'"); //hide from ui
                echo "<script> alert('Item Deleted!'); window.location.href='assignedsoftware.php'; </script>";
            }
        } else {

            $res = mysqli_query($con, "SELECT softwear.* FROM softwear,assign_software WHERE softwear.productkey=assign_software.productkey AND assign_software.id='$id'");
            $row = mysqli_fetch_assoc($res);
            $productkey = $row['productkey'];


            $removedday = date('Y-m-d');
            if ($row['endlicene'] == 0) {
                $expiredate = 0;;
            } else {
                $date1 = date_create(date("Y-m-d"));
                $date2 = date_create($row['endlicene']);
                $diff = date_diff($date1, $date2);
                $expiredate = $diff->format("%R%a");
            }

            if ($expiredate >= 0) {
                $remqty = $row['remaningqty'] + 1;

                mysqli_query($con, "UPDATE `softwear` SET `remaningqty`='$remqty' WHERE `productkey`='$productkey'");
                mysqli_query($con, "UPDATE assign_software SET status='0' , removedday = '$removedday' WHERE item_serial='$itemserial' AND `productkey`='$productkey' ");
                echo "<script> alert('Item Retun to stock!'); window.location.href='assignedsoftware.php'; </script>";
            } else {
                mysqli_query($con, "UPDATE assign_software SET status='0' , removedday = '$removedday' WHERE item_serial='$itemserial'"); //delete from assign tabel
                mysqli_query($con, "UPDATE `softwear` SET `status`='0' WHERE `productkey`='$productkey'"); //hide from ui
                echo "<script> alert('Item Deleted!'); window.location.href='assignedsoftware.php'; </script>";
            }
        }
    }
}
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Assign Software</h1>
        <div class="card mb-4">

            <div class="card-body border-top">
                <form method="POST" action="formhandle.php">
                    <div>
                        <button class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getsoftpro"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Assign Software details</button>
                    </div>
                </form>

            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Assign Software
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>type</th>
                            <th>EMPNO</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Item Serial</th>
                            <th>Package Name</th>
                            <th>Product Key</th>
                            <th>Isuue Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            //to fetch data to table
                            $sql = "select a.id as sid, a.* , b.model_number , b.serial, c.package , c.productkey , d.* , e.empno AS employee, f.department AS dep , f.fname AS assname  from assign_software a 
                                        left join item b on a.item_serial=b.serial 
                                        left join softwear c on c.productkey=a.productkey 
                                        left join user d on d.epfno=a.empno
                                        LEFT JOIN assign_product e ON e.item_serial = a.item_serial
                                        LEFT JOIN user f ON f.epfno = e.empno
                                        WHERE a.status = '1' AND e.`status` = '1' ORDER BY a.issuedate DESC";
                            $res = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                <td><?php echo ucfirst($row['type'])  ?></td>
                                <td>
                                    <?php if ($row['epfno'] == null) {
                                        echo $row['employee'];
                                    } else {
                                        echo $row['epfno'];
                                    }  ?>
                                </td>
                                <td>
                                    <?php if ($row['epfno'] == null) {
                                        echo $row['assname'];
                                    } else {
                                        $row['fname'];
                                    }  ?>
                                </td>
                                <td>
                                    <?php if ($row['epfno'] == null) {
                                        echo $row['dep'];
                                    } else {
                                        $row['department'];
                                    }  ?>
                                </td>
                                <td><?php echo $row['id'] ?></td>
                                <td><?php echo $row['package'] ?></td>
                                <td><?php echo $row['productkey'] ?></td>
                                <td><?php echo $row['issuedate'] ?></td>


                                <td align="center">
                                    <?php echo "<a class='btn btn-primary btn-sm' onclick='return myConfirm();' href='?type=delete&id=" . $row['sid'] . "'>Return</a>"; ?>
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