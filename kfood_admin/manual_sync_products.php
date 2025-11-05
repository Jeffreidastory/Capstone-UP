<?php
session_start();
require_once "../connect.php";
require_once "../Session.php";

// Check admin access
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id']) || ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 2)) {
    header("Location: ../loginpage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manual Sync - Kare-kare & Steak</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
        .success { color: #4CAF50; font-weight: bold; }
        .error { color: #f44336; font-weight: bold; }
        .info { background: #e3f2fd; padding: 15px; border-left: 4px solid #2196F3; margin: 15px 0; }
        pre { background: #f5f5f5; padding: 10px; border-radius: 4px; overflow-x: auto; }
        .btn { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Manual Sync: Kare-kare & Steak to Inventory</h1>
        
        <?php
        // Product IDs to sync
        $products_to_sync = [10, 11]; // Kare-kare and Steak
        
        foreach ($products_to_sync as $product_id) {
            echo "<div class='info'>";
            echo "<h3>Syncing Product ID: $product_id</h3>";
            
            // Get product data from new_products
            $query = "SELECT * FROM new_products WHERE id = $product_id";
            $result = $conn->query($query);
            $product = $result->fetch_assoc();
            
            if (!$product) {
                echo "<p class='error'>❌ Product not found in new_products table</p>";
                echo "</div>";
                continue;
            }
            
            echo "<p><strong>Product Name:</strong> " . htmlspecialchars($product['product_name']) . "</p>";
            
            // Get total stock from restocking
            $stock_query = "SELECT SUM(current_stock) as total_stock, MAX(final_price) as latest_price 
                           FROM restocking 
                           WHERE product_id = $product_id AND status = 'completed'";
            $stock_result = $conn->query($stock_query);
            $stock_data = $stock_result->fetch_assoc();
            
            $total_stock = $stock_data['total_stock'] ?? 0;
            $latest_price = $stock_data['latest_price'] ?? 0;
            $stock_status = ($total_stock <= 10) ? 'low' : 'normal';
            
            echo "<p><strong>Total Stock:</strong> $total_stock</p>";
            echo "<p><strong>Latest Price:</strong> ₱" . number_format($latest_price, 2) . "</p>";
            echo "<p><strong>Stock Status:</strong> $stock_status</p>";
            
            // Check if already in products table
            $check_query = "SELECT id FROM products WHERE id = $product_id";
            $check_result = $conn->query($check_query);
            
            if ($check_result->num_rows > 0) {
                echo "<p class='error'>⚠️ Product already exists in inventory. Updating...</p>";
                
                // Update existing
                $update_query = "UPDATE products 
                                SET stock = $total_stock, 
                                    price = $latest_price, 
                                    stock_status = '$stock_status'
                                WHERE id = $product_id";
                
                if ($conn->query($update_query)) {
                    echo "<p class='success'>✅ Successfully updated in inventory</p>";
                } else {
                    echo "<p class='error'>❌ Update failed: " . $conn->error . "</p>";
                }
            } else {
                echo "<p>Inserting new product into inventory...</p>";
                
                // Insert new - using direct SQL to avoid bind_param issues
                $insert_query = "INSERT INTO products 
                                (id, name, category_id, category, price, stock, uom, stock_status, image)
                                VALUES (
                                    $product_id,
                                    '" . $conn->real_escape_string($product['product_name']) . "',
                                    " . intval($product['category_id']) . ",
                                    '" . $conn->real_escape_string($product['category_name']) . "',
                                    $latest_price,
                                    $total_stock,
                                    '" . $conn->real_escape_string($product['unit_measurement']) . "',
                                    '$stock_status',
                                    '" . $conn->real_escape_string($product['image']) . "'
                                )";
                
                if ($conn->query($insert_query)) {
                    echo "<p class='success'>✅ Successfully inserted into inventory!</p>";
                } else {
                    echo "<p class='error'>❌ Insert failed: " . $conn->error . "</p>";
                    echo "<pre>$insert_query</pre>";
                }
            }
            
            echo "</div>";
        }
        
        // Verification
        echo "<div class='info'>";
        echo "<h3>📋 Verification: Products in Inventory</h3>";
        $verify_query = "SELECT id, name, stock, price, stock_status FROM products WHERE id IN (10, 11)";
        $verify_result = $conn->query($verify_query);
        
        if ($verify_result->num_rows > 0) {
            echo "<table style='width: 100%; border-collapse: collapse;'>";
            echo "<tr style='background: #4CAF50; color: white;'>
                    <th style='padding: 10px; text-align: left;'>ID</th>
                    <th style='padding: 10px; text-align: left;'>Name</th>
                    <th style='padding: 10px; text-align: left;'>Stock</th>
                    <th style='padding: 10px; text-align: left;'>Price</th>
                    <th style='padding: 10px; text-align: left;'>Status</th>
                  </tr>";
            
            while ($row = $verify_result->fetch_assoc()) {
                echo "<tr style='border-bottom: 1px solid #ddd;'>";
                echo "<td style='padding: 10px;'>" . $row['id'] . "</td>";
                echo "<td style='padding: 10px;'>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td style='padding: 10px;'>" . $row['stock'] . "</td>";
                echo "<td style='padding: 10px;'>₱" . number_format($row['price'], 2) . "</td>";
                echo "<td style='padding: 10px;'>" . $row['stock_status'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
            echo "<p class='success'>✅ Both products are now in inventory!</p>";
        } else {
            echo "<p class='error'>❌ Products not found in inventory</p>";
        }
        echo "</div>";
        
        $conn->close();
        ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="admin_pg.php?section=inventory" class="btn">View Inventory</a>
            <a href="admin_pg.php?section=restocking" class="btn" style="background: #2196F3;">Back to Restocking</a>
        </div>
    </div>
</body>
</html>
