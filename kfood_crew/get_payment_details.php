<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

try {
    session_start();
    require_once "../connect.php";

    // Check if user is logged in and has appropriate role (crew=3 or admin=1)
    if (!isset($_SESSION['user_id']) || ($_SESSION['role_id'] != 3 && $_SESSION['role_id'] != 1)) {
        throw new Exception('Unauthorized access. Please log in again.');
    }

    // Check if order_id is provided
    if (!isset($_GET['order_id'])) {
        throw new Exception('Order ID is required');
    }

    $order_id = intval($_GET['order_id']);

    // Get order and payment details
    $query = "SELECT o.total_price, o.id as order_id, o.method,
                    pr.reference_number,
                    pr.payment_proof,
                    pr.payment_status,
                    pr.id as payment_id,
                    pr.`e-wallet` as e_wallet
             FROM orders o
             INNER JOIN payment_records pr ON pr.order_id = ?
             WHERE o.id = ?
             LIMIT 1";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception($conn->error);
    }

    // Bind the order_id twice - once for join and once for where clause
    $stmt->bind_param("ii", $order_id, $order_id);

    // Debug log
    error_log("Searching for order_id: " . $order_id);

    // Execute query
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Try direct query to check if payment record exists
        $stmt2 = $conn->prepare("SELECT * FROM payment_records WHERE order_id = ?");
        $stmt2->bind_param("i", $order_id);
        $stmt2->execute();
        $debug_result = $stmt2->get_result();
        
        if ($debug_result->num_rows > 0) {
            $debug_row = $debug_result->fetch_assoc();
            throw new Exception('Debug info - Found in payment_records: ' . json_encode($debug_row));
        } else {
            throw new Exception('Payment details not found for order ID: ' . $order_id);
        }
    }

    if ($result->num_rows === 0) {
        throw new Exception('Payment details not found');
    }

    $row = $result->fetch_assoc();
    
    // Process the screenshot URL - use path relative to the document root
    $screenshot_url = '';
    if (!empty($row['payment_proof'])) {
        // Always construct the path relative to kfood_crew folder
        $filename = basename($row['payment_proof']); // Get just the filename
        $screenshot_url = '../uploaded_img/payment_proofs/' . $filename;
    }

    // Return the response
    echo json_encode([
        'success' => true,
        'order_id' => $row['order_id'],
        'reference_number' => $row['reference_number'],
        'screenshot_url' => $screenshot_url,
        'payment_status' => $row['payment_status'],
        'total_amount' => $row['total_price'],
        'debug_info' => [
            'has_proof' => !empty($row['payment_proof']),
            'proof_value' => $row['payment_proof'],
            'ref_number' => $row['reference_number']
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}