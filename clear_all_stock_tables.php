<?php
// Include database connection
require_once 'connect.php';

try {
    // Start transaction
    mysqli_begin_transaction($conn);

    // Get list of all tables
    $tables_query = "SHOW TABLES";
    $tables_result = mysqli_query($conn, $tables_query);
    
    if (!$tables_result) {
        throw new Exception("Failed to get tables: " . mysqli_error($conn));
    }

    $stock_related_tables = array();
    while ($row = mysqli_fetch_row($tables_result)) {
        $table_name = $row[0];
        if (strpos(strtolower($table_name), 'stock') !== false) {
            $stock_related_tables[] = $table_name;
        }
    }

    // Clear each stock-related table
    foreach ($stock_related_tables as $table) {
        $clear_query = "DELETE FROM `$table`";
        if (!mysqli_query($conn, $clear_query)) {
            throw new Exception("Failed to clear table $table: " . mysqli_error($conn));
        }
        
        // Reset auto-increment
        $reset_query = "ALTER TABLE `$table` AUTO_INCREMENT = 1";
        if (!mysqli_query($conn, $reset_query)) {
            throw new Exception("Failed to reset auto-increment for $table: " . mysqli_error($conn));
        }
        
        echo "Cleared and reset table: $table\n";
    }

    // Commit the transaction
    mysqli_commit($conn);
    echo "\nSuccessfully cleared all stock-related tables and reset auto-increment values.";

} catch (Exception $e) {
    // If there's an error, rollback the changes
    mysqli_rollback($conn);
    echo "Error: " . $e->getMessage();
} finally {
    // Close the database connection
    mysqli_close($conn);
}
?>