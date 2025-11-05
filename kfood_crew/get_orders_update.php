<?php
session_start();
require_once "../connect.php";

header('Content-Type: application/json');

// Check if user is logged in and is a crew member
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get total order count
$count_query = "SELECT COUNT(*) as total FROM orders";
$count_result = $conn->query($count_query);
$count_row = $count_result->fetch_assoc();
$total_orders = $count_row['total'];

// Get all order IDs and their statuses
$query = "SELECT id, status FROM orders ORDER BY order_time DESC";
$result = $conn->query($query);

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = [
        'id' => $row['id'],
        'status' => $row['status']
    ];
}

echo json_encode([
    'success' => true,
    'orders' => $orders,
    'order_count' => $total_orders,
    'timestamp' => time()
]);
?>
