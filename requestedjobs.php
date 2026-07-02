<?php
require('header.php');

//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);

        mysqli_query($con, "UPDATE `jobs` SET delete_status = '0' , `status`='0' WHERE id='$id' ");

        echo "<script> alert('Job Removed!'); window.location.href='requestedjobs.php'; </script>";
    }
}

?>
<main>
    <a href="index.php"><img style='float: left;' src=" assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h1 align="center">Jobs</h1>
        <div class="card mb-4">
        </div>
        <div class="card mb-4">

            <!-- tabel -->
            <div class="card-body">
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Job ID</th>
                            <th>EMP</th>
                            <th>Type</th>
                            <th>Job</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Assigned Person</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php
                            $sql   = "select a.*, b.model_number, b.categorie, c.package, d.fname, d.department, f.fname AS assuser, e.name from jobs a 
                                        left join item b on a.productid=b.serial 
                                        left join softwear C on a.productid=c.productkey 
                                        left join user d on a.empno=d.epfno
                                        left join user f on a.assigned_person = f.id
                                        left join job_status e on a.status = e.`id` 
										WHERE a.delete_status IS NULL ORDER BY CASE WHEN a.status = '6' then 1 
																					WHEN a.status = '7' then 2 
																					WHEN a.status = '1' then 3
																					WHEN a.status = '4' then 4
																					WHEN a.status = '3' then 5
																					WHEN a.status = '5' then 6
																					END ASC , a.id DESC";
                            $res   =  mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($res)) { ?>

                                <td><?php echo $row['id'] ?></td>
                                <td><?php echo $row['empno'] . " - " . $row['fname'] . " - " . $row['department'] ?></td>
                                <td><?php if ($row['type'] == "item") {
                                        echo $row['categorie'];
                                    } else {
                                        echo $row['type'];
                                    } ?></td>
                                <td><?php echo ucwords($row['details']) ?></td>
                                <td><?php echo $row['date'] ?></td>
                                <td><?php echo $row['name'] ?></td>
                                <td><?php echo $row['assuser'] ?></td>
                                <td><?php
                                    if (($row['status'] == '5')) {
                                        //done
                                        echo "<a class='btn btn-success btn-sm' href='jobassign.php?id=" . $row['id'] . "&productid=" . $row['productid'] . "'>Job Done</a>&nbsp; &nbsp; &nbsp;";
                                    } else if (($row['status'] == '3')) {
                                        //broken
                                        echo "<a class='btn btn-secondary btn-sm' href='jobassign.php?id=" . $row['id'] . "&productid=" . $row['productid'] . "'>View</a>&nbsp; &nbsp; &nbsp;";
                                    } else if (($row['status'] == '4')) {
                                        //out of repair
                                        echo "<a class='btn btn-info btn-sm' style='color: white;' href='jobassign.php?id=" . $row['id'] . "&productid=" . $row['productid'] . "'>Take Action</a>&nbsp; &nbsp; &nbsp;";
                                    } else if (($row['status'] == '6') && ($row['type'] == '0')) {
                                        //new and REPLACE CAT
                                        echo "<a class='btn btn-warning btn-sm' style='color: white;' href='jobrequest.php?id=" . $row['id'] . "'>Take Action</a>&nbsp; &nbsp; &nbsp;";
                                    } else if (($row['status'] == '6') || ($row['status'] == '7')) {
                                        //new and assigned
                                        echo "<a class='btn btn-warning btn-sm' style='color: white;' href='jobassign.php?id=" . $row['id'] . "&productid=" . $row['productid'] . "'>Take Action</a>&nbsp; &nbsp; &nbsp;";
                                    } else {
                                        echo "<a class='btn btn-primary btn-sm' href='jobassign.php?id=" . $row['id'] . "&productid=" . $row['productid'] . "'>Take Action</a>&nbsp; &nbsp; &nbsp;";
                                    } ?>
                                </td>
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