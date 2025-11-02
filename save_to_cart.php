<?php
session_start();
require_once 'connect.php';

header('Content-Type: application/json');

try {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Please login first');
    }

    // Get the item data from POST
    if (!isset($_POST['item'])) {
        throw new Exception('No item data provided');
    }

    $item = json_decode($_POST['item'], true);
    if (!$item) {
        throw new Exception('Invalid item data');
    }

    // Validate item data
    if (!isset($item['id']) || !isset($item['quantity'])) {
        throw new Exception('Invalid item format');
    }

    // Check if product exists and has enough stock
    $stmt = $conn->prepare("SELECT id, stock FROM products WHERE id = ? AND stock >= ?");
    $stmt->bind_param("ii", $item['id'], $item['quantity']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception('Product not available or insufficient stock');
    }

    // Initialize or clear the cart for this item
    $_SESSION['cart'] = [$item];
    $_SESSION['selected_items'] = [$item['id']];

    echo json_encode([
        'success' => true,
        'message' => 'Item added to cart successfully'
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>