<?php
require_once '../connect.php';

echo "<h2>Checking new_products Table Structure</h2>";

// Show table structure
echo "<h3>Table Structure (DESCRIBE):</h3>";
$result = $conn->query("DESCRIBE new_products");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
    echo "<td><strong>" . $row['Extra'] . "</strong></td>";
    echo "</tr>";
}
echo "</table>";

// Check current AUTO_INCREMENT value
echo "<h3>Current AUTO_INCREMENT Value:</h3>";
$result = $conn->query("SHOW TABLE STATUS LIKE 'new_products'");
$status = $result->fetch_assoc();
echo "AUTO_INCREMENT: <strong>" . $status['Auto_increment'] . "</strong><br>";

// Check products with ID 0
echo "<h3>Products with ID = 0:</h3>";
$result = $conn->query("SELECT * FROM new_products WHERE id = 0");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Category</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['price'] . "</td>";
        echo "<td>" . $row['category'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No products with ID = 0 found.<br>";
}

// Get max ID
echo "<h3>Maximum Product ID:</h3>";
$result = $conn->query("SELECT MAX(id) as max_id FROM new_products");
$row = $result->fetch_assoc();
echo "Max ID: <strong>" . $row['max_id'] . "</strong><br>";

echo "<hr>";
echo "<h2>Fix Actions Available:</h2>";
echo "<a href='fix_auto_increment.php' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Fix AUTO_INCREMENT Now</a>";
?>
