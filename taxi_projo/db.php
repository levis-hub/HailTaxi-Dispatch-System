<?php
// Database credentials
$host = "sql311.infinityfree.com";
$user = "if0_41449999";
$pass = ""; // XAMPP default is empty
$dbname = "if0_41449999_hailtaxi";

// Create the connection "bridge"
$conn = new mysqli($host, $user, $pass, $dbname);

// Check if the bridge is broken
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// echo "Database connected successfully!"; 
?>