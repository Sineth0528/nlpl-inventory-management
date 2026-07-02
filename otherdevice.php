<?php
require('header.php');

//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);

        mysqli_query($con, "UPDATE other_device SET `available`='0' WHERE id='$id'");
        mysqli_query($con, "UPDATE `ip` SET `available`='1',`itemserial`='' WHERE `device`='$id'");

        echo "<script> alert('Item Deleted!'); window.location.href='otherdevice.php'; </script>";
    }
}

?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Other Devices</h1>
        <div class="card mb-4">
        </div>
        <div class="card mb-4">
            <div class="card-header">
                <b>Add Other Devices</b>
                <hr>
                <form method="POST" action="formhandle.php">

                    <div class="form-group row">

                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <input class="form-control form-control-sm" type="text" name="name" required />
                            <label>Device Name</label>
                        </div>

                        <?php
                        //categorie db  
                        $sql = "SELECT * FROM itemcat";
                        $res = mysqli_query($con, $sql);
                        ?>

                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <select class="form-control" name="cat" id="exampleFormControlSelect1">
                                <option value="Not Selected" selected> Not selected </option>
                                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                    <option value="<?php echo $row['name'] ?>"> <?php echo $row['name'] ?> </option> <?php } ?>
                            </select>
                            <label>Categorie</label>
                        </div>
                    </div>
                    <br>
                    <div class="form-group row">
                        <?php
                        //department db  
                        $sql = "SELECT * FROM department";
                        $res = mysqli_query($con, $sql);
                        ?>

                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                            <select class="form-control" name="dep">
                                <option value="Not Selected"> Not selected </option>
                                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                                    <option value="<?php echo $row['name'] ?>"> <?php echo $row['name'] ?> </option> <?php } ?>
                                <option value="Rent"> Rent </option>
                            </select>
                            <label>Belong</label>
                        </div>
                    </div>
                    <br>
                    <button class="btn btn-primary" type="submit" name="addotherdevice">Submit</button>
                </form>
            </div>

            <!-- tabel -->
            <?php
            $sqlc = mysqli_query($con, "SELECT * FROM `other_device` WHERE available = '1'");
            $count = mysqli_num_rows($sqlc);
            if ($count) {
            ?>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Belong</th>
                                <th>Categorie</th>
                                <th>IP?</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>

                                <?php
                                $sql = "SELECT * FROM `other_device` WHERE available = '1'";
                                $res = mysqli_query($con, $sql);
                                while ($row = mysqli_fetch_assoc($res)) { ?>
                                    <td><?php echo $row['name'] ?></td>
                                    <td><?php echo $row['belong'] ?></td>
                                    <td><?php echo $row['categorie'] ?></td>
                                    <td><?php if ($row['ipassign'] == 1) {
                                            echo "Not Assigned";
                                        } else {
                                            echo "Assigned";
                                        } ?></td>
                                    <td align="center">
                                        <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();' href='?type=delete&id=" . $row['id'] . "'>Delete</a>"; ?>
                                    </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>

            <?php } ?>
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