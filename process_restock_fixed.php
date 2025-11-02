<?php
// Ensure clean output
ob_start();

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'connect.php';

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

function sendJsonResponse($success, $message, $data = null) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit;
}

try {
    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and validate POST data
    $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    if (!$product_id) {
        throw new Exception('Invalid product ID');
    }

    $restock_quantity = filter_input(INPUT_POST, 'restock_quantity', FILTER_VALIDATE_FLOAT);
    if (!$restock_quantity || $restock_quantity <= 0) {
        throw new Exception('Invalid restock quantity');
    }

    $cost_per_unit = filter_input(INPUT_POST, 'cost_per_unit', FILTER_VALIDATE_FLOAT);
    if (!$cost_per_unit || $cost_per_unit <= 0) {
        throw new Exception('Invalid cost per unit');
    }

    $expiration_date = filter_input(INPUT_POST, 'expiration_date', FILTER_SANITIZE_STRING);
    if (!$expiration_date || !strtotime($expiration_date)) {
        throw new Exception('Invalid expiration date');
    }

    // Start transaction
    $conn->begin_transaction();

    // Get product details
    $stmt = $conn->prepare("
        SELECT 
            product_name,
            markup_value,
            category_id,
            category_name,
            unit_measurement,
            image
        FROM new_products 
        WHERE id = ?
    ");
    
    if (!$stmt) {
        throw new Exception("Error preparing product query: " . $conn->error);
    }

    $stmt->bind_param("i", $product_id);
    if (!$stmt->execute()) {
        throw new Exception("Error executing product query: " . $stmt->error);
    }

    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        throw new Exception("Product not found");
    }

    // Calculate final price
    $markup_value = floatval($product['markup_value']);
    $final_price = $cost_per_unit + $markup_value;

    // Insert restock record
    $insert = $conn->prepare("
        INSERT INTO restocking (
            product_id, 
            product_name, 
            restock_quantity, 
            current_stock,
            cost_per_unit, 
            final_price, 
            expiration_date,
            status
        ) VALUES (?, ?, ?, ?, ?, ?, ?, 'completed')
    ");

    if (!$insert) {
        throw new Exception("Error preparing restock insert: " . $conn->error);
    }

    $insert->bind_param(
        "isddddss", 
        $product_id,
        $product['product_name'],
        $restock_quantity,
        $restock_quantity,
        $cost_per_unit,
        $final_price,
        $expiration_date
    );

    if (!$insert->execute()) {
        throw new Exception("Error inserting restock record: " . $insert->error);
    }

    // Calculate total current stock
    $total_stock_stmt = $conn->prepare("
        SELECT COALESCE(SUM(current_stock), 0) as total_stock 
        FROM restocking 
        WHERE product_id = ?
        AND status = 'completed'
        AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
    ");

    $total_stock_stmt->bind_param("i", $product_id);
    $total_stock_stmt->execute();
    $total_stock = $total_stock_stmt->get_result()->fetch_assoc()['total_stock'];

    error_log("Processing product: " . $product['product_name']);
    error_log("Total stock calculated: " . $total_stock);

    // Check if product exists in products table
    $check = $conn->prepare("SELECT id FROM products WHERE name = ?");
    if (!$check) {
        throw new Exception("Error preparing check query: " . $conn->error);
    }

    $check->bind_param("s", $product['product_name']);
    $check->execute();
    $exists = $check->get_result()->num_rows > 0;

    error_log("Product exists in products table: " . ($exists ? "Yes" : "No"));

    if ($exists) {
        // Update existing product
        $update = $conn->prepare("
            UPDATE products 
            SET stock = ?,
                price = ?,
                stock_status = ?
            WHERE name = ?
        ");

        if (!$update) {
            throw new Exception("Error preparing update: " . $conn->error);
        }

        $stock_status = ($total_stock <= 10) ? 'low-stock' : 'normal';
        
        $update->bind_param("ddss", 
            $total_stock,
            $final_price,
            $stock_status,
            $product['product_name']
        );

        if (!$update->execute()) {
            throw new Exception("Error updating product: " . $update->error);
        }
        
        error_log("Updated existing product");
    } else {
        // Insert new product
        $insert_product = $conn->prepare("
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
        ");

        if (!$insert_product) {
            throw new Exception("Error preparing product insert: " . $conn->error);
        }

        $stock_status = ($total_stock <= 10) ? 'low-stock' : 'normal';

        $insert_product->bind_param(
            "ssiidsss",
            $product['product_name'],
            $product['category_name'],
            $product['category_id'],
            $final_price,
            $total_stock,
            $product['image'],
            $product['unit_measurement'],
            $stock_status
        );

        if (!$insert_product->execute()) {
            throw new Exception("Error inserting product: " . $insert_product->error);
        }
        
        error_log("Inserted new product");
    }

    // Commit transaction
    $conn->commit();

    sendJsonResponse(true, 'Restock successful', [
        'product_name' => $product['product_name'],
        'total_stock' => $total_stock,
        'final_price' => $final_price,
        'action' => $exists ? 'updated' : 'inserted'
    ]);

} catch (Exception $e) {
    error_log("Error in restock process: " . $e->getMessage());
    
    if ($conn && $conn->ping()) {
        $conn->rollback();
    }
    
    sendJsonResponse(false, $e->getMessage());
}
?>