<?php
session_start();
include "../connect.php";

// Check if user is logged in and is a crew member
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get the POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['order_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Order ID is required']);
    exit();
}

$orderId = intval($data['order_id']);
$action = isset($data['status']) ? $data['status'] : 'verified';

// Start transaction
$conn->begin_transaction();

try {
    if ($action === 'verified') {
        // Check current order status first
        $checkStmt = $conn->prepare("SELECT o.status, o.method, pr.payment_status 
                                     FROM orders o
                                     LEFT JOIN payment_records pr ON pr.order_id = o.id
                                     WHERE o.id = ?");
        $checkStmt->bind_param("i", $orderId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        $currentStatus = $checkResult->fetch_assoc();
        
        if (!$currentStatus) {
            throw new Exception('Order not found');
        }
        
        // Update payment status in payment_records
        $updatePayment = $conn->prepare("UPDATE payment_records SET payment_status = 'verified' WHERE order_id = ?");
        $updatePayment->bind_param("i", $orderId);
        if (!$updatePayment->execute()) {
            throw new Exception('Failed to update payment status: ' . $updatePayment->error);
        }

        // Update order status to preparing
        $updateOrder = $conn->prepare("UPDATE orders SET status = 'preparing' WHERE id = ?");
        $updateOrder->bind_param("i", $orderId);
        if (!$updateOrder->execute()) {
            throw new Exception('Failed to update order status: ' . $updateOrder->error);
        }

        // Get customer ID and order details
        $stmt = $conn->prepare("SELECT o.user_id, o.total_price, u.FirstName 
                              FROM orders o 
                              JOIN users u ON o.user_id = u.Id 
                              WHERE o.id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        $orderDetails = $result->fetch_assoc();

        // Commit the transaction
        $conn->commit();
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true, 
            'message' => 'Payment verified and order status updated',
            'redirect_url' => '../order_confirmation.php?order_id=' . $orderId
        ]);
    } else if ($action === 'rejected') {
        // First check if payment record exists
        $checkPayment = $conn->prepare("SELECT id, payment_status FROM payment_records WHERE order_id = ?");
        $checkPayment->bind_param("i", $orderId);
        $checkPayment->execute();
        $paymentResult = $checkPayment->get_result();
        
        if ($paymentResult->num_rows === 0) {
            throw new Exception('Payment record not found for this order');
        }
        
        $paymentRecord = $paymentResult->fetch_assoc();
        error_log("Order $orderId - Current payment status: " . $paymentRecord['payment_status']);
        
        // Update payment status to rejected
        $updatePayment = $conn->prepare("UPDATE payment_records SET payment_status = 'rejected' WHERE order_id = ?");
        $updatePayment->bind_param("i", $orderId);
        if (!$updatePayment->execute()) {
            throw new Exception('Failed to update payment status: ' . $updatePayment->error);
        }
        
        $affectedRows = $updatePayment->affected_rows;
        error_log("Order $orderId - Payment update affected rows: $affectedRows");

        // Update order status to cancelled
        $updateOrder = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
        $updateOrder->bind_param("i", $orderId);
        if (!$updateOrder->execute()) {
            throw new Exception('Failed to update order status: ' . $updateOrder->error);
        }

        // Get customer details for notification
        $stmt = $conn->prepare("SELECT o.user_id, u.FirstName 
                              FROM orders o 
                              JOIN users u ON o.user_id = u.Id 
                              WHERE o.id = ?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        $orderDetails = $result->fetch_assoc();

        // Commit the transaction
        $conn->commit();
        
        error_log("Order $orderId - Payment rejected successfully");
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true, 
            'message' => 'Payment rejected and order cancelled',
            'debug' => [
                'payment_record_id' => $paymentRecord['id'],
                'affected_rows' => $affectedRows
            ]
        ]);
    }
} catch (Exception $e) {
    $conn->rollback();
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$conn->close();
?>