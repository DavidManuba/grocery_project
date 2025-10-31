<?php
include 'dbconfig.php';

// Insert a new record
$sql = "INSERT INTO grocery_items (item_name, category, price, quantity) VALUES ('Bananas', 'Fruits', 0.30, 120)";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully<br>";

    // Show the added record
    $last_id = $conn->insert_id; // Get the last inserted ID
    $select_sql = "SELECT * FROM grocery_items WHERE id = $last_id"; // Assuming 'id' is the primary key
    $result = $conn->query($select_sql);

    if ($result->num_rows > 0) {
        // Output data of the row
        while ($row = $result->fetch_assoc()) {
            echo "Item Name: " . $row["item_name"] . "<br>";
            echo "Category: " . $row["category"] . "<br>";
            echo "Price: $" . number_format($row["price"], 2) . "<br>";
            echo "Quantity: " . $row["quantity"] . "<br>";
        }
    } else {
        echo "No record found.";
    }
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
