<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'connect.php';

header('Content-Type: application/json; charset=utf-8');

try {
    // Validate input
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $restock_quantity = filter_input(INPUT_POST, 'restock_quantity', FILTER_VALIDATE_FLOAT);
    $cost_per_unit = filter_input(INPUT_POST, 'cost_per_unit', FILTER_VALIDATE_FLOAT);
    $expiration_date = filter_input(INPUT_POST, 'expiration_date', FILTER_SANITIZE_STRING);

    if (!$product_id || !$restock_quantity || !$cost_per_unit || !$expiration_date) {
        throw new Exception('All fields are required');
    }

    $conn->begin_transaction();

    // 1. Get product details from new_products
    $product_stmt = $conn->prepare("
        SELECT * FROM new_products WHERE id = ?
    ");
    
    if (!$product_stmt || !$product_stmt->bind_param("i", $product_id) || !$product_stmt->execute()) {
        throw new Exception("Error fetching product: " . $conn->error);
    }

    $product = $product_stmt->get_result()->fetch_assoc();
    if (!$product) {
        throw new Exception("Product not found");
    }

    // 2. Calculate final price
    $final_price = $cost_per_unit + floatval($product['markup_value']);

    // 3. Insert restock record
    $restock_stmt = $conn->prepare("
        INSERT INTO restocking (
            product_id, product_name, restock_quantity, current_stock,
            cost_per_unit, final_price, expiration_date, status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'completed')
    ");

    if (!$restock_stmt || !$restock_stmt->bind_param("isddddss", 
        $product_id, $product['product_name'], $restock_quantity, $restock_quantity,
        $cost_per_unit, $final_price, $expiration_date)) {
        throw new Exception("Error preparing restock insert: " . $conn->error);
    }

    if (!$restock_stmt->execute()) {
        throw new Exception("Error inserting restock record: " . $restock_stmt->error);
    }

    // 4. Calculate total valid stock
    $stock_stmt = $conn->prepare("
        SELECT COALESCE(SUM(current_stock), 0) as total_stock
        FROM restocking 
        WHERE product_id = ?
        AND status = 'completed'
        AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
    ");

    if (!$stock_stmt || !$stock_stmt->bind_param("i", $product_id) || !$stock_stmt->execute()) {
        throw new Exception("Error calculating total stock: " . $conn->error);
    }

    $total_stock = $stock_stmt->get_result()->fetch_assoc()['total_stock'];

    // 5. Update or insert in products table
    $check_stmt = $conn->prepare("SELECT id FROM products WHERE name = ?");
    if (!$check_stmt || !$check_stmt->bind_param("s", $product['product_name']) || !$check_stmt->execute()) {
        throw new Exception("Error checking product existence: " . $conn->error);
    }

    $exists = $check_stmt->get_result()->num_rows > 0;
    
    if ($exists) {
        $update_stmt = $conn->prepare("
            UPDATE products 
            SET stock = ?,
                price = ?,
                stock_status = ?
            WHERE name = ?
        ");

        $stock_status = ($total_stock <= 10) ? 'low-stock' : 'normal';

        if (!$update_stmt || !$update_stmt->bind_param("idss", 
            $total_stock, $final_price, $stock_status, $product['product_name'])) {
            throw new Exception("Error preparing product update: " . $conn->error);
        }

        if (!$update_stmt->execute()) {
            throw new Exception("Error updating product: " . $update_stmt->error);
        }
    } else {
        $insert_stmt = $conn->prepare("
            INSERT INTO products (
                name, category, category_id, price, 
                stock, image, uom, stock_status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stock_status = ($total_stock <= 10) ? 'low-stock' : 'normal';

        if (!$insert_stmt || !$insert_stmt->bind_param("ssiidsss",
            $product['product_name'],
            $product['category_name'],
            $product['category_id'],
            $final_price,
            $total_stock,
            $product['image'],
            $product['unit_measurement'],
            $stock_status)) {
            throw new Exception("Error preparing product insert: " . $conn->error);
        }

        if (!$insert_stmt->execute()) {
            throw new Exception("Error inserting product: " . $insert_stmt->error);
        }
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Restock successful',
        'data' => [
            'product_name' => $product['product_name'],
            'total_stock' => $total_stock,
            'final_price' => $final_price,
            'action' => $exists ? 'updated' : 'inserted'
        ]
    ]);

} catch (Exception $e) {
    if (isset($conn) && $conn->ping()) {
        $conn->rollback();
    }
    
    error_log("Restock error: " . $e->getMessage());
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>