<?php
require('header.php');

$empno = "";
$fname = "";
$lname = "";
$categoie = "";
$department = "";
$desig = "";

$msg = "";

if (isset($_POST['adduser'])) {

    $empno = $_POST['empno'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $department = $_POST['dep'];


    //$categoie = $_POST['cat'];
    $categoie = NULL;

    //getting designation
    $desigId = $_POST['desig'];
    $userDesQuery = mysqli_query($con, "SELECT * FROM user_designation WHERE id = '$desigId'");
    $userDesRow = mysqli_fetch_assoc($userDesQuery);
    $desig = $userDesRow['designation'];




    $res = mysqli_query($con, "SELECT * FROM user WHERE epfno='$empno'");
    $check = mysqli_num_rows($res);

    if ($check > 0) {

        if (isset($_GET['id']) && $_GET['id'] != '') {
            $id = get_safe_value($con, $_GET['id']);
            $getData = mysqli_fetch_assoc($res);
            if ($id == $getData['id']) {
            } else {
                $msg = "User already exist!";
            }
        } else {
            $msg = "User already exist!";
        }
    }

    //user details add and update
    if ($msg == '') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            $id = get_safe_value($con, $_GET['id']);
            $tempemp = $_SESSION['tempemp'];

            mysqli_query($con, "UPDATE `user` SET `epfno`='$empno', `fname`='$fname', `lname`='$lname',`department`='$department',`category`='$categoie',`designation`='$desig' WHERE id = '$id' ");
            mysqli_query($con, "UPDATE assign_product SET empno = '$empno' WHERE empno = '$tempemp'");
            mysqli_query($con, "UPDATE assign_software SET empno = '$empno' WHERE empno = '$tempemp'");
        } else {

            mysqli_query($con, "INSERT INTO user(epfno,fname,lname,department,category,designation,password,avilable) VALUE('$empno','$fname','$lname','$department','$categoie','$desig','$empno','1') ");
        }
        echo "<script> alert('Data Added! Thank You'); window.location.href='user.php'; </script>";
        die();
    }
}
// show edit data
if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "select * from user where id='$id'");
    $row = mysqli_fetch_assoc($res);
    $empno = $row['epfno'];
    $_SESSION['tempemp'] = $empno;
    $fname = $row['fname'];
    $lname = $row['lname'];
    //$categoie = $row['category'];
    $department = $row['department'];
    $desig = $row['designation'];
}

?>

<div class="card-body">

    <main>

        <div class="container">
            <div class="row justify-content-left">


                <div class="card-header">
                    <a href="user.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
                    <h3 class="text-center font-weight-light my-4">Add User</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <div style="color: red;"><?php echo $msg ?></div>

                                <form method="POST" action="">

                                    <div class="form-group row">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="empno" placeholder="EMP NO" value="<?php echo $empno ?>" required />
                                            <label>EMP NO</label>
                                        </div>
                                    </div>
                                    <br>

                                    <div class="form-group row">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control form-control-sm" type="text" name="fname" placeholder="First Name" value="<?php echo $fname ?>" required />
                                            <label>First Name</label>
                                        </div>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <input class="form-control" type="text" name="lname" placeholder="Last Name" value="<?php echo $lname ?>" />
                                            <label>Last Name</label>
                                        </div>
                                    </div>
                                    <br>


                                    <div class="form-group row">
                                        <?php
                                        //department db  
                                        $sql = "SELECT * FROM department WHERE status IS NULL";
                                        $res = mysqli_query($con, $sql);
                                        ?>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="dep" id="exampleFormControlSelect1">
                                                <option value="Not Selected"> Not selected </option>
                                                <?php while ($row = mysqli_fetch_assoc($res)) {
                                                    if ($row['name'] == $department) {
                                                        echo '<option selected value="' . htmlspecialchars($row['name']) . '">' . htmlspecialchars($row['name']) . '</option>';
                                                    } else {
                                                        echo '<option value="' . htmlspecialchars($row['name']) . '">' . htmlspecialchars($row['name']) . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <label>Department</label>
                                        </div>

                                        <?php
                                        //designation tabel
                                        $sql = "SELECT * FROM user_designation";
                                        $res = mysqli_query($con, $sql);
                                        ?>

                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="desig" id="exampleFormControlSelect1">
                                                <option value="Not Selected"> Not selected </option>
                                                <?php while ($row = mysqli_fetch_assoc($res)) {
                                                    if ($row['designation'] == $desig) {
                                                        echo "<option selected value=" . $row['id'] . ">" . $row['designation'] . "</option>";
                                                    } else {
                                                        echo "<option value=" . $row['id'] . ">" . $row['designation'] . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <label>Designation</label>
                                        </div>


                                    </div>
                                    <br>

                                    <button class="btn btn-primary" type="submit" name="adduser">Submit</button>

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