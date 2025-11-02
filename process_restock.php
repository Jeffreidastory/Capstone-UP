<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

require_once 'connect.php';
header('Content-Type: application/json; charset=utf-8');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and validate POST data
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $restock_quantity = filter_input(INPUT_POST, 'restock_quantity', FILTER_VALIDATE_FLOAT);
    $cost_per_unit = filter_input(INPUT_POST, 'cost_per_unit', FILTER_VALIDATE_FLOAT);
    $expiration_date = filter_input(INPUT_POST, 'expiration_date', FILTER_SANITIZE_STRING);

    if (!$product_id) throw new Exception('Invalid product ID');
    if (!$restock_quantity || $restock_quantity <= 0) throw new Exception('Invalid restock quantity');
    if (!$cost_per_unit || $cost_per_unit <= 0) throw new Exception('Invalid cost per unit');
    if (!$expiration_date || !strtotime($expiration_date)) throw new Exception('Invalid expiration date');

    $conn->begin_transaction();

    // 1. Get product details
    $stmt = $conn->prepare("
        SELECT 
            product_name,
            category_name,
            category_id,
            markup_value,
            unit_measurement,
            image
        FROM new_products 
        WHERE id = ?
    ");
    
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if (!$product) {
        throw new Exception("Product not found");
    }

    // 2. Calculate final price
    $final_price = $cost_per_unit + floatval($product['markup_value']);

    // 3. Add restock record
    $restock = $conn->prepare("
        INSERT INTO restocking (
            product_id,
            product_name,
            restock_quantity,
            current_stock,
            cost_per_unit,
            final_price,
            expiration_date,
            status,
            restock_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'completed', NOW())
    ");

    $restock->bind_param("isddddss",
        $product_id,
        $product['product_name'],
        $restock_quantity,
        $restock_quantity,
        $cost_per_unit,
        $final_price,
        $expiration_date
    );

    if (!$restock->execute()) {
        throw new Exception("Failed to add restock record: " . $restock->error);
    }

    // 4. Calculate total stock
    $total_stock_query = $conn->prepare("
        SELECT COALESCE(SUM(current_stock), 0) as total
        FROM restocking
        WHERE product_id = ?
        AND status = 'completed'
        AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
    ");

    $total_stock_query->bind_param("i", $product_id);
    $total_stock_query->execute();
    $total_stock = $total_stock_query->get_result()->fetch_assoc()['total'];

    // 5. Update or insert into products table
    $stock_status = ($total_stock <= 10) ? 'low-stock' : 'sufficient';

    // First try to update
    $update = $conn->prepare("
        INSERT INTO products (
            name,
            category,
            category_id,
            price,
            stock,
            image,
            uom,
            stock_status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            category = VALUES(category),
            category_id = VALUES(category_id),
            price = VALUES(price),
            stock = VALUES(stock),
            image = VALUES(image),
            uom = VALUES(uom),
            stock_status = VALUES(stock_status)
    ");

    $update->bind_param("ssiidsss",
        $product['product_name'],
        $product['category_name'],
        $product['category_id'],
        $final_price,
        $total_stock,
        $product['image'],
        $product['unit_measurement'],
        $stock_status
    );

    if (!$update->execute()) {
        throw new Exception("Failed to update products table: " . $update->error);
    }

    // 6. Update new_products quantity
    $update_quantity = $conn->prepare("
        UPDATE new_products 
        SET quantity = ?,
            final_price = ?,
            updated_at = NOW()
        WHERE id = ?
    ");

    $update_quantity->bind_param("ddi",
        $total_stock,
        $final_price,
        $product_id
    );

    if (!$update_quantity->execute()) {
        throw new Exception("Failed to update new_products: " . $update_quantity->error);
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Restock successful',
        'data' => [
            'product_name' => $product['product_name'],
            'total_stock' => $total_stock,
            'final_price' => $final_price,
            'status' => $stock_status
        ]
    ]);

} catch (Exception $e) {
    if ($conn && $conn->ping()) {
        $conn->rollback();
    }
    error_log("Restock Error: " . $e->getMessage());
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