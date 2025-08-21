<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "job_hunt"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>