<?php
require('header.php');


if (isset($_GET['id']) && $_GET['id'] != '') {

    $id = get_safe_value($con, $_GET['id']); // job id
    $_SESSION['jobid'] = $id;

    $res = mysqli_query($con, "SELECT productid, type  FROM `jobs` WHERE `id`='$id'");
    $row = mysqli_fetch_assoc($res);
    $productid = $row['productid'];
    $type = $row['type'];

    $job_newsparequery = mysqli_query($con, "SELECT * FROM `job_newsparepart` where job_id = '$id'");
    $jobrow = mysqli_fetch_assoc($job_newsparequery);
}

if (isset($_POST['submit'])) {

    $check = mysqli_num_rows($job_newsparequery);

    if ($check == 0) {
        mysqli_query($con, "INSERT INTO `job_newsparepart`(`job_id`, `order_status`) VALUES ('$id','1')");
        echo "<script> alert('Done'); window.location.href='partpending.php?id=" . $id .  "';</script>";
    } else {
        $brands = $_POST['chkl'];

        foreach ($brands as $item) {
            $query = "UPDATE `job_newsparepart` SET `order_status`= '$item' WHERE job_id='$id'";
            $query_run = mysqli_query($con, $query);
            echo "<script> alert('Done'); window.location.href='partpending.php?id=" . $id .  "';</script>";
        }
    }
}

?>

<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">


                <div class="card-header">
                    <h3 class="text-center font-weight-light my-4">Order New Spare Part</h3>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-11">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">

                                <div class="card-body">
                                    <form method="post">
                                        <div class="form-check">
                                            <?php if ($jobrow['order_status'] >= 1) { ?>
                                                <input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">Quotation Call</label>
                                            <?php
                                            } else { ?>
                                                <input class="form-check-input" type="checkbox" name="chkl[ ]" value="1" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">Quotation Call</label>
                                            <?php  } ?>
                                        </div>

                                        <div class="form-check">
                                            <?php if ($jobrow['order_status'] >= 2) { ?>
                                                <input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">Approve</label>
                                            <?php
                                            } else { ?>
                                                <input class="form-check-input" type="checkbox" name="chkl[ ]" value="2" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">Approve</label>
                                            <?php  } ?>
                                        </div>

                                        <div class="form-check">
                                            <?php if ($jobrow['order_status'] >= 3) { ?>
                                                <input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">PO</label>
                                            <?php
                                            } else { ?>
                                                <input class="form-check-input" type="checkbox" name="chkl[ ]" value="3" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">PO</label>
                                            <?php  } ?>
                                        </div>

                                        <div class="form-check">
                                            <?php if ($jobrow['order_status'] >= 4) { ?>
                                                <input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">System Approve</label>
                                            <?php
                                            } else { ?>
                                                <input class="form-check-input" type="checkbox" name="chkl[ ]" value="4" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">System Approve</label>
                                            <?php  } ?>
                                        </div>

                                        <div class="form-check">
                                            <?php if ($jobrow['order_status'] >= 5) { ?>
                                                <input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">PO Supplier</label>
                                            <?php
                                            } else { ?>
                                                <input class="form-check-input" type="checkbox" name="chkl[ ]" value="5" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">PO Supplier</label>
                                            <?php  } ?>
                                        </div>

                                        <div class="form-check">
                                            <?php if ($jobrow['order_status'] >= 6) { ?>
                                                <input class="form-check-input" disabled="disabled" checked="checked" type="checkbox" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">Apply</label>
                                            <?php
                                            } else { ?>
                                                <input class="form-check-input" type="checkbox" name="chkl[ ]" value="6" id="flexCheckDefault" />
                                                <label class="form-check-label" for="flexCheckDefault">Apply</label>
                                            <?php  } ?>
                                        </div>
                                        <br>

                                        <?php if (($jobrow['order_status'] >= 6) && ($type == 'item')) { ?>
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Item Part</th>
                                                        <th scope="col">Estimated Cost</th>
                                                        <th scope="col">Real Cost</th>
                                                        <th scope="col"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <?php
                                                        $req_part_query = mysqli_query($con, "SELECT * FROM spare_parts_cost WHERE job_id = '$id'");
                                                        $req_part_count = mysqli_num_rows($req_part_query);
                                                        if ($req_part_count != 0) {
                                                            while ($req_part_row = mysqli_fetch_assoc($req_part_query)) {
                                                                $reqpartid =  $req_part_row['id'];
                                                        ?>
                                                                <td><?php echo $req_part_row['req_part'] ?></td>
                                                                <td><?php echo $req_part_row['estimate_cost'] ?></td>
                                                                <td><?php echo $req_part_row['real_cost'] ?></td>
                                                                <?php if ($req_part_row['real_cost'] == NULL) { ?>
                                                                    <td>
                                                                        <a href="addspareparts.php?jobid=<?php echo $id; ?>&reqpartid=<?php echo $reqpartid;  ?>" target="__blank" class="btn btn-success btn-sm"> Go to Add Spare Part </a>
                                                                    </td>
                                                                <?php } ?>
                                                    </tr>
                                            <?php }
                                                        } ?>
                                                </tbody>
                                            </table>
                                        <?php
                                            // require("order_spare_part_edit.html");
                                        } else if (($jobrow['order_status'] >= 6) && ($type == 'software')) { ?>
                                            <a href="addsoftware.php" class="btn btn-success"> Go to Add Software </a>
                                        <?php
                                        } else { ?> <div>
                                                <button type="submit" name="submit" class="btn btn-success">Apply</button>
                                            </div>
                                        <?php } ?>

                                    </form>
                                </div>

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