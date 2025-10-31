<?php
include 'dbconfig.php';

// Specify the ID of the record to be deleted
$id_to_delete = 1;

// First, retrieve the record to be deleted
$select_sql = "SELECT * FROM grocery_items WHERE id = $id_to_delete";
$result = $conn->query($select_sql);

if ($result->num_rows > 0) {
    // Store the record details for display
    $row = $result->fetch_assoc();

    // Proceed to delete the record
    $sql = "DELETE FROM grocery_items WHERE id = $id_to_delete";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully<br>";
        echo "Deleted Record Details:<br>";
        echo "Item Name: " . $row["item_name"] . "<br>";
        echo "Category: " . $row["category"] . "<br>";
        echo "Price: $" . number_format($row["price"], 2) . "<br>";
        echo "Quantity: " . $row["quantity"] . "<br>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No record found with ID: $id_to_delete";
}

$conn->close();
