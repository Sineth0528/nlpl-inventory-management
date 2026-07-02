<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_management";

$term = $_GET['term'];
// $epfno = $_GET['empno'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT epfno FROM user WHERE epfno = '" . $term . "'";
$result = $conn->query($sql);

$rows = array();
while ($row = $result->fetch_assoc()) {
	$rows[] = $row['epfno'];
}

echo json_encode($rows);
$conn->close();
