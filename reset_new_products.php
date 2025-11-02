<?php
// Include database connection
require_once 'connect.php';

try {
    // Start transaction
    mysqli_begin_transaction($conn);

    // Delete the Pancit entry
    $delete_query = "DELETE FROM new_products WHERE product_name = 'Pancit'";
    if (!mysqli_query($conn, $delete_query)) {
        throw new Exception("Failed to delete Pancit: " . mysqli_error($conn));
    }

    // Reset the auto-increment to 1
    $reset_query = "ALTER TABLE new_products AUTO_INCREMENT = 1";
    if (!mysqli_query($conn, $reset_query)) {
        throw new Exception("Failed to reset auto-increment: " . mysqli_error($conn));
    }

    // Commit the transaction
    mysqli_commit($conn);
    echo "Successfully deleted Pancit and reset auto-increment to 1.";

} catch (Exception $e) {
    // If there's an error, rollback the changes
    mysqli_rollback($conn);
    echo "Error: " . $e->getMessage();
} finally {
    // Close the database connection
    mysqli_close($conn);
}
?>