<?php
include 'dbconfig.php';

// Fetch all records
$sql = "SELECT * FROM grocery_items";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<pre>";
    print_r($result->fetch_all(MYSQLI_ASSOC)); // Display all records onn a text format due an error in display_table.php cant create or show he diplay  that why i sue these code
    echo "</pre>";
} else {
    echo "0 results";
}

$conn->close();
