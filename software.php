<?php
require('header.php');

//assign null value to same package variable
$same_package = null;

//fetch data to show
$sql = "SELECT * FROM softwear WHERE status ='1' ORDER BY package DESC";
$res = mysqli_query($con, $sql);


//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);

        mysqli_query($con, "UPDATE `softwear` SET `status`=0 WHERE productkey='$id'");

        echo "<script> alert('Item Deleted!'); window.location.href='software.php'; </script>";
    }
}

?>
<main>
    <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Software Details Table</h1>
        <div class="card mb-4">
            <div class="card-body border-top">

                <form method="POST" action="formhandle.php">
                    <div>
                        <button style='float: right;' class="btn btn-primary btn-icon-split btn-sm" type="submit" name="getsoftexel"> <i class="fa fa-arrow-down" aria-hidden="true"></i> Save Software details</button>
                    </div>
                </form>

                <a style='text-decoration:none;' href="addsoftware.php">
                    <h5>Add software</h5>
                </a>

            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Item
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Product Key</th>
                            <th>Type</th>
                            <th>Start Licence</th>
                            <th>End Licence</th>
                            <th>Qty</th>
                            <th>Remaning Qty</th>
                            <th>Remaning Days</th>
                            <th></th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                            <tr <?php echo $row['remaningqty'] == '0' ? "style='background-color:#FCCFCF;'" : "style = 'background-color:#CFFCD3;'"  ?>>
                                <?php
                                $end    = $row['endlicene'];
                                if ($end <> 0) {
                                    $date1 = date_create(date("Y-m-d"));
                                    $date2 = date_create($end);
                                    $diff = date_diff($date1, $date2);
                                    $rem = $diff->format("%R%a days");
                                    $showend = $end;
                                } else {
                                    $rem     = '&#8734';
                                    $showend = '&#8734';
                                }
                                ?>
                                <td><?php echo $row['package'] ?></td>
                                <td><?php echo $row['productkey'] ?></td>
                                <td><?php echo $row['type'] ?></td>
                                <td><?php echo $row['startlicence'] ?></td>
                                <td><?php echo $showend  ?></td>
                                <td><?php echo $row['qty'] ?></td>
                                <td><?php echo $row['remaningqty'] ?></td>
                                <td><?php echo $rem  ?></td>
                                <td>
                                    <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();' href='?type=delete&id=" . $row['productkey'] . "'>Delete</a>"; ?>
                                </td>
                            </tr>
                        <?php
                        } ?>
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