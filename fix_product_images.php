<?php
require_once 'connect.php';

try {
    $conn->begin_transaction();

    // Update image paths for the products
    $updates = [
        ['name' => 'Atchara', 'image' => 'atchara.jpg'],
        ['name' => 'Ice Cream', 'image' => 'ice_cream.jpg'],
        ['name' => 'Lasagna', 'image' => 'lasagna.jpg'],
        ['name' => 'Musubi', 'image' => 'musubi.jpg'],
        ['name' => 'Nachos', 'image' => 'nachos.jpg'],
        ['name' => 'Pancit', 'image' => 'pancit.jpg'],
        ['name' => 'Pastil', 'image' => 'pastil.jpg'],
        ['name' => 'Samyang', 'image' => 'samyang.jpg'],
        ['name' => 'Sushi', 'image' => 'sushi.jpg']
    ];

    $update_stmt = $conn->prepare("UPDATE products SET image = ? WHERE name = ?");

    foreach ($updates as $product) {
        $update_stmt->bind_param("ss", $product['image'], $product['name']);
        if (!$update_stmt->execute()) {
            throw new Exception("Error updating image for {$product['name']}: " . $update_stmt->error);
        }
    }

    $conn->commit();
    echo json_encode([
        'success' => true,
        'message' => 'Product images updated successfully'
    ]);

} catch (Exception $e) {
    if ($conn && $conn->ping()) {
        $conn->rollback();
    }
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($update_stmt)) {
        $update_stmt->close();
    }
    if ($conn && $conn->ping()) {
        $conn->close();
    }
}
?>