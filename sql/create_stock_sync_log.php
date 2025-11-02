<?php
require_once '../connect.php';

try {
    $sql = "
    CREATE TABLE IF NOT EXISTS stock_sync_log (
        id INT PRIMARY KEY AUTO_INCREMENT,
        product_id INT NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        old_stock DECIMAL(10,2) NOT NULL,
        new_stock DECIMAL(10,2) NOT NULL,
        old_price DECIMAL(10,2) NOT NULL,
        new_price DECIMAL(10,2) NOT NULL,
        sync_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id)
    )";
    
    if ($conn->query($sql)) {
        echo "Stock sync log table created successfully";
    } else {
        throw new Exception($conn->error);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
} finally {
    $conn->close();
}
?>