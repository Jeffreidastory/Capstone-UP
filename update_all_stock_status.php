<?php
require_once 'connect.php';
require_once 'includes/update_stock_status.php';

// Get all products
$result = $conn->query("SELECT id FROM products");

while ($row = $result->fetch_assoc()) {
    updateStockStatus($conn, $row['id']);
}

echo "All product stock statuses have been updated.";
?>