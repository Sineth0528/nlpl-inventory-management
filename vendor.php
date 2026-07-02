<?php
require('header.php');

//fetch data to show
$sql = "SELECT * FROM vendor WHERE status='1' ";
$res = mysqli_query($con, $sql);


//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);
        $delete_sql = "update vendor set status='0' where id='$id'";
        mysqli_query($con, $delete_sql);
        echo "<script> alert('Vendor Deleted!'); window.location.href='vendor.php'; </script>";
    }
}

?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Vendor Details Table</h1>
        <div class="card mb-4">
            <div class="card-body border-top">

                <form method="POST" action="formhandle.php">
                    <div>
                        <button style='float: right;' class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getvendorexel"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Vendor details</button>
                    </div>
                </form>

                <a style='text-decoration:none;' href="addvendor.php">
                    <h5>Add Vendor</h5>
                </a>

            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Vendors
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>MobilePhone</th>
                            <th>Lan Phone</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['tp'] ?></td>
                                <td><?php echo $row['lantp'] ?></td>
                                <td align="center">
                                    <?php echo "<a class='btn btn-success btn-sm' href='addvendor.php?id=" . $row['id'] . "'>Edit</a> &nbsp; &nbsp; &nbsp;";  ?>
                                    <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();' href='?type=delete&id=" . $row['id'] . "'>Delete</a>"; ?>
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