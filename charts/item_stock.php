<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "inventory_management");
$date_year = date('Y');

$sqlQuery = "SELECT `categorie` as cat,COUNT(*) AS count FROM buffer_stock WHERE status = '1' GROUP BY categorie";

$result = mysqli_query($conn, $sqlQuery);

$data = [];

foreach ($result as $row) {
    $data[] = $row;
}

mysqli_close($conn);

echo json_encode($data);
