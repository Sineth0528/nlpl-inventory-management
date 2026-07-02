<?php
require('header.php');

$date = date('Y-m-d');

$id = get_safe_value($con, $_GET['id']);
$softres = mysqli_query($con, "SELECT * FROM `softwear` WHERE productkey='$id' ");
$softrow = mysqli_fetch_assoc($softres);
$softpack = $softrow['package'];
$productkey = $softrow['productkey'];
$newqty = $softrow['remaningqty'];

$jobid = get_safe_value($con, $_GET['jobid']);
$jobres = mysqli_query($con, "select a.*, d.fname, d.department from jobs a left join user d on a.empno=d.epfno WHERE a.id = '$jobid' ");
$jobrow = mysqli_fetch_assoc($jobres);
$empno = $jobrow['empno']; //empno
$usedsoftwearname = $jobrow['productid'];

$nameres = mysqli_query($con, "SELECT * FROM `softwear` WHERE productkey='$usedsoftwearname'");
$namerow = mysqli_fetch_assoc($nameres);
$qty = $namerow['remaningqty'];


if (isset($_POST['adduser'])) {

    //check warrenty period
    $date1 = date_create(date("Y-m-d"));
    $date2 = date_create($namerow['endlicene']);
    $diff = date_diff($date1, $date2);
    $datecheck = $diff->format("%R%a");

    if ($datecheck > 0) {
        $remaningqty = $qty + 1;
        mysqli_query($con, "UPDATE `softwear` SET `remaningqty`='$remaningqty' WHERE productkey='$usedsoftwearname'");
    }

    //assign softwear tabel status set zero
    mysqli_query($con, "UPDATE `assign_software` SET `status`='0', removedday='$date' WHERE productkey='$usedsoftwearname' AND empno='$empno'");

    //Insert data to assign software table
    mysqli_query($con, "INSERT INTO `assign_software`( `empno`, `softpackage`, `productkey`, `issuedate` , `type` , `status`) VALUES ('$empno', '$softpack', '$productkey', '$date', 'user' , '1')");

    //qty reduse
    $remaningqty = $newqty - 1;
    mysqli_query($con, "UPDATE `softwear` SET `remaningqty`='$remaningqty' WHERE productkey='$id'");

    echo "<script> alert('Software Assigend!'); window.location.href='requestedjobs.php'; </script>";
}


?>

<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">


                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Assign</h3>
                </div>


                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">
                                <h6>Job : <?php echo $jobrow['details'] . " (" . $namerow['package']  . ")"; ?> </h6>

                                <form method="POST" action="">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>EMP</th>
                                                <th>Old Key</th>
                                                <th>Product</th>
                                                <th>New Key</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><?php echo $jobrow['empno'] . "-" . $jobrow['fname'] . "-" . $jobrow['department'] ?></td>
                                                <td><?php echo $jobrow['productid'] ?></td>
                                                <td><?php echo $softrow['package']  ?></td>
                                                <td><?php echo $id ?></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <br>
                                    <button class="btn btn-primary" type="submit" name="adduser">Apply</button>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require('footer.php');
?>