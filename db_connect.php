<?php
$servername = "127.0.0.1";   // use IP instead of localhost
$username   = "root";
$password   = "";
$database   = "blood_donation_system";
$port       = 3307;          // IMPORTANT: MySQL port

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>