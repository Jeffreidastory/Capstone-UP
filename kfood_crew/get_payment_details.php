<?php
session_start();
require_once "../connect.php";

// Set proper headers
header('Content-Type: application/json');

if (!isset($_SESSION['crew_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$orderId = $_GET['order_id'] ?? null;

if (!$orderId) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Order ID is required']);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT 
            o.id as order_id,
            o.total_products,
            o.total_price,
            o.method as payment_method,
            o.status as order_status,
            CONCAT(u.FirstName, ' ', u.LastName) as customer_name,
            p.reference_number,
            p.payment_proof,
            p.payment_status,
            p.created_at as payment_date
        FROM orders o
        LEFT JOIN payment_records p ON o.id = p.order_id
        JOIN users u ON o.user_id = u.Id
        WHERE o.id = ?
    ");
    
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment = $result->fetch_assoc();

    if ($payment) {
        $response = [
            'success' => true,
            'payment' => [
                'order_id' => $payment['order_id'],
                'customer_name' => $payment['customer_name'],
                'total_price' => $payment['total_price'],
                'total_products' => $payment['total_products'],
                'payment_method' => $payment['payment_method'],
                'order_status' => $payment['order_status'],
                'reference_number' => $payment['reference_number'] ?? null,
                'payment_proof' => $payment['payment_proof'] ? $payment['payment_proof'] : null,
                'payment_status' => $payment['payment_status'] ?? 'pending',
                'payment_date' => $payment['payment_date'] ?? null
            ]
        ];
    } else {
        $response = [
            'success' => false, 
            'message' => 'Order not found or payment details are unavailable'
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($response);

} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>