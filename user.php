<?php
require('header.php');

$sql = "SELECT * FROM user WHERE avilable = '1' order by `epfno` asc";
$res = mysqli_query($con, $sql);


//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);

        mysqli_query($con, "UPDATE `user` SET avilable = '0' WHERE epfno='$id' ");

        echo "<script> alert('User Removed!'); window.location.href='user.php'; </script>";
    }
}
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">User Table</h1>
        <div class="card mb-4">
            <div class="card-body border-top">
                <a style='text-decoration:none;' href="adduser.php">
                    <h5>Add Users</h5>
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Users
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="dataTable table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>EPFNO</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Password</th>
                            <th></th>
                            <th></th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                <td><b>
                                        <?php echo "<a style='text-decoration:none; color:Black;' href='userused.php?id=" . $row['epfno'] . "'>" . $row['epfno'] . "</a>"; ?>
                                    </b></td>
                                <td><?php echo $row['fname'] ?></td>
                                <td><?php echo $row['department'] ?></td>
                                <td><?php echo $row['designation'] ?></td>
                                <td><?php echo $row['password'] ?></td>
                                <td>
                                    <?php echo "<a class='btn btn-success btn-sm' href='adduser.php?id=" . $row['id'] . "'>Edit</a>"; ?> </td>
                                <td>
                                    <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();'  href='?type=delete&id=" . $row['epfno'] . "'> Delete</a>"; ?>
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