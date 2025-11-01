<?php
require_once 'connect.php';

// Function to handle inventory updates after restocking
function updateInventory($conn, $productId, $restockQuantity, $finalPrice) {
    try {
        // Get product details from new_products
        $stmt = $conn->prepare("
            SELECT 
                product_name,
                category_name,
                category_id,
                unit_measurement,
                image
            FROM new_products 
            WHERE id = ?
        ");
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();

        if (!$product) {
            throw new Exception("Product not found");
        }

        // Calculate total valid stock
        $totalStockQuery = $conn->prepare("
            SELECT COALESCE(SUM(current_stock), 0) as total
            FROM restocking
            WHERE product_id = ?
            AND status = 'completed'
            AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
        ");
        $totalStockQuery->bind_param("i", $productId);
        $totalStockQuery->execute();
        $totalStock = $totalStockQuery->get_result()->fetch_assoc()['total'];

        // Determine stock status
        $stockStatus = 'out-of-stock';
        if ($totalStock > 20) {
            $stockStatus = 'normal';
        } elseif ($totalStock > 10) {
            $stockStatus = 'sufficient';
        } elseif ($totalStock > 0) {
            $stockStatus = 'low-stock';
        }

        // Check if product exists in inventory
        $checkProduct = $conn->prepare("SELECT id FROM products WHERE name = ?");
        $checkProduct->bind_param("s", $product['product_name']);
        $checkProduct->execute();
        $exists = $checkProduct->get_result()->num_rows > 0;

        if ($exists) {
            // Update existing product
            $update = $conn->prepare("
                UPDATE products SET
                    category = ?,
                    category_id = ?,
                    price = ?,
                    stock = ?,
                    image = ?,
                    uom = ?,
                    stock_status = ?,
                    last_restock = NOW(),
                    last_price_update = NOW()
                WHERE name = ?
            ");

            $update->bind_param("siidssss",
                $product['category_name'],
                $product['category_id'],
                $finalPrice,
                $totalStock,
                $product['image'],
                $product['unit_measurement'],
                $stockStatus,
                $product['product_name']
            );
        } else {
            // Insert new product
            $update = $conn->prepare("
                INSERT INTO products (
                    name,
                    category,
                    category_id,
                    price,
                    stock,
                    image,
                    uom,
                    stock_status,
                    last_restock,
                    last_price_update
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");

            $update->bind_param("ssiidsss",
                $product['product_name'],
                $product['category_name'],
                $product['category_id'],
                $finalPrice,
                $totalStock,
                $product['image'],
                $product['unit_measurement'],
                $stockStatus
            );
        }

        if (!$update->execute()) {
            throw new Exception("Failed to update inventory: " . $update->error);
        }

        return [
            'success' => true,
            'total_stock' => $totalStock,
            'stock_status' => $stockStatus,
            'is_new_product' => !$exists
        ];

    } catch (Exception $e) {
        error_log("Inventory Update Error: " . $e->getMessage());
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}