<?php
require('header.php');
if ($_POST['rowid']) {
    $id = $_POST['rowid']; //escape string

    $res = mysqli_query($con, "SELECT * from item_specifiaction a 
    left join item b on a.item_serial=b.serial 
    left join spare_parts c on a.itempart_id=c.id
    WHERE a.itempart_id = '$id' AND remove_date IS NULL");
}
?>

<div class="modal-body">
    <?php echo $id ?>
</div>