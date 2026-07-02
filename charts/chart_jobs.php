<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "inventory_management");
$date_year = date('Y');

$sqlQuery = "SELECT DATE_FORMAT(date, '%M-%Y') AS month_name, COUNT(*) AS count
FROM jobs WHERE `status`='5' AND YEAR(date) = '$date_year' AND delete_status IS NULL
GROUP BY YEAR(date), MONTH(date)
ORDER BY date ASC";

$result = mysqli_query($conn, $sqlQuery);

$data = [];

foreach ($result as $row) {
    $data[] = $row;
}

mysqli_close($conn);

echo json_encode($data);
