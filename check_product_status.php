<?php
require_once 'connect.php';

// Get product name from URL parameter
$product_name = isset($_GET['product']) ? $_GET['product'] : 'Pancit';

echo "<h2>Product Status Check for: " . htmlspecialchars($product_name) . "</h2>";

// Check restocking table
$restock_query = "
    SELECT 
        SUM(current_stock) as total_stock,
        MAX(restock_date) as last_restock,
        MAX(final_price) as latest_price
    FROM restocking 
    WHERE product_name = ?
    AND status = 'completed'
    AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
";

$stmt = $conn->prepare($restock_query);
$stmt->bind_param("s", $product_name);
$stmt->execute();
$restock_result = $stmt->get_result()->fetch_assoc();

echo "<h3>Restocking Table Status:</h3>";
echo "<pre>";
print_r($restock_result);
echo "</pre>";

// Check products table
$products_query = "SELECT * FROM products WHERE name = ?";
$stmt = $conn->prepare($products_query);
$stmt->bind_param("s", $product_name);
$stmt->execute();
$products_result = $stmt->get_result()->fetch_assoc();

echo "<h3>Products Table Status:</h3>";
echo "<pre>";
print_r($products_result);
echo "</pre>";

// Check new_products table
$new_products_query = "SELECT * FROM new_products WHERE product_name = ?";
$stmt = $conn->prepare($new_products_query);
$stmt->bind_param("s", $product_name);
$stmt->execute();
$new_products_result = $stmt->get_result()->fetch_assoc();

echo "<h3>New Products Table Status:</h3>";
echo "<pre>";
print_r($new_products_result);
echo "</pre>";
?>