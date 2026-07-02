<?php
require("connection.php");

$id = $_POST['id'];
$problem = $_POST['problem'];
$comment = $_POST['comment'];
$budget_cat = $_POST['subbudjet'];
$bdgt = $_POST['bdgt'];
$vendors = $_POST['vendors'];
$date = date('Ym');

//doc no calculate
$doc_no_query = mysqli_query($con, "SELECT `doc_no` FROM item_req_form WHERE `id` = ( SELECT MAX(id) FROM item_req_form)");
$count_docno = mysqli_num_rows($doc_no_query);

if ($count_docno > 0) {
    $doc_no_row = mysqli_fetch_assoc($doc_no_query);
    $doc_no_check = $doc_no_row['doc_no'];
} else {
    $doc_no_check = NULL;
}

if ($doc_no_check <> NULL) {                                                       //check null or not
    $filtered_date = substr($doc_no_check, 0, 6);                                  //year and month
    if ($filtered_date == $date) {                                                 //check date to add invoice number
        $filtered_lastidx = substr($doc_no_check, strpos($doc_no_check, '-') + 1); //invoice number
        $invoice_num =  $filtered_lastidx + 1;                                     //add to lastidx to
        $docno = $filtered_date . "-" . $invoice_num;
    } else {                                                                       //new month calculate
        $docno = $date . "-" . '1';
    }
} else {
    $docno = $date . "-" . '1';
}

$update_job = mysqli_query($con, "UPDATE jobs SET repair_vendor = '$vendors' WHERE id = '$id'");

$req_query_insert = mysqli_query($con, "INSERT INTO `item_req_form`( `doc_no`, `problem`, `ict_comment`, `ict_budget_cat`, `ict_budget_sub_cat`, `job_id`) 
    VALUES ('$docno','$problem','$comment','$bdgt','$budget_cat','$id')");

if ($req_query_insert == true) {
    echo "<span style='color:green;'>Data Added! Now You can download Pdf! </span>";
    echo "<button type='button' class='btn btn-secondary' data-dismiss='modal' onclick='location.reload()'>Close</button>";
    echo "<a class='btn btn-primary' href='item_repair_pdf.php?id=" . $id . "&docno= " . $docno . "&type=new'>Print</a>";
} else {
    echo "<span style='color:red;'>Data Not Added! </span>";
    echo "<button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>";
}
