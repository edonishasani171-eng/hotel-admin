<?php
$servername = "74.220.48.0/24";
$username = "root";
$password = "";
$dbname = "hotel_premium";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
