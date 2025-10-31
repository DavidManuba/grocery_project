<?php
// Database configuration
$host = 'localhost'; // Database host
$db = 'grocery_store'; // Database name
$user = 'root'; // Database username
$pass = ''; // Database password (default for XAMPP)

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Connection successful
echo "Connected successfully";
