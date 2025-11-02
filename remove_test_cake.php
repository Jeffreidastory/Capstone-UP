<?php
require_once 'connect.php';

try {
    $conn->begin_transaction();
    
    // Delete from products table
    $delete1 = $conn->prepare("DELETE FROM products WHERE name = ?");
    $name = 'Test Cake';
    $delete1->bind_param("s", $name);
    $delete1->execute();
    
    // Get product ID from new_products
    $stmt = $conn->prepare("SELECT id FROM new_products WHERE product_name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if ($product) {
        // Delete from restocking table
        $delete2 = $conn->prepare("DELETE FROM restocking WHERE product_id = ?");
        $delete2->bind_param("i", $product['id']);
        $delete2->execute();
        
        // Delete from new_products table
        $delete3 = $conn->prepare("DELETE FROM new_products WHERE id = ?");
        $delete3->bind_param("i", $product['id']);
        $delete3->execute();
    }
    
    $conn->commit();
    echo "Successfully removed Test Cake from all tables\n";
    
} catch (Exception $e) {
    if ($conn) {
        $conn->rollback();
    }
    echo "Error: " . $e->getMessage() . "\n";
} finally {
    if ($conn) {
        $conn->close();
    }
}
?>