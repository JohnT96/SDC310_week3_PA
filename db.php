<?php
// database connection settings
$host = "localhost";
$user = "root";
$pass = ""; // XAMPP default is blank
$dbname = "sdc310_wk3pa";

//create connection
$conn = new mysqli($host, $user, $pass, $dbname);

//check connection
if($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>