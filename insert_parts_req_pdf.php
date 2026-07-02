<?php
require("connection.php");
require("function.php");

$id = $_POST['id'];
$problem = $_POST['problem'];
$budget_cat = $_POST['subbudjet'];
$date = date('Ym');

$docno = docno($con, $date, "doc_no", "spare_parts_cost");

if (isset($_POST['num'])) {
    $num = $_POST['num']; //get hidden input value
} else {
    $num = 1;
}


for ($x = 1; $x <= $num; $x++) {
    $req_part = $_POST['req_part' . $x];
    $cost = $_POST['cost' . $x];
    $comment = $_POST['comment' . $x];

    $req_query_insert = mysqli_query($con, "INSERT INTO `spare_parts_cost`( `doc_no`, `problem`, `ict_comment`, `req_part`, `ict_budget_cat`, `estimate_cost`, `job_id`) 
    VALUES ('$docno','$problem','$comment','$req_part','$budget_cat','$cost','$id')");
}

if ($req_query_insert == true) {
    echo "<span style='color:green;'>Data Added! Now You can download Pdf! </span>";
    echo "<button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>";
    echo "<a class='btn btn-primary' href='spare_parts_pdf.php?id=" . $id . "&docno= " . $docno . "&type=new'>Print</a>";
} else {
    echo "<span style='color:red;'>Data Not Added! </span>";
    echo "<button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>";
}
