<?php
// server_script.php

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

if (isset($_GET['package'])) {
    // Process the selectedValue and fetch data accordingly
    $package = $_GET['package'];
    $subcat = $_GET['subcat'];

    // Create a connection to the MySQL database
    $con = mysqli_connect("localhost", "root", "", "inventory_management");

    // Check if the connection was successful
    if (mysqli_connect_errno()) {
        echo 'Failed to connect to MySQL: ' . mysqli_connect_error();
        exit;
    }

    // Perform a MySQL query to fetch data based on the selected option
    $query = "SELECT * FROM softwear WHERE main_id = '$package' AND sub_id = '$subcat' AND remaningqty > '0'";
    $result = mysqli_query($con, $query);

    // Prepare the data to be sent back as JSON
    $data = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    // Close the database connection
    mysqli_close($con);

    // Send the result as JSON response
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
