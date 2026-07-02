<?php

require("connection.php");

$query = "SELECT * FROM jobs WHERE notify_status = 0 ORDER BY id DESC";
$result = mysqli_query($con, $query);
$output = '';
while($row = mysqli_fetch_array($result))
{
 $output .= '


 <div class="alert alert_default">
  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
  <p><strong>'.$row["empno"]. " - ".$row["type"].'</strong>
   <small><em>'.$row["details"].'</em></small>
  </p>
 </div>
 ';
}
// $update_query = "UPDATE jobs SET notify_status = 1 WHERE notify_status = 0";
// mysqli_query($con, $update_query);
echo $output;

?>