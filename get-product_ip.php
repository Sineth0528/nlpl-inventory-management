<?php
require("connection.php");


if (isset($_GET['empno'])) {

	$empno = mysqli_real_escape_string($con, $_GET['empno']);

	$query 		= "SELECT item.* FROM item INNER JOIN assign_product ON item.serial=assign_product.item_serial WHERE assign_product.empno='$empno' AND status = '1' AND ipassign = '1' ";
	$result_set = mysqli_query($con, $query);

	$item_list = "";

	while ($result = mysqli_fetch_assoc($result_set)) {
		$item_list .= "<option value=\"{$result['id']}\"> {$result['model']} - {$result['model_number']} - {$result['categorie']} </option>";
	}
	echo $item_list;
} else {
	echo "<option>Error</option>";
}
