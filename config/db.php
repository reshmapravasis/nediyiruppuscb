<?php
mysqli_report(MYSQLI_REPORT_OFF);


// $user = "root";         
// $pass = "admin@123";             
// $db   = "nediyiruppu";
$host = "localhost";
$user = "a1783066_nediyiru_db_nedi";          // change if hosting
$pass = "nediyiruppuscb2026";              // change if hosting
$db   = "a1783066_nediyiru_db_nedi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}


