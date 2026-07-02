<?php
require("connection.php");


if (isset($_GET['package'])) {

	$package = mysqli_real_escape_string($con, $_GET['package']);

	$query 		= "SELECT * FROM software_product_sub WHERE main_id = '$package'";
	$result_set = mysqli_query($con, $query);

	$item_list = "";

	while ($result = mysqli_fetch_assoc($result_set)) {
		$item_list .= "<option value=\"{$result['id']}\"> {$result['name']} </option>";
	}
	echo
	"<option value=''>Select Product</option>" . $item_list;
} else {
	echo "<option>Error</option>";
}
