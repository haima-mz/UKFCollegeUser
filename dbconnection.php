<?php
$servername = "localhost";
$username = "root";
$password = "";
$database="cfs_ufk_db";
// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>