<?php
$servername = "localhost"; // Change if needed
$username = "root";        // Your MySQL username
$password = "";            // Your MySQL password
$dbname = "college_db";    // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
