<?php
require("connection.php");


if (isset($_GET['itemcatname'])) {

	$itemcatname = mysqli_real_escape_string($con, $_GET['itemcatname']);
	$empno = mysqli_real_escape_string($con, $_GET['empno']);

	if ($itemcatname == "item") {

		$query 		= "SELECT item.* FROM item, assign_product WHERE item.serial=assign_product.item_serial AND assign_product.empno='$empno' AND status = '1' ";
		$result_set = mysqli_query($con, $query);

		$item_list = "";

		while ($result = mysqli_fetch_assoc($result_set)) {
			$item_list .= "<option value=\"{$result['serial']}\"> {$result['model']} - {$result['model_number']} - {$result['categorie']} ({$result['serial']}) </option>";
		}
		echo $item_list;
	} else if ($itemcatname == "software") {
		$query 		= "SELECT softwear.* FROM softwear, assign_software WHERE softwear.productkey=assign_software.productkey AND assign_software.empno='$empno' AND assign_software.status = '1'";
		$result_set = mysqli_query($con, $query);

		$item_list = "";

		while ($result = mysqli_fetch_assoc($result_set)) {
			$item_list .= "<option value=\"{$result['productkey']}\"> {$result['package']} </option>";
		}
		echo $item_list;
	} else {
		$item_list .= "<option value=\"\"> </option>";
		echo $item_list;
	}
} else {
	echo "<option>Error</option>";
}

if (isset($_GET['empno'])) {

	$empno = mysqli_real_escape_string($con, $_GET['empno']);
}
