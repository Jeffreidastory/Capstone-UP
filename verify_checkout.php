<?php
session_start();
require_once 'connect.php';

header('Content-Type: application/json');

try {
    // Get JSON data from the request
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data || !isset($data['items']) || empty($data['items'])) {
        throw new Exception('No items provided for checkout');
    }

    // Verify each item's availability and price
    foreach ($data['items'] as $item) {
        if (!isset($item['id']) || !isset($item['quantity'])) {
            throw new Exception('Invalid item data');
        }

        // Check if product exists and is in stock
        $stmt = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id = ? AND stock > 0");
        $stmt->bind_param("i", $item['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        if (!$product) {
            throw new Exception("Product {$item['id']} is not available");
        }

        if ($product['stock'] < $item['quantity']) {
            throw new Exception("Not enough stock for {$product['name']}");
        }

        // Verify price matches (optional, depending on your business logic)
        if (abs($product['price'] - $item['price']) > 0.01) { // Using 0.01 to handle floating point comparison
            throw new Exception("Price mismatch for {$product['name']}");
        }
    }

    // If we get here, all verifications passed
    echo json_encode([
        'success' => true,
        'message' => 'All items verified successfully'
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