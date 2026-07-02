<?php
require('header.php');

if (isset($_POST['adduser'])) {

    $id = get_safe_value($con, $_GET['id']);
    $userempno = $_POST['empno'];
    $date = date("Y-m-d");

    mysqli_query($con, "INSERT INTO `assign_product`(`item_serial`, `empno`, `issuedate`, `status` , type) VALUES ('$id','$userempno','$date' , '1' , 'spareparts')");
    mysqli_query($con, "UPDATE `spare_parts` SET status='0' WHERE serial='$id'");
    echo "<script> alert('ITEM Assigend!'); window.location.href='bufferstock.php'; </script>";
}

?>

<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">


                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Assign Spareparts to User</h3>
                </div>


                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <?php
                                $id = get_safe_value($con, $_GET['id']);
                                $query = mysqli_query($con, "SELECT * FROM spare_parts where serial = '$id'");
                                $row = mysqli_fetch_assoc($query);
                                ?>

                                <h6><?php
                                    echo  "Device: " .  $row['name'] . " - " . $row['serial'];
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
                                    <button class="btn btn-primary" type="submit" name="adduser">Submit</button>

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