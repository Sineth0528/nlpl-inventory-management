<?php
require("connection.php");

if ($_POST['rowid']) {
    $id = $_POST['rowid']; //escape string

    $grn_query = mysqli_query($con, "SELECT a.inventoryId, a.serial, a.categorie, a.item_status, b.status, c.epfno, c.fname, c.department FROM item a
                                        LEFT JOIN assign_product b ON a.serial = b.item_serial 
                                        LEFT JOIN user c ON b.empno = c.epfno
                                        WHERE a.grn_number = '$id' ORDER BY b.empno DESC");
}
?>

<div class="form-floating mb-3">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>InvID</th>
                <th>Serial</th>
                <th>Categorie</th>
                <th>EPFNO - Name - Department</th>
                <th>??</th </tr>
        </thead>
        <tbody>
            <tr>
                <?php while ($show_row = mysqli_fetch_assoc($grn_query)) { ?>
                    <td><?php echo $show_row['inventoryId'] ?></td>
                    <td><?php echo $show_row['serial'] ?></td>
                    <td><?php echo $show_row['categorie'] ?></td>
                    <td><?php echo $show_row['epfno'] . " - " . $show_row['fname'] . " - " . $show_row['department'] ?></td>
                    <td><?php echo ($show_row['item_status'] == "0") ? "Ewasted" : "Available"; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>