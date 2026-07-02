<?php
require("connection.php");

if (isset($_POST["war_num"])) {
    $war_num = $_POST["war_num"];

    $query_item = mysqli_query($con, "SELECT war_number FROM item WHERE war_number = '$war_num'");
    $query_spare_parts = mysqli_query($con, "SELECT war_number FROM spare_parts WHERE war_number = '$war_num'");

    $rowCount_item = $query_item->num_rows;
    $rowCount_spare_parts = $query_spare_parts->num_rows;

    $response = array();

    if ($rowCount_item > 0 || $rowCount_spare_parts > 0) {
        // Warranty number exists in either item or spare_parts
        $response['exists'] = false;
    } else {
        // Warranty number does not exist in either item or spare_parts
        $response['exists'] = true;
    }

    // Send the response as JSON
    echo json_encode($response);
}
