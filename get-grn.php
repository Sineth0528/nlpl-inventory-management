<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "inventory_management";

$term = $_GET['term'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT DISTINCT grn_number FROM item WHERE grn_number LIKE '%" . $term . "%' ";
$result = $conn->query($sql);

$rows = array();
while ($row = $result->fetch_assoc()) {
	$rows[] = $row['grn_number'];
}

echo json_encode($rows);
$conn->close();
