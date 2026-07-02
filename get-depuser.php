<?php
require("connection.php");

if (isset($_GET['dep'])) {

	$dep = mysqli_real_escape_string($con, $_GET['dep']);

	$query 		= "SELECT * FROM `user` WHERE `department`='$dep' AND `avilable`='1' ORDER BY epfno ASC ";
	$result_set = mysqli_query($con, $query);

	$item_list = "";

	while ($result = mysqli_fetch_assoc($result_set)) {
		$item_list .= "<option value=\"{$result['epfno']}\"> {$result['epfno']} - {$result['fname']} </option>";
	}
	echo "<option> -- Not Selected -- </option>";
	echo $item_list;
} else {

	$cat = mysqli_real_escape_string($con, $_GET['cat']);

	$query 		= "SELECT * FROM `item` WHERE `categorie`='$cat' AND `item_status` != '0' ORDER BY inventoryId ASC ";
	$result_set = mysqli_query($con, $query);

	$item_list = "";

	while ($result = mysqli_fetch_assoc($result_set)) {
		$item_list .= "<option value=\"{$result['serial']}\"> {$result['model']} - {$result['model_number']} - {$result['categorie']} ({$result['serial']}) </option>";
	}
	echo $item_list;
}
