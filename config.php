<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";  // Empty by default in XAMPP
$database = "bus_reservation";

// Create connection
$conn = mysqli_connect($host, $username, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Select database
mysqli_select_db($conn, $database) or die("Cannot select database: " . mysqli_error($conn));
?>