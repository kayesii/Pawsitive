<?php
$host = "localhost";
$username = "root";
$password = ""; 
$database = "pawsitive_vibes";

// Make sure this variable is named $conn
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>