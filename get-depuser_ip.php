<?php
require("connection.php");

if (isset($_GET['dep'])) {

	$dep = mysqli_real_escape_string($con, $_GET['dep']);

	if ($dep == "other") {
		$query 		= "SELECT * FROM `other_device` WHERE ipassign = '1' ";
		$result_set = mysqli_query($con, $query);

		$item_list = "";

		while ($result = mysqli_fetch_assoc($result_set)) {
			$item_list .= "<option value=\"{$result['id']}\"> {$result['belong']} - {$result['name']} - {$result['categorie']}  </option>";
		}
		echo $item_list;
	} else {

		$query 		= "SELECT * FROM `user` WHERE `department`='$dep' AND `avilable`='1' ORDER BY epfno ASC ";
		$result_set = mysqli_query($con, $query);

		$item_list = "";

		while ($result = mysqli_fetch_assoc($result_set)) {
			$item_list .= "<option value=\"{$result['epfno']}\"> {$result['epfno']} - {$result['fname']} </option>";
		}
		echo "<option> -- Not Selected -- </option>";
		echo $item_list;
	}
}
