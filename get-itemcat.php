<?php
require("connection.php");

if (isset($_GET['itemcatname'])) {

	$itemcatname = mysqli_real_escape_string($con, $_GET['itemcatname']);

	if ($itemcatname == "other") {

		$query 		= "SELECT * FROM `other_device` WHERE ipassign = '1' ";
		$result_set = mysqli_query($con, $query);

		$item_list = "";

		while ($result = mysqli_fetch_assoc($result_set)) {
			$item_list .= "<option value=\"{$result['id']}\"> {$result['belong']} - {$result['name']} - {$result['categorie']}  </option>";
		}
		echo $item_list;
	} else {
		$query 		= " select b.id , b.inventoryId , c.fname , c.epfno , c.department  from assign_product a 
						left join item b on a.item_serial = b.serial 
						left join user c on a.empno = c.epfno 
						where b.categorie = '$itemcatname' AND b.ipassign = '1' ORDER BY c.epfno ASC ";
		$result_set = mysqli_query($con, $query);

		$item_list = "";

		while ($result = mysqli_fetch_assoc($result_set)) {
			$item_list .= "<option value=\"{$result['id']}\"> {$result['epfno']} - {$result['fname']} ({$result['inventoryId']}) </option>";
		}
		echo $item_list;
	}
} else {
	echo "<option>Error</option>";
}
