<?php
require_once 'connect.php';

// Check orders status
$sql = "SELECT COUNT(*) as count, status FROM orders GROUP BY status";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    echo $row['status'] . ": " . $row['count'] . "\n";
}

// Check product counts
$sql2 = "SELECT COUNT(*) as count FROM products";
$result2 = mysqli_query($conn, $sql2);
$products = mysqli_fetch_assoc($result2);
echo "\nTotal products: " . $products['count'] . "\n";

// Check stock levels
$sql3 = "SELECT COUNT(*) as count FROM products WHERE stock <= 10";
$result3 = mysqli_query($conn, $sql3);
$low_stock = mysqli_fetch_assoc($result3);
echo "Products with low stock (<=10): " . $low_stock['count'] . "\n";
?>