<?php
require('header.php');
if (isset($_GET['id']) && $_GET['id'] != '') {

    $job_id = get_safe_value($con, $_GET['id']); //job_id
    $serial = get_safe_value($con, $_GET['item_serial']); //item_serial
}

//send to vendor
if (isset($_POST['assignto'])) {
    $get_vendor_query = mysqli_query($con, "SELECT vendor FROM item WHERE serial = '$serial'");
    $get_vendor_row   = mysqli_fetch_assoc($get_vendor_query);

    $spare_part_id    = $_POST['spareto'];
    $vendor           = $get_vendor_row['vendor'];
    $date             = date('Y-m-d');
    $status           = 1;

    $check_spare_part = mysqli_query($con, "SELECT * FROM to_vendor_include_s_part WHERE spare_part_id = '$spare_part_id'");

    if (mysqli_num_rows($check_spare_part) == 0) {
        $to_vendor_stmt = $con->prepare("INSERT INTO to_vendor_include_s_part(job_id, main_serial, spare_part_id, vendor, status, repair_outdate) VALUES (?, ?, ?, ?, ?, ?)");
        $to_vendor_stmt->bind_param("isisis", $job_id, $serial, $spare_part_id, $vendor, $status, $date);
        $to_vendor_stmt->execute();
        $to_vendor_stmt->close();

        echo "<script>alert('Sended to Vendor!!')</script>";
    }
}

//delete data
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);
    $date = date('Y-m-d');

    if ($type == 'ewaste') {
        $id = get_safe_value($con, $_GET['intabelid']); //to_vendor_include_s_part tabel id

        //get spare part id from to_vendor_include_s_part tabel
        $spare_p_id_query = mysqli_query($con, "SELECT * FROM to_vendor_include_s_part WHERE id = '$id'");
        $spare_p_id_row   = mysqli_fetch_assoc($spare_p_id_query);
        $spare_id         = $spare_p_id_row['spare_part_id'];

        //get spare part part details from item_specification tabel
        $spare_part_query = mysqli_query($con, "SELECT * FROM item_specifiaction WHERE id = '$spare_id'");
        $spare_part_row   = mysqli_fetch_assoc($spare_part_query);
        $item_part        = $spare_part_row['item_part'];
        $description      = $spare_part_row['description'];
        $status           = "1";
        $reason           = "Broken";

        //to_vendor_include_s_part tabel update
        $update_ewaste = $con->prepare("UPDATE to_vendor_include_s_part SET status = '3' WHERE id = ? ");
        $update_ewaste->bind_param("i", $id);
        $update_ewaste->execute();
        $update_ewaste->close();

        //remove item_spec tabel
        $remove_item_spec = $con->prepare("UPDATE item_specifiaction SET status = '0', remove_date = '$date' WHERE id = ?");
        $remove_item_spec->bind_param("i", $spare_id);
        $remove_item_spec->execute();
        $remove_item_spec->close();

        //insert into ewaste tabel
        $insert_ewaste = $con->prepare("INSERT INTO ewaste(category, name, date, status, reason) VALUES (?, ?, ?, ?, ?)");
        $insert_ewaste->bind_param("sssss", $item_part, $description, $date, $status, $reason);
        $insert_ewaste->execute();
        $insert_ewaste->close();

        echo "<script>alert('Ewasted!'); window.close();</script>";
    }

    if ($type == 'Done') {
        $id = get_safe_value($con, $_GET['intabelid']); //to_vendor_include_s_part tabel id

        //update to_vendor_include_s_part tabel
        $update_to_vendor_include_s_part = $con->prepare("UPDATE to_vendor_include_s_part SET status = '2', repaired_date = ? WHERE id = ? ");
        $update_to_vendor_include_s_part->bind_param("si", $date, $id);
        $update_to_vendor_include_s_part->execute();
        $update_to_vendor_include_s_part->close();

        echo "<script>alert('Repaired!'); window.close();</script>";
    }
}



/*
-status-
1 >> Sended
2 >> Repaired
3 >> Ewaste
*/
?>
<div class="card-body">

    <main>
        <div class="container">
            <div class="row justify-content-left">
                <div class="row justify-content-center">
                    <div class="col-lg-11">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <div class="card-body">
                                <div class="form-group row">
                                    <form action="" method="post">
                                        <div class="form-floating col-sm-6 mb-3 mb-sm-0">
                                            <select class="form-control" name="spareto" required>
                                                <option value="">Not Selected</option>
                                                <?php
                                                $spare_query = mysqli_query($con, "SELECT a.* FROM item_specifiaction a 
                                                                        LEFT JOIN to_vendor_include_s_part b ON a.id = b.spare_part_id
                                                                        WHERE a.item_serial= '$serial' AND a.status = '1' AND a.itempart_id IS NULL AND b.status IS NULL OR b.status = '2'");
                                                while ($spare_row = mysqli_fetch_assoc($spare_query)) {
                                                ?>
                                                    <option value="<?php echo $spare_row['id'] ?>"> <?php echo $spare_row['item_part'] . " - " . $spare_row['description'] ?> </option> <?php } ?>
                                            </select>
                                            <label>Item Part</label>
                                        </div>
                                        <br> &nbsp; &nbsp;
                                        <button class="btn btn-primary" type="submit" name="assignto">Send to Vendor</button>
                                    </form>
                                </div>

                                <br>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Item Part</th>
                                            <th>Vendor</th>
                                            <th>Repaire out Date</th>
                                            <th>Repaired Date</th>
                                            <th>Status</th>
                                            <th colspan="2"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <?php
                                            $tabel_query = mysqli_query($con, "SELECT a.item_part, a.description, b.* FROM item_specifiaction a 
                                                                                INNER JOIN to_vendor_include_s_part b ON a.id = b.spare_part_id
                                                                                WHERE a.item_serial= '$serial' AND a.itempart_id IS NULL ORDER BY b.status ASC");
                                            while ($tabel_row = mysqli_fetch_assoc($tabel_query)) {
                                            ?>
                                                <td><?php echo $tabel_row['item_part'] . " - " . $tabel_row['description'] ?></td>
                                                <td><?php echo $tabel_row['vendor'] ?></td>
                                                <td><?php echo $tabel_row['repair_outdate'] ?></td>
                                                <td><?php echo $tabel_row['repaired_date'] ?></td>
                                                <td><?php
                                                    if ($tabel_row['status'] == 1) {
                                                        echo "<span style='color:blue; font-weight:bold;'>Sended"; ?>
                                                <td>
                                                    <?php echo "<a class='btn btn-success btn-sm' href='?type=Done&intabelid=" . $tabel_row['id'] . "'>Done</a>"; ?>
                                                </td>
                                                <td>
                                                    <?php echo "<a class='btn btn-danger btn-sm' onclick='return myConfirm();' href='?type=ewaste&intabelid=" . $tabel_row['id'] . "'>Ewaste</a>"; ?>
                                                </td>
                                            <?php
                                                    } else if ($tabel_row['status'] == 2) {
                                                        echo "<span style='color:green; font-weight:bold;'>Repaired</span>";
                                                    } else {
                                                        echo "<span style='color:red; font-weight:bold;'>Broken</span>";
                                                    }
                                            ?>
                                            </td>

                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    function myConfirm() {
        var result = confirm("Want to ewaste?");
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