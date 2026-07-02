<?php

session_start();

$con = mysqli_connect("localhost", "root", "", "inventory_management");

// if(!$con){
//     die("connection failed" . mysqli_connect_error());
// } else{
//     die("connection ok");
// }
