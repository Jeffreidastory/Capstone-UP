<?php
include 'connect.php';
require_once 'includes/stock_functions.php';

// Start transaction
$conn->begin_transaction();

try {
    // Get all products that need synchronization
    $sql = "
        SELECT DISTINCT 
            r.product_id,
            r.product_name,
            np.category_name,
            np.image
        FROM restocking r
        JOIN new_products np ON r.product_id = np.id
    ";

    $get_products = $conn->prepare($sql);
    if (!$get_products) {
        throw new Exception($conn->error);
    }
    $get_products->execute();
    $result = $get_products->get_result();

    while ($product = $result->fetch_assoc()) {
        // Get latest stock info using centralized functions
        $total_stock = getProductStock($conn, $product['product_id']);
        $latest_price = getLatestPrice($conn, $product['product_id']);
        
        // Check if product exists and update accordingly
        $check = $conn->prepare("SELECT id FROM products WHERE name = ?");
        if (!$check) {
            throw new Exception($conn->error);
        }
        $check->bind_param("s", $product['product_name']);
        $check->execute();
        $exists = $check->get_result();
        
        if ($exists->num_rows == 0) {
            // Insert new product
            insertProduct($conn, [
                'name' => $product['product_name'],
                'category' => $product['category_name'],
                'price' => $latest_price,
                'stock' => $total_stock,
                'image' => $product['image']
            ]);
            echo "Added new product: {$product['product_name']} with stock: {$total_stock}\n";
        } else {
            // Update existing product
            updateProduct($conn, [
                'name' => $product['product_name'],
                'category' => $product['category_name'],
                'price' => $latest_price,
                'stock' => $total_stock,
                'image' => $product['image']
            ]);
            echo "Updated stock for {$product['product_name']} to: {$total_stock}\n";
        }
        
        // Update stock status
        updateStockStatus($conn, $product['product_id']);
    }
    
    // Final stock status update for all products
    updateAllStockStatus($conn);

    // Commit transaction
    $conn->commit();
    echo "Inventory synchronization completed successfully!";

} catch (Exception $e) {
    // Rollback on error
    $conn->rollback();
    echo "Error: " . $e->getMessage();
} finally {
    $conn->close();
}
?>