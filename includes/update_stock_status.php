<?php
function updateStockStatus($conn, $product_id) {
    // Get the product's movement category and current stock
    $query = "
        SELECT 
            p.id,
            p.stock,
            COALESCE(SUM(od.quantity), 0) as monthly_orders
        FROM products p
        LEFT JOIN order_details od ON p.id = od.product_id
        LEFT JOIN orders o ON od.order_id = o.id
        WHERE p.id = ?
            AND (o.order_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) OR o.order_date IS NULL)
            AND (o.status = 'completed' OR o.status IS NULL)
        GROUP BY p.id
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if (!$product) {
        return false;
    }
    
    $monthly_orders = (int)$product['monthly_orders'];
    $stock = (int)$product['stock'];
    
    // Determine stock thresholds based on movement category
    if ($monthly_orders > 10) {
        // Fast-moving product
        if ($stock <= 0) {
            $status = 'out-of-stock';
        } elseif ($stock <= 10) {
            $status = 'low-stock';
        } elseif ($stock <= 50) {
            $status = 'sufficient';
        } else {
            $status = 'overstocked';
        }
    } elseif ($monthly_orders >= 3) {
        // Slow-moving product
        if ($stock <= 0) {
            $status = 'out-of-stock';
        } elseif ($stock <= 5) {
            $status = 'low-stock';
        } elseif ($stock <= 20) {
            $status = 'sufficient';
        } else {
            $status = 'overstocked';
        }
    } else {
        // Non-moving product
        if ($stock <= 0) {
            $status = 'out-of-stock';
        } elseif ($stock <= 2) {
            $status = 'low-stock';
        } else {
            $status = 'overstocked';
        }
    }
    
    // Update the status in the products table
    $update = $conn->prepare("UPDATE products SET stock_status = ? WHERE id = ?");
    $update->bind_param("si", $status, $product_id);
    return $update->execute();
}
?>