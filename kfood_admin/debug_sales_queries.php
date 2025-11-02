<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/plain');

try {
    require '../connect.php';
    echo "Testing sales data queries...\n\n";

    // Test sales trend
    echo "Testing sales trend query:\n";
    $query = "SELECT 
                DATE(order_time) as date,
                SUM(total_price) as daily_sales
              FROM orders 
              WHERE status = 'completed'
              AND order_time >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
              GROUP BY DATE(order_time)
              ORDER BY date ASC";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    $count = mysqli_num_rows($result);
    echo "Found $count days with sales\n";
    if ($count > 0) {
        $row = mysqli_fetch_assoc($result);
        echo "Sample day: {$row['date']}, Sales: {$row['daily_sales']}\n\n";
    }

    // Test top products
    echo "Testing top products query:\n";
    $query = "SELECT 
                item_name as product,
                SUM(total_products) as units_sold
              FROM orders 
              WHERE status = 'completed'
              GROUP BY item_name
              ORDER BY units_sold DESC
              LIMIT 5";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    echo "Top 5 products:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- {$row['product']}: {$row['units_sold']} units\n";
    }
    echo "\n";

    // Test order items query
    echo "Testing order items breakdown:\n";
    $query = "SELECT 
                item_name,
                COUNT(*) as order_count,
                SUM(total_products) as total_units,
                SUM(total_price) as total_revenue
              FROM orders
              WHERE status = 'completed'
              GROUP BY item_name
              ORDER BY total_revenue DESC";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    echo "Product sales breakdown:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- {$row['item_name']}: {$row['order_count']} orders, {$row['total_units']} units, ₱{$row['total_revenue']}\n";
    }
    echo "\n";

    // Test payment methods
    echo "Testing payment methods query:\n";
    $query = "SELECT 
                method,
                COUNT(*) as count,
                SUM(total_price) as total
              FROM orders
              WHERE status = 'completed'
              GROUP BY method";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        throw new Exception(mysqli_error($conn));
    }
    echo "Payment methods breakdown:\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- {$row['method']}: {$row['count']} orders, ₱{$row['total']}\n";
    }

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>