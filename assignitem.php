<?php
require('header.php');

if (isset($_POST['adduser'])) {

    $id = get_safe_value($con, $_GET['id']);
    $userempno = $_POST['empno'];
    $date = date("Y-m-d");
    $asset_name = $_POST['assetname'];
    $checkbox = isset($_POST['req_form']);


    mysqli_query($con, "INSERT INTO `assign_product`(`item_serial`, `empno`, `issuedate`, `status` , type , asset_name) VALUES ('$id','$userempno','$date' , '1' , 'item' , '$asset_name')");
    mysqli_query($con, "UPDATE `buffer_stock` SET proassign='0' WHERE item_serial='$id'");
    mysqli_query($con, "UPDATE `item` SET last_user='$userempno' WHERE serial='$id'");

    //for asset_name
    //mysqli_query($con, "UPDATE user SET asset_name= '$asset_name' WHERE epfno = '$userempno' ");

    //insert new asset name
    if ($asset_name <> null) {
        $asset_query = mysqli_query($con, "SELECT * FROM tbl_asset_name WHERE epfno = '$userempno' AND asset_name = '$asset_name'");
        $asset_count = mysqli_num_rows($asset_query);
        if ($asset_count == 0) {
            mysqli_query($con, "INSERT INTO `tbl_asset_name`(`epfno`, `asset_name`) VALUES ('$userempno','$asset_name')");
        }
    }

    if ($checkbox == 1) {
        echo "<script> 
         window.location.href='item_assign_pdf.php?id=" . $id . "'; 
      </script>";
    }

    echo "<script>alert('ITEM Assigned!');window.location.href='item_assign.php';</script>";
}

?>
<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">


                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Assign Item to User</h3>
                </div>


                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <?php
                                $id = get_safe_value($con, $_GET['id']);
                                $query = mysqli_query($con, "SELECT * FROM item where serial = '$id'");
                                $row = mysqli_fetch_assoc($query);
                                ?>

                                <h6><?php
                                    echo  "Device: " .  $row['model'] . " - " . $row['model_number'] . " - " . $row['serial'];
                                    ?></h6>

                                <br>
                                <form method="POST" action="">
                                    <div class="form-group row">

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
                                    <br>
                                    <div class="form-group row">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" id="assetname" type="text" name="assetname" />
                                            <label>Asset Name</label>
                                        </div>
                                    </div>
                                    <br>
                                    <button class="btn btn-primary" type="submit" name="adduser">Submit</button>

                                    <div class="form-check">
                                        <br>
                                        <input class="form-check-input" type="checkbox" value="1" name="req_form" id="flexCheckDefault">
                                        <label class="form-check-label" for="flexCheckDefault">
                                            Do you want Request Form?
                                        </label>
                                    </div>


                                </form>

                                <script>
                                    $(document).ready(function() {
                                        $("#dep").on("change", function() {
                                            var dep = $("#dep").val();
                                            var getURL = "get-depuser.php?dep=" + dep;
                                            $.get(getURL, function(data, status) {
                                                $("#empno").html(data);
                                            });
                                        });

                                        $(function() {
                                            $("#empno").on("change", function() {
                                                var empno = $('#empno').val();
                                                $('#assetname').autocomplete({
                                                    source: function(request, response) {
                                                        $.ajax({
                                                            url: 'get-assetname.php',
                                                            dataType: 'json',
                                                            data: {
                                                                term: request.term,
                                                                empno: empno
                                                            },
                                                            success: function(data) {
                                                                response(data);
                                                            }
                                                        });
                                                    }
                                                });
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