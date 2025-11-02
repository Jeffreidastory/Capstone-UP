<?php
// Include database connection
require_once 'connect.php';

try {
    // Start transaction
    mysqli_begin_transaction($conn);

    // First, get a backup of the products (optional, but safe)
    $backup_query = "CREATE TABLE IF NOT EXISTS products_backup AS SELECT * FROM products";
    if (!mysqli_query($conn, $backup_query)) {
        throw new Exception("Failed to create backup: " . mysqli_error($conn));
    }

    // Delete all records from the products table
    $delete_query = "DELETE FROM products";
    if (!mysqli_query($conn, $delete_query)) {
        throw new Exception("Failed to delete products: " . mysqli_error($conn));
    }

    // Reset the auto-increment value
    $reset_query = "ALTER TABLE products AUTO_INCREMENT = 1";
    if (!mysqli_query($conn, $reset_query)) {
        throw new Exception("Failed to reset auto-increment: " . mysqli_error($conn));
    }

    // Commit the transaction
    mysqli_commit($conn);
    echo "All products have been successfully removed. A backup was created in 'products_backup' table.";

} catch (Exception $e) {
    // If there's an error, rollback the changes
    mysqli_rollback($conn);
    echo "Error: " . $e->getMessage();
} finally {
    // Close the database connection
    mysqli_close($conn);
}
?>