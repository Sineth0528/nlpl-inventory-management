<?php
require('header.php');

if (isset($_POST['addip'])) {

    $lastpart = $_POST['4part'];
    $end = 256;

    if ($lastpart < 256) {
        while ($end > $lastpart) {
            $firstpart = $_POST['1part'];
            $secondpart = $_POST['2part'];
            $thiredpart = $_POST['3part'];

            //combime all part
            $ipaddress = $firstpart . "." . $secondpart . "." . $thiredpart . "." . $lastpart;

            //check ip address
            $check = mysqli_query($con, "SELECT * FROM ip where ipaddress = '$ipaddress'");
            $count = mysqli_num_rows($check);

            if ($count == 0) {
                mysqli_query($con, "INSERT INTO `ip`(`ipaddress`, `available`) VALUES ('$ipaddress','1')");
            }

            $lastpart = $lastpart + 1;
        }
        echo "<script> alert('Data Added! Thank You'); window.location.href='addipaddress.php'; </script>";
    } else {
        echo "<script> alert('Cant add ip range'); window.location.href='addipaddress.php'; </script>";
    }
}

//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id         = get_safe_value($con, $_GET['id']); //ip tabel ipadress

        $sql        = mysqli_query($con, "SELECT * FROM `ip` where id='$id' ");
        $row        = mysqli_fetch_assoc($sql);

        $available     = $row['available']; //to get avalible

        if ($available == "1") {
            mysqli_query($con, "DELETE FROM `ip` WHERE id = '$id'");
            echo "<script> alert('Deleted! Thank You'); window.location.href='addipaddress.php'; </script>";
        } else {
            echo "<script> alert('Cant Delete! Its Assigned Ip'); window.location.href='addipaddress.php'; </script>";
        }
    }
}
?>
<main>
    <a href="tabel_manage.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">IP address</h1>
        <div class="card mb-4">
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <b>Add IP</b>
                <hr>
                <form method="POST" action="">

                    <div class="form-row align-items-center">
                        <div class="col-auto">
                            <input type="text" class="form-control mb-2 border border-primary" name="1part" required>
                        </div>
                        <div class="col-auto">
                            .
                        </div>
                        <div class="col-auto">
                            <input type="text" class="form-control mb-2 border border-primary" name="2part" required>
                        </div>
                        <div class="col-auto">
                            .
                        </div>
                        <div class="col-auto">
                            <input type="text" class="form-control mb-2 border border-primary" name="3part" required>
                        </div>
                        <div class="col-auto">
                            .
                        </div>
                        <div class="col-auto">
                            <input type="text" class="form-control mb-2 border border-primary" name="4part" required>
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit" name="addip">Submit</button>
                </form>
                <br>
            </div>

            <!-- tabel -->
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>IP address</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            $sql = "SELECT * FROM ip";
                            $res = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($res)) { ?>
                                <td><?php echo $row['ipaddress'] ?></td>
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