<?php
require_once 'connect.php';

try {
    $conn->begin_transaction();

    // Drop the products table
    $conn->query("DROP TABLE IF EXISTS products");

    // Recreate the products table with proper auto-increment
    $create_table_sql = "
        CREATE TABLE products (
            id int(11) NOT NULL AUTO_INCREMENT,
            name varchar(200) NOT NULL,
            category varchar(100) DEFAULT NULL,
            category_id int(11) DEFAULT NULL,
            price decimal(10,2) NOT NULL,
            stock int(11) DEFAULT 0,
            image varchar(200) DEFAULT NULL,
            uom varchar(20) DEFAULT NULL,
            stock_status varchar(20) DEFAULT 'normal',
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1
    ";

    if (!$conn->query($create_table_sql)) {
        throw new Exception("Error creating products table: " . $conn->error);
    }

    // Now sync all products from new_products and restocking
    $sync_query = "
        INSERT INTO products (name, category, category_id, price, stock, image, uom, stock_status)
        SELECT 
            np.product_name,
            np.category_name,
            np.category_id,
            COALESCE(MAX(r.final_price), 0) as price,
            COALESCE(SUM(r.current_stock), 0) as stock,
            np.image,
            np.unit_measurement,
            CASE 
                WHEN COALESCE(SUM(r.current_stock), 0) <= 10 THEN 'low-stock'
                ELSE 'normal'
            END as stock_status
        FROM new_products np
        LEFT JOIN restocking r ON np.id = r.product_id 
            AND r.status = 'completed'
            AND STR_TO_DATE(r.expiration_date, '%Y-%m-%d') >= CURDATE()
        GROUP BY 
            np.product_name,
            np.category_name,
            np.category_id,
            np.image,
            np.unit_measurement
    ";

    if (!$conn->query($sync_query)) {
        throw new Exception("Error syncing products: " . $conn->error);
    }

    $conn->commit();
    echo "Products table reset and synchronized successfully!";

} catch (Exception $e) {
    if ($conn) {
        $conn->rollback();
    }
    echo "Error: " . $e->getMessage();
}
?>