<?php
require('header.php');

$sql = "SELECT * FROM user WHERE avilable = '1' order by `epfno` asc";
$res = mysqli_query($con, $sql);
?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Seletct User for get Pdf Table</h1>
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
                                <td>
                                    <?php echo "<a class='btn btn-success btn-sm' href='selectItemUser.php?id=" . $row['epfno'] . "'>View</a>"; ?>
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