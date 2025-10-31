<?php
include 'dbconfig.php';

// Fetch all records for display
$sql = "SELECT * FROM grocery_items";
$result = $conn->query($sql);

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Item Name</th>
<th>Category</th>
<th>Price</th>
<th>Quantity</th>
</tr>";
//Its show the table but it cant create or show the display that why i use fetch_all.php to show all records in text format
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>" . $row['id'] . "</td>
        <td>" . $row['item_name'] . "</td>
        <td>" . $row['category'] . "</td>
        <td>" . $row['price'] . "</td>
        <td>" . $row['quantity'] . "</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>0 results</td></tr>";
}

echo "</table>";

$conn->close();
