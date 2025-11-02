<?php
// Stock Status Management
function updateStockStatus($conn, $product_id) {
    // Get total valid stock
    $sql = "SELECT 
        COALESCE(SUM(current_stock), 0) as total_stock
        FROM restocking 
        WHERE product_id = ? 
        AND status = 'completed'
        AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $total_stock = $result->fetch_assoc()['total_stock'];
    $stmt->close();

    // Determine stock status
    $status = ($total_stock <= 10) ? 'low' : 'normal';

    // Update products table
    $update = $conn->prepare("UPDATE products SET stock = ?, stock_status = ? WHERE id = ?");
    $update->bind_param("dsi", $total_stock, $status, $product_id);
    $update->execute();
    $update->close();

    return ['total_stock' => $total_stock, 'status' => $status];
}

// Price Management
function getLatestPrice($conn, $product_id) {
    $sql = "SELECT final_price 
            FROM restocking 
            WHERE product_id = ? 
            AND status = 'completed'
            AND current_stock > 0 
            ORDER BY restock_date DESC 
            LIMIT 1";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $price = $result->fetch_assoc();
    $stmt->close();
    
    return $price ? $price['final_price'] : null;
}

// Inventory Sync
function syncProductInventory($conn, $product_id) {
    // Get latest stock info
    $stock_info = updateStockStatus($conn, $product_id);
    
    // Get latest price
    $latest_price = getLatestPrice($conn, $product_id);
    if ($latest_price === null) {
        // Get base price if no restock records
        $stmt = $conn->prepare("SELECT markup_value FROM new_products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
        
        $latest_price = $product ? $product['markup_value'] : 0;
    }

    // Update products table
    $sql = "UPDATE products 
            SET stock = ?, 
                price = ?, 
                stock_status = ?
            WHERE id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ddsi", 
        $stock_info['total_stock'],
        $latest_price,
        $stock_info['status'],
        $product_id
    );
    $stmt->execute();
    $stmt->close();

    return true;
}

// Stock Deduction
function deductStockWithExpiration($conn, $product_id, $quantity_to_deduct) {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Get restocking records with available stock, ordered by expiration date (FEFO)
        $stmt = $conn->prepare("
            SELECT id, current_stock, expiration_date, cost_per_unit 
            FROM restocking 
            WHERE product_id = ? 
                AND current_stock > 0 
                AND expiration_date >= CURDATE()
            ORDER BY expiration_date ASC
            FOR UPDATE
        ");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Also get total available stock
        $stmt = $conn->prepare("SELECT SUM(current_stock) as total_stock FROM restocking WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $total_result = $stmt->get_result();
        $total = $total_result->fetch_assoc();
        
        if (!$total || $total['total_stock'] < $quantity_to_deduct) {
            throw new Exception("Insufficient stock");
        }

        $remaining_to_deduct = $quantity_to_deduct;
        $total_deducted = 0;

        // Deduct from each batch, starting with the earliest expiration date
        while ($batch = $result->fetch_assoc()) {
            if ($remaining_to_deduct <= 0) break;

            $deduct_from_batch = min($remaining_to_deduct, $batch['current_stock']);
            $new_batch_stock = $batch['current_stock'] - $deduct_from_batch;

            // Update the batch stock
            $update_stmt = $conn->prepare("UPDATE restocking SET current_stock = ? WHERE id = ?");
            $update_stmt->bind_param("ii", $new_batch_stock, $batch['id']);
            $update_stmt->execute();

            $remaining_to_deduct -= $deduct_from_batch;
            $total_deducted += $deduct_from_batch;
        
            // Record the deduction in the stock movement log
            $log_stmt = $conn->prepare("
                INSERT INTO stock_movement_log 
                    (product_id, restock_id, quantity_deducted, deduction_date) 
                VALUES (?, ?, ?, NOW())
            ");
            $log_stmt->bind_param("iii", 
                $product_id, 
                $batch['id'],
                $deduct_from_batch
            );
            $log_stmt->execute();
            
            // Update current stock
            $product['stock'] = $new_stock;
            
            // Update remaining batch quantity
            $stmt = $conn->prepare("
                UPDATE stock_history 
                SET quantity = quantity - ? 
                WHERE id = ?
            ");
            $stmt->bind_param("di", $deduct_from_batch, $batch['id']);
            $stmt->execute();
        }
        
        // Verify we deducted all requested quantity
        if ($remaining_to_deduct > 0) {
            throw new Exception("Insufficient stock across batches");
        }
        
        // Update product total stock
        $stmt = $conn->prepare("
            UPDATE new_products 
            SET stock = stock - ? 
            WHERE id = ?
        ");
        $stmt->bind_param("di", $total_deducted, $product_id);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        return true;
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

function addStockWithExpiration($conn, $product_id, $quantity, $expiration_date, $cost_per_unit) {
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Get current stock
        $stmt = $conn->prepare("SELECT stock FROM new_products WHERE id = ? FOR UPDATE");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        
        if (!$product) {
            throw new Exception("Product not found");
        }
        
        $current_stock = $product['stock'];
        $new_stock = $current_stock + $quantity;
        
        // Record stock addition with expiration
        $stmt = $conn->prepare("
            INSERT INTO stock_history 
                (product_id, type, expiration_batch, cost_per_unit, quantity, previous_stock, new_stock) 
            VALUES 
                (?, 'stock_in', ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isdddd", 
            $product_id,
            $expiration_date, 
            $cost_per_unit,
            $quantity,
            $current_stock,
            $new_stock
        );
        $stmt->execute();
        
        // Update product total stock
        $stmt = $conn->prepare("
            UPDATE new_products 
            SET stock = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("di", $new_stock, $product_id);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        
        return true;
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

// Helper function to get current stock with expiration details
function getCurrentStockWithExpiration($conn, $product_id) {
    $stmt = $conn->prepare("
        SELECT 
            SUM(CASE WHEN type = 'stock_in' THEN quantity 
                     WHEN type = 'stock_out' THEN -quantity 
                END) as batch_quantity,
            expiration_batch,
            cost_per_unit
        FROM stock_history 
        WHERE product_id = ?
        GROUP BY expiration_batch, cost_per_unit
        HAVING batch_quantity > 0
        ORDER BY expiration_batch ASC
    ");
    
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    return $stmt->get_result();
}
?>