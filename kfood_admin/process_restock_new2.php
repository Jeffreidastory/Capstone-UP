<?php
ob_start();
header('Content-Type: application/json; charset=utf-8');

try {
    // Include database connection
    require_once "../connect.php";
    
    // Get POST data
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $restock_quantity = isset($_POST['restock_quantity']) ? floatval($_POST['restock_quantity']) : 0;
    $cost_per_unit = isset($_POST['cost_per_unit']) ? floatval($_POST['cost_per_unit']) : 0;
    $expiration_date = isset($_POST['expiration_date']) ? $_POST['expiration_date'] : '';

    // Validate inputs
    if ($product_id <= 0) {
        throw new Exception('Invalid product ID');
    }
    if ($restock_quantity <= 0) {
        throw new Exception('Invalid restock quantity');
    }
    if ($cost_per_unit <= 0) {
        throw new Exception('Invalid cost per unit');
    }
    if (empty($expiration_date)) {
        throw new Exception('Invalid expiration date');
    }

    // Start transaction
    $conn->begin_transaction();

    // Get product details
    $stmt = $conn->prepare("SELECT product_name, markup_value, unit_measurement FROM new_products WHERE id = ?");
    if (!$stmt) {
        throw new Exception("Error preparing product query: " . $conn->error);
    }

    $stmt->bind_param("i", $product_id);
    if (!$stmt->execute()) {
        throw new Exception("Error executing product query: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();

    if (!$product) {
        throw new Exception("Product not found");
    }

    // Calculate final price
    $markup_value = floatval($product['markup_value']);
    $final_price = $cost_per_unit + $markup_value;

    // Insert restock record
    $sql = "INSERT INTO restocking (product_id, product_name, current_stock, restock_quantity, cost_per_unit, final_price, expiration_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Error preparing insert: " . $conn->error);
    }

    $current_stock = $restock_quantity; // Set current_stock equal to restock_quantity
    $stmt->bind_param("isdddds", 
        $product_id,
        $product['product_name'],
        $current_stock,
        $restock_quantity,
        $cost_per_unit,
        $final_price,
        $expiration_date
    );

    if (!$stmt->execute()) {
        throw new Exception("Error inserting record: " . $stmt->error);
    }

    // Update products table with new stock total, latest price, and status
    $update_sql = "
        UPDATE products p
        SET 
            stock = (
                SELECT COALESCE(SUM(r.current_stock), 0)
                FROM restocking r
                WHERE r.product_id = ?
                AND STR_TO_DATE(r.expiration_date, '%Y-%m-%d') >= CURDATE()
            ),
            price = (
                SELECT r2.final_price
                FROM restocking r2
                WHERE r2.product_id = ?
                AND STR_TO_DATE(r2.expiration_date, '%Y-%m-%d') >= CURDATE()
                ORDER BY r2.restock_date DESC, r2.id DESC
                LIMIT 1
            ),
            stock_status = CASE 
                WHEN (
                    SELECT COALESCE(SUM(r4.current_stock), 0)
                    FROM restocking r4
                    WHERE r4.product_id = ?
                    AND STR_TO_DATE(r4.expiration_date, '%Y-%m-%d') >= CURDATE()
                ) <= 5 THEN 'Critical Stock'
                ELSE 'Sufficient'
            END
        WHERE id = ?";

    $update = $conn->prepare($update_sql);
    if (!$update) {
        throw new Exception("Error preparing update: " . $conn->error);
    }

    $update->bind_param("iiii", 
        $product_id,
        $product_id,
        $product_id,
        $product_id
    );

    if (!$update->execute()) {
        throw new Exception("Error updating product: " . $update->error);
    }

    // Commit the transaction
    $conn->commit();

    // Clean output buffer and send success response
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Restock successful',
        'data' => [
            'product_name' => $product['product_name'],
            'restock_quantity' => $restock_quantity,
            'cost_per_unit' => $cost_per_unit,
            'final_price' => $final_price,
            'unit_measurement' => $product['unit_measurement']
        ]
    ]);

} catch (Exception $e) {
    // Rollback transaction if needed
    if (isset($conn) && $conn->ping()) {
        $conn->rollback();
    }
    
    // Clean output buffer and send error response
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

} finally {
    // Close database connection if open
    if (isset($conn) && $conn->ping()) {
        $conn->close();
    }
    
    // End output buffering if still active
    if (ob_get_level()) ob_end_flush();
}
?>