<?php
include 'connect.php';
require_once 'includes/stock_functions.php';

header('Content-Type: application/json');

try {
    $conn->begin_transaction();

    // Get all products from restocking table
    $get_products = $conn->prepare("
        SELECT DISTINCT product_id, product_name 
        FROM restocking
    ");
    $get_products->execute();
    $products = $get_products->get_result();

    $updates = [];
    
    while ($product = $products->fetch_assoc()) {
        // Calculate total valid current stock for each product
        $stock_query = $conn->prepare("
            SELECT 
                SUM(current_stock) as total_stock,
                COUNT(DISTINCT final_price) as price_variations
            FROM restocking 
            WHERE product_id = ? 
            AND status = 'completed'
            AND current_stock > 0
            AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
        ");
        $stock_query->bind_param("i", $product['product_id']);
        $stock_query->execute();
        $result = $stock_query->get_result();
        $stock_data = $result->fetch_assoc();
        
        // Get the latest final price from valid stock
        $price_query = $conn->prepare("
            SELECT final_price
            FROM restocking 
            WHERE product_id = ? 
            AND status = 'completed'
            AND current_stock > 0
            AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
            ORDER BY restock_date DESC, final_price DESC
            LIMIT 1
        ");
        $price_query->bind_param("i", $product['product_id']);
        $price_query->execute();
        $price_result = $price_query->get_result();
        $price_data = $price_result->fetch_assoc();
        
        // Update products table
        $total_stock = $stock_data['total_stock'] ?? 0;
        $stock_status = ($total_stock <= 10) ? 'low' : 'sufficient';
        $latest_price = $price_data['final_price'] ?? 0;

        $update = $conn->prepare("
            UPDATE products 
            SET stock = ?,
                stock_status = ?,
                price = ?
            WHERE id = ?
        ");
        $update->bind_param("dsdi", 
            $total_stock,
            $stock_status,
            $latest_price,
            $product['product_id']
        );
        if ($update->execute()) {
            // Log the stock and price update
            $log_query = $conn->prepare("
                INSERT INTO stock_sync_log 
                (product_id, product_name, old_stock, new_stock, old_price, new_price, sync_date)
                SELECT 
                    p.id,
                    p.name,
                    p.stock,
                    ?,
                    p.price,
                    ?,
                    NOW()
                FROM products p
                WHERE p.id = ?
            ");
            $log_query->bind_param("ddi", $total_stock, $latest_price, $product['product_id']);
            $log_query->execute();
        }
        
        $updates[] = [
            'product_name' => $product['product_name'],
            'total_stock' => $total_stock,
            'status' => $stock_status,
            'price' => $latest_price,
            'price_variations' => $stock_data['price_variations']
        ];
    }

    $conn->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Stock calculation fixed',
        'updates' => $updates
    ]);

} catch (Exception $e) {
    if ($conn->ping()) {
        $conn->rollback();
    }
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn) && $conn->ping()) {
        $conn->close();
    }
}
?>