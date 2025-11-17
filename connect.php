<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "campus_library";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
// echo "✅ Database connected successfully!"; //Commented out to avoid duplicate message
?>

