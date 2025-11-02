<?php
require_once 'connect.php';

echo "Orders with no status:\n";
$sql = "SELECT * FROM orders WHERE status = '' OR status IS NULL";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    echo "Order ID: " . $row['id'] . "\n";
    echo "Customer: " . $row['name'] . "\n";
    echo "Total: " . $row['total_price'] . "\n";
    echo "Order Time: " . $row['order_time'] . "\n";
    echo "-------------------\n";
}

echo "\nProduct with low stock:\n";
$sql2 = "SELECT * FROM products WHERE stock <= 10";
$result2 = mysqli_query($conn, $sql2);

while($row = mysqli_fetch_assoc($result2)) {
    echo "Product: " . $row['name'] . "\n";
    echo "Current Stock: " . $row['stock'] . "\n";
    echo "-------------------\n";
}
?>