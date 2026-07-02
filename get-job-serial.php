<?php
require("connection.php");

if (isset($_POST['serial'])) {
	$serial = $_POST['serial'];

	$serial_query = mysqli_query($con, "SELECT b.epfno, b.department, b.fname FROM assign_product a
											INNER JOIN user b ON a.empno = b.epfno
											WHERE a.item_serial = '$serial' AND `status` = '1'");
	$serial_row   = mysqli_fetch_assoc($serial_query);
	$epf = $serial_row['epfno'];
	$dep    = $serial_row['department'];
	$fname    = $serial_row['fname'];

	$output[] = array('epf' => $epf, 'dep' => $dep, 'fname' => $fname);
	echo json_encode($output);
}
