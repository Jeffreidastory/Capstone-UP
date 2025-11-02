<?php
include "connect.php";

// Reset auto-increment value for new_products table
$sql = "ALTER TABLE new_products AUTO_INCREMENT = 11";
if ($conn->query($sql) === TRUE) {
    echo "Auto-increment value has been reset successfully";
} else {
    echo "Error resetting auto-increment value: " . $conn->error;
}

$conn->close();
?>