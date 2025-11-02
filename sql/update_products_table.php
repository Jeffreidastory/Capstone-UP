<?php
require_once '../connect.php';

try {
    $conn->begin_transaction();

    // Check if expiry_date column exists in products table
    $result = $conn->query("SHOW COLUMNS FROM products LIKE 'expiry_date'");
    
    if ($result->num_rows == 0) {
        // Add expiry_date column if it doesn't exist
        $sql = "ALTER TABLE products 
                ADD COLUMN expiry_date DATE NULL 
                AFTER price";
                
        if (!$conn->query($sql)) {
            throw new Exception("Error adding expiry_date column: " . $conn->error);
        }
    }

    $conn->commit();
    echo json_encode([
        'success' => true,
        'message' => 'Products table structure updated successfully'
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>