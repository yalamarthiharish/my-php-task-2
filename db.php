<?php
$host = 'localhost';
$dbname = 'satvika';  // Make sure this matches your phpMyAdmin DB
$username = 'root';   // Default for XAMPP
$password = 'mysql';       // Empty password for XAMPP

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
