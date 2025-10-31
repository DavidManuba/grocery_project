<?php
include 'dbconfig.php';

// Fetch a single record
$sql = "SELECT * FROM grocery_items WHERE id = 1";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    echo "<pre>";
    print_r($row); // Display the specific record and it also show only one or the first record
    echo "</pre>";
} else {
    echo "No record found";
}

$conn->close();
