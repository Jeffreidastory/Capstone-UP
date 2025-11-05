<?php
session_start();
header('Content-Type: application/json');

try {
    require_once "../connect.php";

    // Check if user is logged in and is a crew member
    if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
        throw new Exception('Unauthorized access');
    }

    // Get POST data
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['order_id']) || !isset($data['plate_number']) || !isset($data['transaction_number'])) {
        throw new Exception('Missing required fields');
    }

    $order_id = intval($data['order_id']);
    $plate_number = trim($data['plate_number']);
    $transaction_number = trim($data['transaction_number']);
    $tracking_link = isset($data['tracking_link']) ? trim($data['tracking_link']) : null;
    $driver_name = isset($data['driver_name']) ? trim($data['driver_name']) : null;
    $driver_contact = isset($data['driver_contact']) ? trim($data['driver_contact']) : null;

    // Validate required fields
    if (empty($plate_number) || empty($transaction_number)) {
        throw new Exception('Plate number and transaction number are required');
    }

    // Start transaction
    $conn->begin_transaction();

    // Insert or update delivery tracking
    $stmt = $conn->prepare("INSERT INTO delivery_tracking 
                           (order_id, plate_number, transaction_number, tracking_link, driver_name, driver_contact) 
                           VALUES (?, ?, ?, ?, ?, ?)
                           ON DUPLICATE KEY UPDATE 
                           plate_number = VALUES(plate_number),
                           transaction_number = VALUES(transaction_number),
                           tracking_link = VALUES(tracking_link),
                           driver_name = VALUES(driver_name),
                           driver_contact = VALUES(driver_contact),
                           updated_at = CURRENT_TIMESTAMP");
    
    $stmt->bind_param("isssss", $order_id, $plate_number, $transaction_number, $tracking_link, $driver_name, $driver_contact);
    
    if (!$stmt->execute()) {
        throw new Exception('Failed to save delivery tracking: ' . $stmt->error);
    }

    // Update order status to 'out for delivery'
    $updateStmt = $conn->prepare("UPDATE orders SET status = 'out for delivery' WHERE id = ?");
    $updateStmt->bind_param("i", $order_id);
    
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to update order status: ' . $updateStmt->error);
    }

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Order marked as out for delivery successfully'
    ]);

} catch (Exception $e) {
    if (isset($conn)) {
        $conn->rollback();
    }
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($updateStmt)) {
        $updateStmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>
