<?php
include "connect.php";

// Reset auto_increment to 11
$alter_query = "ALTER TABLE new_products AUTO_INCREMENT = 11";
if ($conn->query($alter_query) === TRUE) {
    echo "Auto increment reset successfully\n";
    
    // Verify current auto_increment value
    $check_query = "SHOW TABLE STATUS LIKE 'new_products'";
    $result = $conn->query($check_query);
    $row = $result->fetch_assoc();
    echo "Current auto_increment value: " . $row['Auto_increment'];
} else {
    echo "Error resetting auto_increment: " . $conn->error;
}

$conn->close();
?>