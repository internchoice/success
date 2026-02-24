<?php
$servername = "localhost";  // Or your host
$username = "root";         // Your MySQL username
$password = "";             // Your MySQL password
$dbname = "raayahc";  // The database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
