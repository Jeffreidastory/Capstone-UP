<?php
require_once 'connect.php';

// Read the SQL file
$sql = file_get_contents('sql/add_stock_status.sql');

// Execute the SQL
if ($conn->multi_query($sql)) {
    echo "Stock status column added and initialized successfully";
} else {
    echo "Error updating database: " . $conn->error;
}

$conn->close();
?>