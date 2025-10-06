<?php
$servername = "10.0.2.65";
$username = "alpha";
$password = "!@#Romio#01";

// Create connection
$conn = mysqli_connect($servername, $username, $password);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";
?>
