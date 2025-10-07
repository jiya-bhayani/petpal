<?php
$servername = "localhost";
$username = "root";   // Default in XAMPP
$password = "";       // No password by default
$dbname = "petpal_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
