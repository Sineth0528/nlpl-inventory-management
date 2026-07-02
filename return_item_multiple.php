<?php
include_once("connection.php");
if (isset($_POST['emp_id'])) {
	$id = trim($_POST['emp_id']);
	$removedate = date('Y-m-d');
	$idArray = explode(",", $id);
	$out_of_repair = array();

	foreach ($idArray as $id) {
		$id = trim($id);

		$res_return = mysqli_query($con, "SELECT * FROM assign_product WHERE id = '$id'");
		$rowreturn = mysqli_fetch_assoc($res_return);
		$serialkey = $rowreturn['item_serial'];
		$typeproduct = $rowreturn['type'];

		//check job to return because when item repair to vendor
		$job_check = mysqli_query($con, "SELECT order_status, repaired_date, id FROM jobs WHERE productid = '$serialkey' AND order_status IS NOT NULL ORDER BY id DESC LIMIT 1");
		$job_row = mysqli_fetch_assoc($job_check);

		if (mysqli_num_rows($job_check) == 0) {
			$checkrow = 0;
		} else {
			$checkrow = 1;
		}

		if (($checkrow != 0) && ($job_row['repaired_date'] == null)) {
			$out_of_repair[] = $serialkey;
		} else {
			if ($typeproduct == 'item') {
				mysqli_query($con, "UPDATE item SET item_status='USED' WHERE serial='$serialkey'");
				mysqli_query($con, "UPDATE buffer_stock SET proassign='1' WHERE item_serial = '$serialkey'");
			} else {
				mysqli_query($con, "UPDATE spare_parts SET status='1' WHERE serial='$serialkey'");
			}

			mysqli_query($con, "UPDATE assign_product SET removedday = '$removedate', status = '0' WHERE id='$id'");
		}
	}
	if (!empty($out_of_repair)) {
		$display_arr = implode(" , ", $out_of_repair);
		echo "Item Cant Be Returned! Because Its Out for Repair! Serial: " . $display_arr;
	} else {
		echo "Items Returned!";
	}
}
