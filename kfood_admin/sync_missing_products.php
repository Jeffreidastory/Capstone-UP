<?php
session_start();
require_once "../connect.php";
require_once "../Session.php";
require_once "../includes/stock_functions.php";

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sync Missing Products to Inventory</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        .step {
            margin: 20px 0;
            padding: 15px;
            background: #f9f9f9;
            border-left: 4px solid #4CAF50;
            border-radius: 4px;
        }
        .success {
            color: #4CAF50;
            font-weight: bold;
        }
        .error {
            color: #f44336;
            font-weight: bold;
        }
        .warning {
            color: #ff9800;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 Sync Missing Products to Inventory</h1>
        
        <?php
        echo "<div class='step'>";
        echo "<h3>Step 1: Finding products with restock records but not in inventory</h3>";
        
        // Find products that have restock records but are not in products table
        $find_missing = "
            SELECT DISTINCT r.product_id, np.product_name, 
                   SUM(r.current_stock) as total_stock
            FROM restocking r
            LEFT JOIN new_products np ON r.product_id = np.id
            LEFT JOIN products p ON r.product_id = p.id
            WHERE p.id IS NULL 
            AND r.status = 'completed'
            AND np.id IS NOT NULL
            GROUP BY r.product_id, np.product_name
        ";
        
        $result = $conn->query($find_missing);
        $missing_products = [];
        
        if ($result && $result->num_rows > 0) {
            echo "<p class='warning'>⚠️ Found " . $result->num_rows . " products with restock records but missing from inventory:</p>";
            echo "<table>";
            echo "<tr><th>Product ID</th><th>Product Name</th><th>Total Stock</th></tr>";
            
            while ($row = $result->fetch_assoc()) {
                $missing_products[] = $row;
                echo "<tr>";
                echo "<td>" . $row['product_id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                echo "<td>" . $row['total_stock'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='success'>✅ All products with restock records are in inventory</p>";
        }
        echo "</div>";
        
        if (!empty($missing_products)) {
            echo "<div class='step'>";
            echo "<h3>Step 2: Syncing missing products to inventory</h3>";
            
            $success_count = 0;
            $error_count = 0;
            
            foreach ($missing_products as $product) {
                $product_id = $product['product_id'];
                $product_name = htmlspecialchars($product['product_name']);
                
                try {
                    // Call the sync function
                    syncProductInventory($conn, $product_id);
                    echo "<p class='success'>✅ Successfully synced: $product_name (ID: $product_id)</p>";
                    $success_count++;
                } catch (Exception $e) {
                    echo "<p class='error'>❌ Failed to sync $product_name (ID: $product_id): " . $e->getMessage() . "</p>";
                    $error_count++;
                }
            }
            
            echo "<div style='margin-top: 20px; padding: 15px; background: #e8f5e9; border-radius: 5px;'>";
            echo "<strong>Summary:</strong><br>";
            echo "✅ Successfully synced: $success_count products<br>";
            if ($error_count > 0) {
                echo "❌ Failed: $error_count products<br>";
            }
            echo "</div>";
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<h3>Step 3: Verification - Checking inventory now</h3>";
            
            // Verify the products are now in inventory
            $verify_query = "
                SELECT p.id, p.name, p.stock, p.price, p.stock_status,
                       (SELECT SUM(current_stock) FROM restocking WHERE product_id = p.id AND status = 'completed') as restock_total
                FROM products p
                WHERE p.id IN (" . implode(',', array_column($missing_products, 'product_id')) . ")
            ";
            
            $verify_result = $conn->query($verify_query);
            
            if ($verify_result && $verify_result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Stock (Inventory)</th><th>Stock (Restocking)</th><th>Price</th><th>Status</th></tr>";
                
                while ($row = $verify_result->fetch_assoc()) {
                    $match = ($row['stock'] == $row['restock_total']) ? '✅' : '⚠️';
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . $row['stock'] . "</td>";
                    echo "<td>" . $row['restock_total'] . " $match</td>";
                    echo "<td>₱" . number_format($row['price'], 2) . "</td>";
                    echo "<td>" . $row['stock_status'] . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            echo "</div>";
        }
        
        echo "<div class='step'>";
        echo "<h3>✅ Final Check: All Products Status</h3>";
        
        // Show all products from new_products and their inventory status
        $all_products = "
            SELECT np.id, np.product_name,
                   (SELECT SUM(current_stock) FROM restocking WHERE product_id = np.id AND status = 'completed') as restock_total,
                   p.stock as inventory_stock,
                   p.price as inventory_price,
                   CASE 
                       WHEN p.id IS NULL THEN 'Not in Inventory'
                       WHEN p.stock = (SELECT SUM(current_stock) FROM restocking WHERE product_id = np.id AND status = 'completed') THEN 'Synced'
                       ELSE 'Mismatch'
                   END as sync_status
            FROM new_products np
            LEFT JOIN products p ON np.id = p.id
            ORDER BY np.id
        ";
        
        $all_result = $conn->query($all_products);
        
        if ($all_result && $all_result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Product Name</th><th>Restock Total</th><th>Inventory Stock</th><th>Status</th></tr>";
            
            while ($row = $all_result->fetch_assoc()) {
                $status_class = '';
                if ($row['sync_status'] == 'Synced') {
                    $status_class = 'success';
                } elseif ($row['sync_status'] == 'Not in Inventory') {
                    $status_class = 'error';
                } else {
                    $status_class = 'warning';
                }
                
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['product_name']) . "</td>";
                echo "<td>" . ($row['restock_total'] ?? 0) . "</td>";
                echo "<td>" . ($row['inventory_stock'] ?? 0) . "</td>";
                echo "<td class='$status_class'>" . $row['sync_status'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        echo "</div>";
        
        $conn->close();
        ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="admin_pg.php?section=inventory" class="btn">View Inventory</a>
            <a href="verify_inventory_sync.php" class="btn" style="background: #2196F3;">View Detailed Report</a>
        </div>
    </div>
</body>
</html>
