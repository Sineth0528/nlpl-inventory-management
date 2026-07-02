<?php
require('header.php');

//fetch data to show
$sql = "SELECT * FROM `spare_parts` WHERE `available` IS NULL ORDER BY categorie";
$res = mysqli_query($con, $sql);

//delete data
if (isset($_POST['delete'])) {

    $id = $_POST['id'];
    $res = mysqli_query($con, "select * from spare_parts where id='$id'");
    $rowwaste = mysqli_fetch_assoc($res);

    $cat = $rowwaste["categorie"];
    $name = "Spare Part";
    $serialkey = $rowwaste["serial"];
    $productkey = $rowwaste["mainserial"];
    $date = date("Y-m-d");
    $reason = $_POST['reason'];

    mysqli_query($con, "INSERT INTO `ewaste` (`id`, `category`, `name`, `serialkey`, `productkey`, `lastuser`, `date`, `status`, `reason` , transfer_date) 
    VALUES (NULL, '$cat', '$name', '$serialkey', '$productkey', NULL, '$date', '1', '$reason' , NULL)");

    mysqli_query($con, "UPDATE spare_parts set available = '0'  WHERE id='$id' ");

    echo "<script> alert('Spare Part Deleted!'); window.location.href='Spareparts.php'; </script>";
}
?>
<main>
    <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Spare Parts Details Table</h1>
        <div class="card mb-4">
            <div class="card-body border-top">
                <form method="POST" action="formhandle.php">
                    <div>
                        <button style='float: right;' class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getsparepartsexel"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Spare Parts details</button>
                    </div>
                </form>
                <a style='text-decoration:none;' href="addspareparts.php">
                    <h5>Add Spare Parts</h5>
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Spare Parts
            </div>
            <div class="card-body">
                <table id="sparepartstabel" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Inventory ID</th>
                            <th>Categorie</th>
                            <th>Specification</th>
                            <th>Model_Number</th>
                            <th>Serial Key</th>
                            <th>End Warrenty</th>
                            <th>Remaning Days for Warrenty</th>
                            <th>Item Status</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <?php
                            while ($row = mysqli_fetch_assoc($res)) {

                                $date1 = date_create(date("Y-m-d"));
                                $date2 = date_create($row['endlicene']);
                                $diff = date_diff($date1, $date2);
                                $wardate = $diff->format("%R%a");

                            ?>
                                <td><?php echo "<a style='text-decoration:none; color: #000000; font-weight:bold;' href='sparepartsspec.php?id=" . $row['id'] . "'>" . $row['inventoryId'] . "</a>"; ?></td>
                                <td><?php echo $row['categorie'] ?></td>
                                <td><?php echo $row['specifiaction'] ?></td>
                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['serial'] ?></td>
                                <td><?php echo $row['endlicene'] ?></td>
                                <td><?php if ($wardate >= 0) {
                                        echo $wardate . " Days";
                                    } else {
                                        echo "<small style='color:red'><B> Expired </B> </small>";
                                    } ?></td>
                                <td><?php if ($row['status'] == 1) {
                                        echo "Not Assign";
                                    } else {
                                        echo "Assigned";
                                    } ?></td>

                                <?php
                                if ($row['status'] == 1) {
                                ?>
                                    <td align="center">
                                        <?php echo "<a class='btn btn-success btn-sm' href='addspareparts.php?id=" . $row['id'] . "'>Edit</a> &nbsp; &nbsp; &nbsp;"; ?>
                                    </td>
                                    <td>
                                        <button id="<?php echo $row['id']; ?>" type="button" class="btn btn-danger btn-sm push" data-toggle="modal" data-target="#exampleModalCenter" onclick="passid(this.id , 'ewaste')">
                                            Ewaste
                                        </button>
                                    </td>
                                <?php } else { ?>
                                    <td>
                                        <button id="<?php echo $row['id']; ?>" type="button" class="btn btn-primary btn-sm push" data-toggle="modal" data-target=".bd-example-modal-sm" onclick="passid(this.id , 'view')">
                                            View
                                        </button>
                                    </td>
                                    <td></td>
                                <?php
                                }
                                ?>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Modal for ewaste -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Enter Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="" method="POST">
                <div class="modal-body">
                    <div class="form-floating mb-3">
                        <input class="form-control form-control-sm border border-primary" type="text" name="reason" />
                    </div>
                    <div class="fetched-data"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="delete" class="btn btn-danger">Ewaste</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Modal for view -->

<div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body">
                <div class="view-data"></div>
            </div>
        </div>
    </div>
</div>

<script>
    function myConfirm() {
        var result = confirm("Want to delete?");
        if (result) {
            return true;
        } else {
            return false;
        }
    }

    function passid(id, type) {
        var id = id;
        var type = type;
        if (type == 'ewaste') {
            $.ajax({
                type: 'post',
                url: 'ewasteidfetch.php', //Here you will fetch records 
                data: 'rowid=' + id, //Pass $id
                success: function(data) {
                    $('.fetched-data').html(data); //Show fetched data from database
                }
            });
        } else {
            $.ajax({
                type: 'post',
                url: 'viewspareidfetch.php', //Here you will fetch records 
                data: 'rowid=' + id, //Pass $id
                success: function(data) {
                    $('.view-data').html(data); //Show fetched data from database
                }
            });
        }
    }
</script>

<?php
require('footer.php');
?>