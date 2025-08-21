<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "mysql"; // default for XAMPP
$dbname = "satvika";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
