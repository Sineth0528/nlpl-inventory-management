<?php
require("connection.php");


if (isset($_GET['type'])) {

    $type = mysqli_real_escape_string($con, $_GET['type']);
    $spareid = mysqli_real_escape_string($con, $_GET['spareid']);

    if ($type == "vendor") {
        $query = "SELECT * FROM `spare_parts` WHERE id = '$spareid'";
        $result_set = mysqli_query($con, $query);

        $item_list = "";

        while (
            $result = mysqli_fetch_assoc($result_set)
        ) {
            $item_list .= "<option value=\"{$result['vendor']}\"> {$result['vendor']} </option>";
        }
        echo $item_list;
    } else if ($type == 'other') {
        $query = "SELECT * FROM vendor WHERE status = '1'";
        $result_set = mysqli_query($con, $query);

        $item_list = "";

        while (
            $result = mysqli_fetch_assoc($result_set)
        ) {
            $item_list .= "<option value=\"{$result['name']}\"> {$result['name']} </option>";
        }
        echo $item_list;
    }
}
