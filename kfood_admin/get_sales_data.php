<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log');

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Start output buffering
ob_start();

try {
    require '../connect.php';
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode(['error' => true, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

function getSalesTrend() {
    global $conn;
    
    // Get the last 30 days of sales
    $query = "SELECT 
                DATE(order_time) as date,
                COUNT(*) as orders,
                SUM(total_products) as items_sold,
                SUM(total_price) as daily_sales
              FROM orders 
              WHERE status = 'completed'
              AND order_time >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
              GROUP BY DATE(order_time)
              ORDER BY date ASC";
    
    $result = mysqli_query($conn, $query);
    if (!$result) {
        throw new Exception("Failed to get sales trend: " . mysqli_error($conn));
    }
    
    $dates = [];
    $sales = [];
    $orders = [];
    $items = [];
    
    while($row = mysqli_fetch_assoc($result)) {
        $dates[] = date('M j', strtotime($row['date']));
        $sales[] = floatval($row['daily_sales']);
        $orders[] = intval($row['orders']);
        $items[] = intval($row['items_sold']);
    }
    
    return [
        'labels' => $dates,
        'data' => $sales,
        'orders' => $orders,
        'items' => $items
    ];
}

function getTopProducts() {
    global $conn;
    
    $query = "SELECT 
                item_name as product,
                COUNT(*) as order_count,
                SUM(total_products) as units_sold,
                SUM(total_price) as revenue
              FROM orders 
              WHERE status = 'completed'
              GROUP BY item_name
              ORDER BY units_sold DESC
              LIMIT 5";
    
    $result = mysqli_query($conn, $query);
    if (!$result) {
        throw new Exception("Failed to get top products: " . mysqli_error($conn));
    }
    
    $products = [];
    $units = [];
    $orders = [];
    $revenue = [];
    
    while($row = mysqli_fetch_assoc($result)) {
        $products[] = $row['product'];
        $units[] = intval($row['units_sold']);
        $orders[] = intval($row['order_count']);
        $revenue[] = floatval($row['revenue']);
    }
    
    return [
        'labels' => $products,
        'data' => $units,
        'orders' => $orders,
        'revenue' => $revenue
    ];
}

function getSalesByCategory() {
    global $conn;
    try {
        // Since menu_products table doesn't exist, we'll group by item_name
        $query = "SELECT 
                    item_name as category,
                    COUNT(*) as sales_count
                  FROM orders
                  WHERE status = 'completed'
                  GROUP BY item_name
                  ORDER BY sales_count DESC";
                  
        error_log("Executing category query: " . $query);
        
        $result = mysqli_query($conn, $query);
        if (!$result) {
            throw new Exception("Category query failed: " . mysqli_error($conn));
        }
        
        $categories = [];
        $sales = [];
        
        while($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row['category'];
            $sales[] = intval($row['sales_count']);
        }
        
        error_log("Category query successful. Found " . count($categories) . " categories");
        
        return [
            'labels' => $categories,
            'data' => $sales
        ];
    } catch (Exception $e) {
        error_log("Error in getSalesByCategory: " . $e->getMessage());
        throw $e;
    }
}

function getPaymentMethodStats() {
    global $conn;
    
    $query = "SELECT 
                method,
                COUNT(*) as count,
                SUM(total_price) as total_amount
              FROM orders
              WHERE status = 'completed'
              GROUP BY method";
    
    $result = mysqli_query($conn, $query);
    if (!$result) {
        throw new Exception("Failed to get payment methods: " . mysqli_error($conn));
    }
    
    $methods = [];
    $counts = [];
    $amounts = [];
    
    while($row = mysqli_fetch_assoc($result)) {
        $methods[] = $row['method'] === 'cod' ? 'Cash on Delivery' : 'GCash';
        $counts[] = intval($row['count']);
        $amounts[] = floatval($row['total_amount']);
    }
    
    // Calculate percentages
    $totalCount = array_sum($counts);
    $percentages = array_map(function($count) use ($totalCount) {
        return $totalCount > 0 ? round(($count / $totalCount) * 100) : 0;
    }, $counts);
    
    return [
        'labels' => $methods,
        'data' => $percentages,
        'counts' => $counts,
        'amounts' => $amounts
    ];
}

try {
    $response = [
        'salesTrend' => getSalesTrend(),
        'topProducts' => getTopProducts(),
        'salesByCategory' => getSalesByCategory(),
        'paymentMethods' => getPaymentMethodStats(),
        'summary' => [
            'total_orders' => 0,
            'total_sales' => 0
        ]
    ];

    // Add summary data
    $summaryQuery = "SELECT 
                        COUNT(*) as total_orders,
                        SUM(total_price) as total_sales
                     FROM orders 
                     WHERE status = 'completed'";
    $summaryResult = mysqli_query($conn, $summaryQuery);
    if (!$summaryResult) {
        throw new Exception("Failed to get summary data: " . mysqli_error($conn));
    }
    $summary = mysqli_fetch_assoc($summaryResult);
    $response['summary'] = [
        'total_orders' => intval($summary['total_orders']),
        'total_sales' => floatval($summary['total_sales'])
    ];

    // Clear any previous output and send response
    ob_clean();
    echo json_encode($response);

} catch (Exception $e) {
    // Log error and send error response
    error_log("Error in get_sales_data.php: " . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
?>