<?php
require("connection.php");

if (isset($_GET['budjet'])) {

	$budjet = mysqli_real_escape_string($con, $_GET['budjet']);

	$query 		= "SELECT b.*  FROM ict_budget_cat a INNER JOIN ict_budget_sub_cat b ON a.id = b.main_id WHERE a.name = '$budjet'";
	$result_set = mysqli_query($con, $query);

	$item_list = "";

	while ($result = mysqli_fetch_assoc($result_set)) {
		$item_list .= "<option value=\"{$result['name']}\"> {$result['name']} </option>";
	}
	echo "<option> -- Not Selected -- </option>";
	echo $item_list;
}
