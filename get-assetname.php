<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_management";

$term = $_GET['term'];
$epfno = $_GET['empno'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT asset_name FROM tbl_asset_name WHERE asset_name LIKE '%" . $term . "%' AND epfno = '" . $epfno . "'";
$result = $conn->query($sql);

$rows = array();
while ($row = $result->fetch_assoc()) {
	$rows[] = $row['asset_name'];
}

echo json_encode($rows);
$conn->close();
