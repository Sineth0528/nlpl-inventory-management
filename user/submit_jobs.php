<?php
require("../connection.php");

$item    = "";

if (isset($_POST['addjob'])) {

    $problem = $_POST['problem'];
    $empno   = $_SESSION['empno'];
    $date    = date('Y-m-d');
    $status  = '6';

    $jobs_query = mysqli_query($con, "INSERT INTO `jobs`(`empno`, `date`, `details`, `status`) 
    VALUES ('$empno','$date','$problem','$status')");

    if ($jobs_query) {
        echo "<script> alert('Your Job Request Send! Thank You'); window.location.href='jobs.php'; </script>";
    } else {
        echo "<script> alert('Your Job Request Not Send! Thank You'); window.location.href='jobs.php'; </script>";
    }
}
