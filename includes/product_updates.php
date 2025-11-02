<?php
function updateProductAfterRestock($conn, $product_id) {
    try {
        // Start transaction
        $conn->begin_transaction();

        // Get latest product information including total stock and latest prices
        $query = "
            WITH LatestRestock AS (
                SELECT 
                    r.product_id,
                    r.final_price,
                    r.expiration_date,
                    r.restock_date,
                    np.category_name,
                    np.category_id,
                    np.unit_measurement as uom,
                    np.image
                FROM restocking r
                JOIN new_products np ON r.product_id = np.id
                WHERE r.product_id = ?
                ORDER BY r.restock_date DESC
                LIMIT 1
            ),
            TotalStock AS (
                SELECT 
                    product_id,
                    SUM(current_stock) as total_stock
                FROM restocking
                WHERE product_id = ?
                AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
                GROUP BY product_id
            )
            SELECT 
                lr.*,
                COALESCE(ts.total_stock, 0) as current_stock,
                CASE 
                    WHEN COALESCE(ts.total_stock, 0) = 0 THEN 'out-of-stock'
                    WHEN COALESCE(ts.total_stock, 0) <= 10 THEN 'low-stock'
                    ELSE 'sufficient'
                END as stock_status
            FROM LatestRestock lr
            LEFT JOIN TotalStock ts ON lr.product_id = ts.product_id";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $product_id, $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $productInfo = $result->fetch_assoc();

        if (!$productInfo) {
            throw new Exception("No product information found");
        }

        // Check if product exists in products table
        $checkQuery = "SELECT id FROM products WHERE id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param("i", $product_id);
        $checkStmt->execute();
        $exists = $checkStmt->get_result()->num_rows > 0;

        if ($exists) {
            // Update existing product
            $updateQuery = "
                UPDATE products 
                SET 
                    stock = ?,
                    price = ?,
                    category = ?,
                    category_id = ?,
                    uom = ?,
                    stock_status = ?,
                    image = ?,
                    last_updated = CURRENT_TIMESTAMP
                WHERE id = ?";
            
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bind_param(
                "ddsisssi",
                $productInfo['current_stock'],
                $productInfo['final_price'],
                $productInfo['category_name'],
                $productInfo['category_id'],
                $productInfo['uom'],
                $productInfo['stock_status'],
                $productInfo['image'],
                $product_id
            );
            $updateStmt->execute();
        } else {
            // Insert new product
            $insertQuery = "
                INSERT INTO products (
                    id, name, stock, price, category, category_id, 
                    uom, stock_status, image, last_updated
                ) VALUES (
                    ?, (SELECT product_name FROM restocking WHERE product_id = ? LIMIT 1),
                    ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP
                )";
            
            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->bind_param(
                "iiddsisss",
                $product_id,
                $product_id,
                $productInfo['current_stock'],
                $productInfo['final_price'],
                $productInfo['category_name'],
                $productInfo['category_id'],
                $productInfo['uom'],
                $productInfo['stock_status'],
                $productInfo['image']
            );
            $insertStmt->execute();
        }

        // Commit transaction
        $conn->commit();
        return true;

    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        throw $e;
    }
}
?>