<?php
// Include database connection
require_once 'connect.php';

try {
    // Start transaction
    mysqli_begin_transaction($conn);

    // Clear stock_records table if it exists
    $clear_stock_records = "DELETE FROM stock_records";
    if (!mysqli_query($conn, $clear_stock_records)) {
        throw new Exception("Failed to clear stock records: " . mysqli_error($conn));
    }

    // Clear stock_history if it exists
    $clear_stock_history = "DELETE FROM stock_history";
    if (!mysqli_query($conn, $clear_stock_history)) {
        throw new Exception("Failed to clear stock history: " . mysqli_error($conn));
    }

    // Reset auto-increment for both tables
    $reset_stock_records = "ALTER TABLE stock_records AUTO_INCREMENT = 1";
    $reset_stock_history = "ALTER TABLE stock_history AUTO_INCREMENT = 1";
    
    mysqli_query($conn, $reset_stock_records);
    mysqli_query($conn, $reset_stock_history);

    // Commit the transaction
    mysqli_commit($conn);
    echo "Successfully cleared all stock records and reset auto-increment values.";

} catch (Exception $e) {
    // If there's an error, rollback the changes
    mysqli_rollback($conn);
    echo "Error: " . $e->getMessage();
} finally {
    // Close the database connection
    mysqli_close($conn);
}
?>