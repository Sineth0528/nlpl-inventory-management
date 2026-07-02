<?php
require('header.php');

if (isset($_POST['adddep'])) {
    $name = strtoupper($_POST['soft']);

    $check = mysqli_query($con, "SELECT * FROM softwareproduct WHERE name = '$name' AND status IS NULL");

    $countrow = mysqli_num_rows($check);

    if ($countrow  == 0) {
        mysqli_query($con, "INSERT INTO `softwareproduct`(`name`) VALUES ('$name')");
        echo "<script> alert('Data Added! Thank You'); window.location.href='addsoftcat.php'; </script>";
    } else {
        echo "<script> alert('Data Already Added!!'); window.location.href='addsoftcat.php'; </script>";
    }
}

//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);

        mysqli_query($con, "UPDATE `softwareproduct` SET status = '0' WHERE id='$id' ");

        echo "<script> alert('Removed!'); window.location.href='addsparecat.php'; </script>";
    }
}
?>
<main>
    <a href="tabel_manage.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Software Cat</h1>
        <div class="card mb-4">
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <b>Add Software Category</b>
                <hr>
                <form method="POST" action="">

                    <div class="form-group row">
                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <input class="form-control form-control-sm" type="text" name="soft" required />
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit" name="adddep">Submit</button>
                </form>
            </div>

            <!-- tabel -->
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            $sql = "SELECT * FROM softwareproduct WHERE status IS NULL ORDER BY name ASC";
                            $res = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($res)) { ?>
                                <td><?php echo $row['name'] ?></td>
                                <td>
                                    <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();'  href='?type=delete&id=" . $row['id'] . "'> Delete</a>"; ?>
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