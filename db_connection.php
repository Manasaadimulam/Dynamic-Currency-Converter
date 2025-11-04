<?php
$servername = "localhost";
$username = "root"; // Change if you use a different username
$password = ""; // Change if you use a different password
$dbname = "currency_converter";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
