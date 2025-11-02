<?php
function deductStockFromOrder($conn, $product_id, $quantity) {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Get available stock batches ordered by expiration date (FEFO - First Expire, First Out)
        $get_batches = $conn->prepare("
            SELECT id, current_stock, expiration_date 
            FROM restocking 
            WHERE product_id = ? 
                AND current_stock > 0 
                AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
            ORDER BY expiration_date ASC
        ");
        $get_batches->bind_param("i", $product_id);
        $get_batches->execute();
        $batches = $get_batches->get_result();
        
        $remaining_quantity = $quantity;
        $total_deducted = 0;
        
        // Deduct from each batch starting with earliest expiration
        while ($batch = $batches->fetch_assoc()) {
            if ($remaining_quantity <= 0) break;
            
            $deduct_amount = min($remaining_quantity, $batch['current_stock']);
            $new_stock = $batch['current_stock'] - $deduct_amount;
            
            // Update current_stock in restocking table
            $update_batch = $conn->prepare("
                UPDATE restocking 
                SET current_stock = ? 
                WHERE id = ?
            ");
            $update_batch->bind_param("di", $new_stock, $batch['id']);
            $update_batch->execute();
            
            $remaining_quantity -= $deduct_amount;
            $total_deducted += $deduct_amount;
            
            // Log the stock movement
            $log_movement = $conn->prepare("
                INSERT INTO stock_movement_log 
                    (product_id, restock_batch_id, quantity_deducted, movement_date, movement_type) 
                VALUES (?, ?, ?, NOW(), 'order_delivery')
            ");
            $log_movement->bind_param("iid", $product_id, $batch['id'], $deduct_amount);
            $log_movement->execute();
        }
        
        if ($remaining_quantity > 0) {
            throw new Exception("Insufficient stock available");
        }
        
        // Update total stock in products table
        $update_product = $conn->prepare("
            UPDATE products 
            SET stock = (
                SELECT COALESCE(SUM(current_stock), 0) 
                FROM restocking 
                WHERE product_id = ? 
                    AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
            )
            WHERE id = ?
        ");
        $update_product->bind_param("ii", $product_id, $product_id);
        $update_product->execute();
        
        // Commit transaction
        $conn->commit();
        return true;
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        throw $e;
    }
}

// Function to check if we have enough stock before processing order
function checkStockAvailability($conn, $product_id, $quantity) {
    $stmt = $conn->prepare("
        SELECT SUM(current_stock) as available_stock 
        FROM restocking 
        WHERE product_id = ? 
            AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
    ");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stock = $result->fetch_assoc();
    
    return ($stock['available_stock'] >= $quantity);
}
?>