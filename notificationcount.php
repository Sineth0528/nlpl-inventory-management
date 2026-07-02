<?php
require("connection.php");

$res   = mysqli_query($con, "SELECT COUNT(`status`) as countjobs FROM jobs WHERE `status`='6'");
$count = mysqli_fetch_assoc($res);
echo $count['countjobs'];

?>