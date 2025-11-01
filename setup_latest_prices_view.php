<?php
require_once 'connect.php';

// Read the SQL file
$sql = file_get_contents('sql/create_latest_prices_view.sql');

// Execute the SQL
if ($conn->multi_query($sql)) {
    echo "Latest prices view created successfully";
} else {
    echo "Error creating view: " . $conn->error;
}

$conn->close();
?>