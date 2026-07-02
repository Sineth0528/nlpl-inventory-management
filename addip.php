<?php
require('header.php');

$ipid = "";
$itemid = "";

$msg = "";

if (isset($_POST['addip'])) {

    $ipid     = $_POST['ip'];
    $dep = $_POST['dep']; //for check other or not

    if ($dep == "other") {
        $otheritem = $_POST['otheritem'];
        mysqli_query($con, "UPDATE ip SET available='0', device='$otheritem', type='OTHER' WHERE id='$ipid' ");
        mysqli_query($con, "UPDATE `other_device` SET `ipassign` = '0' WHERE `id` = '$otheritem'");
        echo "<script> alert('IP Address Assigend!'); window.location.href='ipaddress.php'; </script>";
    } else {
        $itemid = $_POST['item'];
        $res    = mysqli_query($con, "SELECT * FROM item WHERE id='$itemid' ");
        $row    = mysqli_fetch_assoc($res);
        $device = $row['model_number'];
        $serial = $row['serial'];
        mysqli_query($con, "UPDATE ip SET available='0', device='$device', itemserial='$serial', type='IT' WHERE id='$ipid' ");
        mysqli_query($con, "UPDATE item SET ipassign='0' WHERE id='$itemid' ");
        echo "<script> alert('IP Address Assigend!'); window.location.href='ipaddress.php'; </script>";
    }
}

?>

<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">


                <div class="card-header">
                    <a href="ipaddress.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
                    <h3 class="text-center font-weight-light my-4">Assign IP</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <form method="POST" action="">

                                    <?php
                                    //ip db  
                                    $res = mysqli_query($con, "SELECT * FROM ip WHERE available='1' ");
                                    ?>

                                    <div class="form-floating mb-3">
                                        <select class="form-control" name="ip" id="ip" required>
                                            <option value=""> Not selected </option>
                                            <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                                <option value="<?php echo $row['id'] ?>"> <?php echo $row['ipaddress'] ?> </option> <?php } ?>
                                        </select>
                                        <label>IP</label>
                                    </div>

                                    <div class="form-group row">
                                        <div class="form-group row">

                                            <?php
                                            //user db  
                                            $res = mysqli_query($con, "SELECT * FROM `department`");
                                            ?>

                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                                <select class="form-control" name="dep" id="dep" onchange='checkother()'>
                                                    <option value="Not Selected"> Not selected </option>
                                                    <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                                        <option> <?php echo $row['name'] ?> </option> <?php } ?>
                                                    <option value="other"> Other Devices </option>
                                                </select>
                                                <label>Department</label>
                                            </div>

                                            <!-- employee box -->
                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="showemp">
                                                <select class="form-control" name="empno" id="empno">

                                                </select>
                                                <label for="empno">EMPNO - NAME</label>
                                            </div>

                                            <!-- other device box -->
                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="showdevice">
                                                <select class="form-control" name="otheritem" id="otheritem">

                                                </select>
                                                <label for="otheritem">Device</label>
                                            </div>
                                        </div>
                                        <br>

                                        <div class="form-group row">

                                            <div class="form-floating col-sm-6 mb-3 mb-sm-0" style="display: none" id="showdev">
                                                <select class="form-control" name="item" id="item">
                                                    <!-- serial -->
                                                </select>
                                                <label for="item">Select Product</label>
                                            </div>

                                        </div>
                                        <br>

                                    </div>

                                    <button class="btn btn-primary" type="submit" name="addip">Submit</button>
                                </form>



                                <script>
                                    $(document).ready(function() {

                                        //get employer details ajax
                                        $("#dep").on("change", function() {
                                            var dep = $("#dep").val();
                                            var getURL = "get-depuser_ip.php?dep=" + dep;
                                            if (dep == "other") {
                                                $.get(getURL, function(data, status) {
                                                    $("#otheritem").html(data);
                                                });
                                            } else {
                                                $.get(getURL, function(data, status) {
                                                    $("#empno").html(data);
                                                });
                                            }

                                        });

                                        $("#empno").on("change", function() {
                                            var empno = $("#empno").val();
                                            var getURL = "get-product_ip.php?&empno=" + empno;
                                            $.get(getURL, function(data, status) {
                                                $("#item").html(data);
                                            });
                                        });
                                    });

                                    //check and show input box empno ( This is for other device )
                                    function checkother() {
                                        if (document.getElementById('dep').value == 'other') {
                                            document.getElementById('showemp').style.display = 'none';
                                            document.getElementById('showdev').style.display = 'none';
                                            document.getElementById('showdevice').style.display = '';
                                        } else if (document.getElementById('dep').value == 'Not Selected') {
                                            document.getElementById('showemp').style.display = 'none';
                                            document.getElementById('showdevice').style.display = 'none';
                                            document.getElementById('showdev').style.display = 'none';
                                        } else {
                                            document.getElementById('showemp').style.display = '';
                                            document.getElementById('showdev').style.display = '';
                                            document.getElementById('showdevice').style.display = 'none';
                                        }
                                    }
                                </script>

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