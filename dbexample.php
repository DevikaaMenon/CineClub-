<?php
$host = "";
$user = "";
$pass = "";
$dbname = "";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
// Copy this file to db.php and update values before running the project
?>
