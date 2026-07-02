<?php
// Check if 'term' is set in the request
if (!isset($_REQUEST['term'])) {
    exit;
}

// Establish a database connection
$dblink = mysqli_connect('localhost', 'root', '', 'inventory_management');
if (!$dblink) {
    die('Could not connect: ' . mysqli_error());
}

$query = "SELECT serial FROM item
        WHERE categorie = '" . mysqli_real_escape_string($dblink, $_REQUEST['cat']) . "' 
        AND item_status <> '0' 
        AND serial LIKE '" . mysqli_real_escape_string($dblink, $_REQUEST['term']) . "%' 
        ORDER BY serial ASC 
        LIMIT 0, 15";

$result = mysqli_query($dblink, $query);

$data = array();
if ($result && mysqli_num_rows($result)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = array(
            'label' => $row['serial'],
            'value' => $row['serial']
        );
    }
}

echo json_encode($data);
mysqli_close($dblink);
