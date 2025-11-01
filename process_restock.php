<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_log("Starting restock process...");

require_once 'connect.php';
header('Content-Type: application/json; charset=utf-8');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    // --- Input Validation ---
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $restock_quantity = isset($_POST['restock_quantity']) ? floatval($_POST['restock_quantity']) : 0;
    $cost_per_unit = isset($_POST['cost_per_unit']) ? floatval($_POST['cost_per_unit']) : 0;
    $expiration_date = isset($_POST['expiration_date']) ? trim($_POST['expiration_date']) : '';

    if ($product_id <= 0) throw new Exception('Invalid product ID.');
    if ($restock_quantity <= 0) throw new Exception('Invalid restock quantity.');
    if ($cost_per_unit <= 0) throw new Exception('Invalid cost per unit.');
    if (empty($expiration_date) || !strtotime($expiration_date)) throw new Exception('Invalid expiration date.');

    // Begin transaction
    $conn->begin_transaction();

    // --- Step 1: Fetch Product Details from new_products ---
    $stmt = $conn->prepare("
        SELECT id, product_name, category_name, category_id, markup_value, unit_measurement, image 
        FROM new_products 
        WHERE id = ?
    ");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) throw new Exception("Product not found in new_products.");

    // --- Step 2: Compute final price (already logic in restocking section) ---
    $final_price = $cost_per_unit + floatval($product['markup_value']);

    // --- Step 3: Insert restocking record ---
    $insert_restock = $conn->prepare("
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
    $insert_restock->bind_param(
        "isdddds",
        $product_id,
        $product['product_name'],
        $restock_quantity,
        $restock_quantity,
        $cost_per_unit,
        $final_price,
        $expiration_date
    );
    if (!$insert_restock->execute()) throw new Exception("Failed to insert into restocking: " . $insert_restock->error);

    // --- Step 4: Compute total valid stock (full recompute mode) ---
    $total_query = $conn->prepare("
        SELECT COALESCE(SUM(current_stock), 0) AS total_stock
        FROM restocking
        WHERE product_id = ?
        AND status = 'completed'
        AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
    ");
    $total_query->bind_param("i", $product_id);
    $total_query->execute();
    $total_stock = floatval($total_query->get_result()->fetch_assoc()['total_stock']);

    // --- Step 5: Determine stock status ---
    if ($total_stock > 20) {
        $stock_status = 'normal';
    } elseif ($total_stock > 10) {
        $stock_status = 'sufficient';
    } elseif ($total_stock > 0) {
        $stock_status = 'low-stock';
    } else {
        $stock_status = 'out-of-stock';
    }

    // --- Step 6: Check if product exists in products table ---
    $check = $conn->prepare("SELECT id FROM products WHERE name = ?");
    $check->bind_param("s", $product['product_name']);
    $check->execute();
    $exists = $check->get_result()->num_rows > 0;

    // --- Step 7: Update or Insert in products ---
    if ($exists) {
        $update = $conn->prepare("
            UPDATE products
            SET category = ?, category_id = ?, price = ?, stock = ?, image = ?, uom = ?, stock_status = ?
            WHERE name = ?
        ");
        $update->bind_param(
            "siidssss",
            $product['category_name'],
            $product['category_id'],
            $final_price,  // fetch latest from restocking
            $total_stock,  // total recomputed stock
            $product['image'],
            $product['unit_measurement'],
            $stock_status,
            $product['product_name']
        );
    } else {
        $update = $conn->prepare("
            INSERT INTO products (name, category, category_id, price, stock, image, uom, stock_status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $update->bind_param(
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
    }

    if (!$update->execute()) throw new Exception("Failed to update/insert products: " . $update->error);

    // --- Step 8: Update new_products (sync total stock & latest price) ---
    $update_new = $conn->prepare("
        UPDATE new_products
        SET quantity = ?, final_price = ?, updated_at = NOW()
        WHERE id = ?
    ");
    $update_new->bind_param("ddi", $total_stock, $final_price, $product_id);
    if (!$update_new->execute()) throw new Exception("Failed to update new_products: " . $update_new->error);

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Restock completed successfully and inventory updated.',
        'data' => [
            'product_name' => $product['product_name'],
            'total_stock' => $total_stock,
            'final_price' => $final_price,
            'stock_status' => $stock_status
        ]
    ]);

} catch (Exception $e) {
    error_log("Restock Error: " . $e->getMessage());
    if (isset($conn) && $conn->ping()) $conn->rollback();

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn) && $conn->ping()) $conn->close();
}
?>
