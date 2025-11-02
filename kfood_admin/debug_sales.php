<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

try {
    require '../connect.php';
    
    // Test database connection
    $result = [];
    $result['connection'] = 'success';
    
    // Test orders table
    $query = "DESCRIBE orders";
    $tableInfo = mysqli_query($conn, $query);
    if (!$tableInfo) {
        throw new Exception("Cannot describe orders table: " . mysqli_error($conn));
    }
    
    $result['table_structure'] = [];
    while ($row = mysqli_fetch_assoc($tableInfo)) {
        $result['table_structure'][] = $row;
    }
    
    // Test simple orders query
    $query = "SELECT COUNT(*) as count FROM orders";
    $countResult = mysqli_query($conn, $query);
    if (!$countResult) {
        throw new Exception("Cannot count orders: " . mysqli_error($conn));
    }
    
    $result['total_orders'] = mysqli_fetch_assoc($countResult)['count'];
    
    // Test completed orders
    $query = "SELECT COUNT(*) as count FROM orders WHERE status = 'completed'";
    $completedResult = mysqli_query($conn, $query);
    if (!$completedResult) {
        throw new Exception("Cannot count completed orders: " . mysqli_error($conn));
    }
    
    $result['completed_orders'] = mysqli_fetch_assoc($completedResult)['count'];
    
    // Get sample order
    $query = "SELECT * FROM orders LIMIT 1";
    $sampleResult = mysqli_query($conn, $query);
    if (!$sampleResult) {
        throw new Exception("Cannot get sample order: " . mysqli_error($conn));
    }
    
    $result['sample_order'] = mysqli_fetch_assoc($sampleResult);
    
    echo json_encode($result, JSON_PRETTY_PRINT);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
?>