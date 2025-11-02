<?php
function syncRestockWithInventory($conn, $product_id, $product_name, $category_id, $category_name, $quantity, $unit_measurement, $cost_per_unit, $final_price, $image = null) {
    try {
        $conn->begin_transaction();

        // Check if product exists in products table
        $check = $conn->prepare("SELECT id, stock FROM products WHERE name = ?");
        $check->bind_param("s", $product_name);
        $check->execute();
        $result = $check->get_result();
        $product = $result->fetch_assoc();

        // Calculate total valid stock from restocking table
        $get_stock = $conn->prepare("
            SELECT COALESCE(SUM(current_stock), 0) as total_stock
            FROM restocking 
            WHERE product_id = ? 
            AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
        ");
        $get_stock->bind_param("i", $product_id);
        $get_stock->execute();
        $stock_result = $get_stock->get_result();
        $total_stock = $stock_result->fetch_assoc()['total_stock'];

        if (!$product) {
            // Product doesn't exist in products table, insert it
            $insert = $conn->prepare("
                INSERT INTO products 
                (id, name, category, category_id, price, stock, uom, stock_status, image) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'sufficient', ?)
            ");
            $insert->bind_param("issiidss", 
                $product_id,
                $product_name,
                $category_name,
                $category_id,
                $final_price,
                $total_stock,
                $unit_measurement,
                $image
            );
            $insert->execute();
        } else {
            // Product exists, update its stock and other details
            $stock_status = ($total_stock <= 0) ? 'out-of-stock' : 'sufficient';
            
            $update = $conn->prepare("
                UPDATE products 
                SET stock = ?,
                    category = ?,
                    category_id = ?,
                    price = ?,
                    uom = ?,
                    stock_status = ?,
                    image = COALESCE(?, image)
                WHERE name = ?
            ");
            $update->bind_param("dsidssss", 
                $total_stock,
                $category_name,
                $category_id,
                $final_price,
                $unit_measurement,
                $stock_status,
                $image,
                $product_name
            );
            $update->execute();
        }

        $conn->commit();
        return true;

    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}
?>