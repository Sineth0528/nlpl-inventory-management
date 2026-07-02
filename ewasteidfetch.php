<?php
require("connection.php");

if ($_POST['rowid']) {
    $id    = $_POST['rowid']; //escape string
    $model = $_POST['model']; //escape string

}
?>

<div class="form-floating mb-3">
    <input class="form-control form-control-sm border border-primary" type="hidden" name="id" value="<?php echo $id ?>" />
    <input class="form-control form-control-sm border border-primary" type="hidden" name="model_new" value="<?php echo $model ?>" />
</div>