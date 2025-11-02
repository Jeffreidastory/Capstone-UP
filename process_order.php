<?php
include "connect.php"; // Database connection
include "includes/deduct_stock.php"; // Include stock management functions

// Decode the incoming JSON data
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data)) {
    try {
        $conn->begin_transaction();

        $name = mysqli_real_escape_string($conn, $data['name']);
        $address = mysqli_real_escape_string($conn, $data['address']);
        $method = mysqli_real_escape_string($conn, $data['method']);
        $totalProducts = intval($data['totalProducts']);
        $totalPrice = floatval($data['totalPrice']);
        $cartItems = $data['cartItems']; // Ensure this is an array

        // Check stock availability for all items first
        foreach ($cartItems as $item) {
            $productName = mysqli_real_escape_string($conn, $item['name']);
            $quantity = intval($item['quantity']);
            
            // Get product ID
            $stmt = $conn->prepare("SELECT id FROM new_products WHERE name = ?");
            $stmt->bind_param("s", $productName);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            
            if (!$product || !checkStockAvailability($conn, $product['id'], $quantity)) {
                throw new Exception("Insufficient stock for product: " . $productName);
            }
        }

        // Insert order into the `orders` table
        $stmt = $conn->prepare("INSERT INTO orders (name, address, method, total_products, total_price, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("sssdd", $name, $address, $method, $totalProducts, $totalPrice);

        if ($stmt->execute()) {
            $orderId = $stmt->insert_id; // Get the inserted order ID

            // Insert each cart item into the `order_items` table and deduct stock
            $stmtItems = $conn->prepare("INSERT INTO order_items (order_id, product_name, quantity, price) VALUES (?, ?, ?, ?)");

            foreach ($cartItems as $item) {
                $productName = mysqli_real_escape_string($conn, $item['name']);
                $quantity = intval($item['quantity']);
                $price = floatval($item['price']);

                // Get product ID
                $stmt = $conn->prepare("SELECT id FROM new_products WHERE name = ?");
                $stmt->bind_param("s", $productName);
                $stmt->execute();
                $result = $stmt->get_result();
                $product = $result->fetch_assoc();

                // Deduct stock
                deductStockFromOrder($conn, $product['id'], $quantity);

                // Insert order item
                $stmtItems->bind_param("isid", $orderId, $productName, $quantity, $price);
                $stmtItems->execute();
            }
            $stmtItems->close();
            
            // Commit the transaction
            $conn->commit();
            echo json_encode(["success" => true, "order_id" => $orderId]);
        } else {
            throw new Exception("Failed to create order");
        }
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid input"]);
}

$conn->close();
?>

        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "error" => "Invalid input"]);
}
?>