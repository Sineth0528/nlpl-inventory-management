<?php
require('header.php');

if (isset($_POST['adduser'])) {

    $id = get_safe_value($con, $_GET['id']);
    $date     = date("Y-m-d");
    $type     = $_POST['type'];
    $soft = mysqli_query($con, "SELECT * FROM softwear WHERE productkey='$id' ");
    $count = mysqli_num_rows($soft);

    //Soft Stock
    if ($count == 1) {

        $res = mysqli_fetch_assoc($soft);
        $qty = $res['remaningqty'];
        $softpack = $res['package'];

        $remaningqty = $qty - 1;

        if ($type == 'user') {
            $userempno = $_POST['empno'];
            mysqli_query($con, "UPDATE `softwear` SET `remaningqty`='$remaningqty' WHERE productkey='$id'");
            mysqli_query($con, "INSERT INTO `assign_software`( `empno`, `softpackage`, `productkey`, `issuedate` , `type` , `status`) VALUES ('$userempno', '$softpack', '$id', '$date', '$type' , '1')");
            echo "<script> alert('Software Assigend!'); window.location.href='bufferstock.php'; </script>";
        } else {

            $itemserial = $_POST['item'];

            mysqli_query($con, "UPDATE `softwear` SET `remaningqty`='$remaningqty' WHERE productkey='$id'");
            mysqli_query($con, "INSERT INTO `assign_software`( `item_serial`, `softpackage`, `productkey`, `issuedate` , `type` , `status`) VALUES ('$itemserial', '$softpack', '$id', '$date', '$type' , '1')");
            echo "<script> alert('Software Assigend!'); window.location.href='software_assign.php'; </script>";
        }
    }

    //software stock   
    else {
        $userempno = $_POST['empno'];
        mysqli_query($con, "INSERT INTO `assign_product`(`item_serial`, `empno`, `issuedate`, `status`) VALUES ('$id','$userempno','$date' , '1')");
        mysqli_query($con, "UPDATE `buffer_stock` SET proassign='0' WHERE item_serial='$id'");
        echo "<script> alert('ITEM Assigend!'); window.location.href='bufferstock.php'; </script>";
    }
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

                                <form method="POST" action="">

                                    <div class="form-group row">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">

                                            <select class="form-control" name="type" onchange='checkIfYes()' id="defect">
                                                <option value="Not Selected"> Not Selected </option>
                                                <option value="item"> Item </option>
                                                <option value="user"> User </option>
                                            </select>
                                            <label>Type</label>
                                        </div>
                                    </div>
                                    <br>

                                    <!-- user -->
                                    <div class="form-group row" style="display: none" id="userdiv">

                                        <?php
                                        //user db  
                                        $res = mysqli_query($con, "SELECT * FROM `department`");
                                        ?>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="dep" id="dep">
                                                <option value="Not Selected"> Not selected </option>
                                                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                                    <option> <?php echo $row['name'] ?> </option> <?php } ?>
                                            </select>
                                            <label>Department</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="empno" id="empno">

                                            </select>
                                            <label for="empno">EMPNO - NAME</label>
                                        </div>
                                    </div>

                                    <!-- item -->
                                    <div class="form-group row" style="display: none" id="itemdiv">

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" id="cat">
                                                <option value="Not Selected"> Not selected </option>
                                                <option value="Laptops"> Laptop </option>
                                                <option value="Desktops"> Desktop </option>
                                            </select>
                                            <label>Categorie</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" id="zipsearch" type="text" name="item" />
                                            <label>Enter Serial</label>
                                        </div>
                                    </div>

                                    <br>
                                    <button class="btn btn-primary" type="submit" name="adduser">Submit</button>

                                </form>

                                <script>
                                    function checkIfYes() {
                                        if (document.getElementById('defect').value == 'user') {
                                            document.getElementById('userdiv').style.display = '';
                                            document.getElementById('itemdiv').style.display = 'none';

                                        } else if (document.getElementById('defect').value == 'item') {
                                            document.getElementById('userdiv').style.display = 'none';
                                            document.getElementById('itemdiv').style.display = '';

                                        } else {
                                            document.getElementById('userdiv').style.display = 'none';
                                            document.getElementById('itemdiv').style.display = 'none';
                                        }
                                    }

                                    //user
                                    $(document).ready(function() {
                                        $("#dep").on("change", function() {
                                            var dep = $("#dep").val();
                                            var getURL = "get-depuser.php?dep=" + dep;
                                            $.get(getURL, function(data, status) {
                                                $("#empno").html(data);
                                            });
                                        });

                                        //item
                                        $("#cat").on("change", function() {
                                            var cat = $("#cat").val();
                                            var getURL = "get-depuser.php?cat=" + cat;
                                            $.get(getURL, function(data, status) {
                                                $("#item").html(data);
                                            });
                                        });
                                    });

                                    jQuery(document).ready(function() {
                                        $('#zipsearch').prop("disabled", true);
                                        $("#cat").on("change", function() {
                                            $('#zipsearch').prop("disabled", false);
                                            var cat = $("#cat").val();
                                            console.log(cat);
                                            $('#zipsearch').autocomplete({
                                                source: 'suggest_serial.php?cat=' + cat,
                                                minLength: 1
                                            });
                                        });
                                    });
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