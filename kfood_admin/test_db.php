<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/plain');

echo "Testing database connection...\n\n";

try {
    require '../connect.php';
    echo "Database connection successful!\n\n";

    echo "Testing orders table structure:\n";
    $result = mysqli_query($conn, "SHOW COLUMNS FROM orders");
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- {$row['Field']} ({$row['Type']})\n";
    }
    echo "\n";

    echo "Testing orders count:\n";
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders");
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    $count = mysqli_fetch_assoc($result)['count'];
    echo "Total orders: $count\n\n";

    echo "Testing completed orders count:\n";
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'completed'");
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    $count = mysqli_fetch_assoc($result)['count'];
    echo "Completed orders: $count\n\n";

    echo "Testing menu_products table:\n";
    $result = mysqli_query($conn, "SELECT COUNT(*) as count, COUNT(DISTINCT category) as categories FROM menu_products");
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    $stats = mysqli_fetch_assoc($result);
    echo "Total products: {$stats['count']}\n";
    echo "Total categories: {$stats['categories']}\n\n";

    echo "Testing order_time column:\n";
    $result = mysqli_query($conn, "SELECT order_time FROM orders LIMIT 1");
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    if ($row = mysqli_fetch_assoc($result)) {
        echo "Sample order_time: {$row['order_time']}\n";
    } else {
        echo "No orders found\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>