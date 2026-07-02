<?php
require("connection.php");

if ($_POST['rowid']) {
    $id = $_POST['rowid']; //escape string

    $viewquery = mysqli_query($con, "SELECT item.* , user.epfno , user.fname , user.department ,user.asset_name FROM spare_parts 
                                        INNER JOIN item_specifiaction ON spare_parts.id = item_specifiaction.itempart_id 
                                        INNER JOIN item ON item_specifiaction.item_serial = item.serial 
                                        INNER JOIN assign_product ON item.serial = assign_product.item_serial 
                                        INNER JOIN user ON assign_product.empno = user.epfno 
                                        where item_specifiaction.status = '1' AND spare_parts.id = '$id'");
    $fetchview = mysqli_fetch_assoc($viewquery);
}
?>

<div class="form-floating mb-3">
    <h6> Inventory ID: <?php echo $fetchview['inventoryId'];  ?> </h6>
    <h6> Categorie: <?php echo $fetchview['categorie'];  ?> </h6>
    <h6> Serial: <?php echo $fetchview['serial'];  ?> </h6>
    <h6> Model: <?php echo $fetchview['model'];  ?> </h6>
    <h6> Model Num: <?php echo $fetchview['model_number'];  ?> </h6>
    <h6> Manufacture: <?php echo $fetchview['manufacture'];  ?> </h6>

    <?php if (isset($fetchview['epfno'])) { ?>
        <hr>
        <h6> EMP No: <?php echo $fetchview['epfno'];  ?> </h6>
        <h6> Fname: <?php echo $fetchview['fname'];  ?> </h6>
        <h6> Department: <?php echo $fetchview['department'];  ?> </h6>
        <h6> Asset_name: <?php echo $fetchview['asset_name'];  ?> </h6>
    <?php } ?>
</div>