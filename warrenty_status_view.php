<?php
require('header.php');
/*Note: 
1 >> Vendor
2 >> Qutation call
3 >> Approve
4 >> Not Approve
*/


?>
<main>
    <a href="index.php"><img style='float: left;' src="assets/img/backbtn.png" alt=""></a>
    <div class="container-fluid px-4">
        <h3 align="center">Warranty Send Status</h3>
        <div class="card mb-4">
        </div>

        <div class="card mb-4">
            <div class="card-body">

                <ul class="nav nav-tabs">
                    <li><a data-toggle="tab" href="#menu1" class="btn btn-primary" style="color: white;text-decoration:none;">Item Status</a></li>
                    <li>&nbsp;</li>
                    <li><a data-toggle="tab" href="#menu2" class="btn btn-primary" style="color: white;text-decoration:none;">Spare Part Status</a></li>
                </ul>

                <div class="tab-content">
                    <div id="menu1" class="tab-pane fade">
                        <br>
                        <table id="datatablesSimple" class="dataTable table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Job ID</th>
                                    <th>Item name - Serial</th>
                                    <th>Emp - Name</th>
                                    <th>Vendor</th>
                                    <th>Status</th>
                                    <th>Repair out date</th>
                                    <th>Repaired date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    $item_status_query = mysqli_query($con, "SELECT a.id, a.empno, a.productid, a.order_status, a.repair_vendor, a.repair_outdate, a.repaired_date, b.fname, c.model, c.categorie FROM jobs a 
                                                                                INNER JOIN user b ON a.empno = b.epfno
                                                                                INNER JOIN item c ON a.productid = c.serial
                                                                                WHERE a.order_status IS NOT NULL ORDER BY a.order_status ASC, 
																				a.repair_outdate DESC");

                                    while ($item_status_row = mysqli_fetch_assoc($item_status_query)) {
                                    ?>
                                        <td><?php echo $item_status_row['id']  ?></td>
                                        <td><?php echo $item_status_row['model'] . " - " . $item_status_row['productid'] . " (" . $item_status_row['categorie'] . ")" ?> </td>
                                        <td><?php echo $item_status_row['empno'] . " - " . $item_status_row['fname'] ?> </td>
                                        <td><?php echo $item_status_row['repair_vendor'] ?> </td>
                                        <td><?php
                                            $status = $item_status_row['order_status'];

                                            if ($status == 1) {
                                                echo "<span style='color: blue; font-weight: bold;'> Sended to Vendor </span>";
                                            } else if ($status == 2) {
                                                echo "<span style='color: #4FC0D0; font-weight: bold;'> Qutation called </span>";
                                            } else if ($status == 5) {
                                                echo "<span style='color: green; font-weight: bold;'> Completed </span>";
                                            } else if ($status == 3) {
                                                echo "<span style='color: #E7B10A; font-weight: bold;'> Approved </span>";
                                            } else {
                                                echo "<span style='color: red; font-weight: bold;'> Not Approved </span>";
                                            }

                                            ?> </td>
                                        <td><?php echo $item_status_row['repair_outdate'] ?> </td>
                                        <td><?php echo $item_status_row['repaired_date'] ?> </td>

                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <div id="menu2" class="tab-pane fade">
                        <table id="datatablesSimple" class="dataTable table table-striped table-bordered">
                            <caption style="text-align: center;">External Spare Parts</caption>
                            <thead>
                                <tr>
                                    <th>Job ID</th>
                                    <th>Spare Part name - Serial</th>
                                    <th>Emp - Name</th>
                                    <th>Vendor</th>
                                    <th>Status</th>
                                    <th>Include Part?</th>
                                    <th>Repair out date</th>
                                    <th>Repaired date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    $sparepart_query = mysqli_query($con, "SELECT a.*, b.empno, c.fname, d.serial, d.name, d.categorie, d.specifiaction FROM job_spareparts a 
                                                                            INNER JOIN jobs b ON a.job_id = b.id
                                                                            INNER JOIN user c ON b.empno = c.epfno
                                                                            INNER JOIN spare_parts d ON a.sparepart_id = d.id ORDER BY a.send_date DESC");

                                    while ($spare_row = mysqli_fetch_assoc($sparepart_query)) {
                                    ?>
                                        <td><?php echo $spare_row['job_id'] ?></td>
                                        <td><?php echo $spare_row['name'] . " - " . $spare_row['serial'] . " (" . $spare_row['categorie']  . ")"  ?></td>
                                        <td><?php echo $spare_row['empno'] . " - " . $spare_row['fname']  ?></td>
                                        <td><?php echo $spare_row['vendor'] ?></td>
                                        <td><?php
                                            if ($spare_row['add_date'] == null) {
                                                echo "Pending";
                                            } else {
                                                echo "Done";
                                            }
                                            ?>
                                        </td>
                                        <td><?php
                                            if (($spare_row['new_status'] == 0) && ($spare_row['add_date'] != null)) {
                                                echo "Same S. Item Replaced";
                                            } else if (($spare_row['new_status'] == 1) && ($spare_row['add_date'] != null)) {
                                                echo "New Item";
                                            } else {
                                                echo "Not Yet";
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo $spare_row['send_date'] ?></td>
                                        <td><?php echo $spare_row['add_date'] ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>

                        <hr>

                        <table id="datatablesSimple" class="dataTable table table-striped table-bordered">
                            <caption style="text-align: center;">Included Spare Parts</caption>
                            <thead>
                                <tr>
                                    <th>Job ID</th>
                                    <th>Spare Part</th>
                                    <th>Emp - Name</th>
                                    <th>Vendor</th>
                                    <th>Status</th>
                                    <th>Repair out date</th>
                                    <th>Repaired date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                    $include_sparepart_query = mysqli_query($con, "SELECT a.job_id, a.main_serial, a.vendor,
                                                                                    IF(a.status = 1, 'Sended',
                                                                                        IF(a.status = 2, 'Repaired',
                                                                                            IF(a.status = 3, 'Broken', NULL)
                                                                                        )
                                                                                    ) AS status,
                                                                                    a.repair_outdate, a.repaired_date, c.fname, c.epfno, d.item_part, d.description
                                                                                FROM to_vendor_include_s_part a
                                                                                INNER JOIN assign_product b ON a.main_serial = b.item_serial
                                                                                INNER JOIN user c ON b.empno = c.epfno
                                                                                INNER JOIN item_specifiaction d ON a.spare_part_id = d.id ORDER BY a.status ASC");

                                    while ($include_spare_row = mysqli_fetch_assoc($include_sparepart_query)) {
                                    ?>
                                        <td><?php echo $include_spare_row['job_id'] ?></td>
                                        <td><?php echo $include_spare_row['item_part'] . " - " . $include_spare_row['description'] ?></td>
                                        <td><?php echo $include_spare_row['epfno'] . " - " . $include_spare_row['fname']  ?></td>
                                        <td><?php echo $include_spare_row['vendor'] ?></td>
                                        <td><?php echo $include_spare_row['status'] ?></td>
                                        <td><?php echo $include_spare_row['repair_outdate'] ?></td>
                                        <td><?php echo $include_spare_row['repaired_date'] ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<?php
require('footer.php');
?>