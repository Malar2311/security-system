<?php
$host = "localhost";  // or "127.0.0.1"
$username = "root";   // Default username for XAMPP
$password = "";       // Default is empty for XAMPP
$database = "security_db";  // Ensure this database exists

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
