<?php
require("connection.php");

if ($_POST['rowid']) {
    $id = $_POST['rowid']; //escape string

    $item_query = mysqli_query($con, "SELECT * FROM item WHERE serial = '$id'");
    $item_row = mysqli_fetch_assoc($item_query);
}
?>

<div class="form-floating mb-3">
    <input class="form-control form-control-sm border border-primary" type="text" name="model" value="<?php echo $item_row['model'] ?>" />
    <label>Model</label>
</div>
<div class="form-floating mb-3">
    <input class="form-control form-control-sm border border-primary" type="text" name="model_num" value="<?php echo $item_row['model_number'] ?>" />
    <label>Model Number</label>
</div>
<div class="form-floating mb-3">
    <input class="form-control form-control-sm border border-primary" type="text" name="manu" value="<?php echo $item_row['manufacture'] ?>" />
    <label>Manufactore</label>
</div>
<div class="form-floating mb-3">
    <input class="form-control form-control-sm border border-primary" type="text" name="extra" />
    <label>Extra Note</label>
</div>

</div>