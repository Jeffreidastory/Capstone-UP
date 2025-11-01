<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/sales_stats_error.log');

// Start output buffering to catch any unexpected output
ob_start();

try {
    require '../connect.php';
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Database connection failed: ' . $e->getMessage()
    ]);
    exit;
}

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

function getStats() {
    global $conn;
    
    try {
        // Get all stats in a single query for better performance
        $query = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(total_price) as total_sales,
                    COUNT(DISTINCT name) as total_customers,
                    SUM(total_products) as total_items
                 FROM orders 
                 WHERE status = 'completed'";
                 
        $result = mysqli_query($conn, $query);
        if (!$result) {
            throw new Exception("Failed to get stats: " . mysqli_error($conn));
        }
        
        $stats = mysqli_fetch_assoc($result);
        
        // Calculate average order value
        $totalOrders = intval($stats['total_orders']);
        $totalSales = floatval($stats['total_sales'] ?? 0);
        $avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;
        
        return [
            'total_orders' => $totalOrders,
            'total_sales' => $totalSales,
            'total_customers' => intval($stats['total_customers']),
            'total_items' => intval($stats['total_items']),
            'avg_order_value' => $avgOrderValue
        ];
    } catch (Exception $e) {
        error_log("Error in getStats: " . $e->getMessage());
        throw $e;
    }
}

function getSalesTable($startDate = null, $endDate = null) {
    global $conn;
    
    try {
        $whereClause = "status = 'completed'";
        if ($startDate && $endDate) {
            // Sanitize dates
            $startDate = mysqli_real_escape_string($conn, $startDate);
            $endDate = mysqli_real_escape_string($conn, $endDate);
            $whereClause .= " AND order_time BETWEEN '$startDate' AND '$endDate'";
        }
        
        $query = "SELECT 
                    id,
                    order_time,
                    name as customer,
                    item_name as product,
                    total_products as quantity,
                    total_price,
                    method as payment_method,
                    status
                  FROM orders 
                  WHERE $whereClause
                  ORDER BY order_time DESC
                  LIMIT 100"; // Limit to prevent memory issues
                  
        $result = mysqli_query($conn, $query);
        if (!$result) {
            throw new Exception("Failed to get sales data: " . mysqli_error($conn));
        }
        
        $sales = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $quantity = intval($row['quantity']);
            $total = floatval($row['total_price']);
            
            $sales[] = [
                'order_id' => $row['id'],
                'date_time' => $row['order_time'],
                'customer' => $row['customer'],
                'product' => $row['product'],
                'quantity' => $quantity,
                'unit_price' => $quantity > 0 ? $total / $quantity : 0,
                'total' => $total,
                'payment' => $row['payment_method'],
                'status' => $row['status']
            ];
        }
        
        return $sales;
    } catch (Exception $e) {
        error_log("Error in getSalesTable: " . $e->getMessage());
        throw $e;
    }
}

try {
    // Get parameters
    $startDate = $_GET['start'] ?? null;
    $endDate = $_GET['end'] ?? null;

    // Prepare response
    $response = [
        'stats' => getStats(),
        'sales' => getSalesTable($startDate, $endDate)
    ];

    // Clear any previous output
    ob_clean();

    // Encode with error handling
    $json = json_encode($response);
    if ($json === false) {
        throw new Exception('Failed to encode JSON: ' . json_last_error_msg());
    }

    echo $json;

} catch (Exception $e) {
    error_log("Error in sales stats endpoint: " . $e->getMessage());
    ob_clean();
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
?>