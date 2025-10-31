<?php
include 'dbconfig.php';

// Specify the ID of the record to be updated
$id_to_update = 1;

// New values for the record
$new_item_name = 'Updated Bananas';
$new_category = 'Fruits';
$new_price = 0.35;
$new_quantity = 100;

// First, retrieve the record to be updated
$select_sql = "SELECT * FROM grocery_items WHERE id = $id_to_update";
$result = $conn->query($select_sql);

if ($result->num_rows > 0) {
    // Store the current record details for display
    $row = $result->fetch_assoc();

    // Proceed to update the record
    $sql = "UPDATE grocery_items SET item_name = '$new_item_name', category = '$new_category', price = $new_price, quantity = $new_quantity WHERE id = $id_to_update";

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully<br>";
        echo "Updated Record Details:<br>";
        echo "Item Name: " . $new_item_name . "<br>";
        echo "Category: " . $new_category . "<br>";
        echo "Price: $" . number_format($new_price, 2) . "<br>";
        echo "Quantity: " . $new_quantity . "<br>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
} else {
    echo "No record found with ID: $id_to_update";
}

$conn->close();
