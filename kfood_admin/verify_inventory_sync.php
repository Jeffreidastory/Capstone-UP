<?php
require_once "../connect.php";
session_start();

// Check admin access
if (!isset($_SESSION['role_id']) || ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 2)) {
    die("Unauthorized access");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Sync Verification</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1200px;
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
        h2 {
            color: #666;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .status-normal {
            color: #4CAF50;
            font-weight: bold;
        }
        .status-low {
            color: #ff9800;
            font-weight: bold;
        }
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .card {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
        }
        .card h3 {
            margin-top: 0;
            color: #4CAF50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Inventory Sync Verification</h1>
        <p>This page helps verify that restocking data is correctly syncing to the inventory (products table).</p>

        <?php
        // Get all products from new_products
        $new_products_query = "SELECT id, product_name FROM new_products ORDER BY id";
        $new_products_result = $conn->query($new_products_query);
        $total_products = $new_products_result->num_rows;

        // Get products that have been restocked
        $restocked_query = "SELECT DISTINCT product_id FROM restocking";
        $restocked_result = $conn->query($restocked_query);
        $restocked_count = $restocked_result->num_rows;

        // Get products in inventory
        $inventory_query = "SELECT COUNT(*) as count FROM products";
        $inventory_result = $conn->query($inventory_query);
        $inventory_count = $inventory_result->fetch_assoc()['count'];
        ?>

        <div class="alert alert-info">
            <strong>Summary:</strong><br>
            📦 Total Products in new_products: <?php echo $total_products; ?><br>
            ♻️ Products with Restock Records: <?php echo $restocked_count; ?><br>
            📊 Products in Inventory (products table): <?php echo $inventory_count; ?>
        </div>

        <h2>📋 Detailed Product Comparison</h2>
        <table>
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Restocked?</th>
                    <th>In Inventory?</th>
                    <th>Total Stock (Restocking)</th>
                    <th>Stock (Inventory)</th>
                    <th>Latest Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $new_products_result->data_seek(0);
                while ($product = $new_products_result->fetch_assoc()) {
                    $product_id = $product['id'];
                    $product_name = $product['product_name'];

                    // Check if restocked
                    $restock_check = $conn->query("SELECT 
                        SUM(current_stock) as total_stock,
                        MAX(final_price) as latest_price
                        FROM restocking 
                        WHERE product_id = $product_id 
                        AND status = 'completed'");
                    
                    $has_restock = false;
                    $restock_total = 0;
                    $latest_price = 0;
                    
                    if ($restock_check && $restock_data = $restock_check->fetch_assoc()) {
                        $has_restock = ($restock_data['total_stock'] ?? 0) > 0;
                        $restock_total = $restock_data['total_stock'] ?? 0;
                        $latest_price = $restock_data['latest_price'] ?? 0;
                    }

                    // Check if in inventory
                    $inventory_check = $conn->query("SELECT stock, price, stock_status 
                        FROM products 
                        WHERE id = $product_id");
                    
                    $in_inventory = false;
                    $inventory_stock = 0;
                    $inventory_price = 0;
                    $stock_status = 'N/A';
                    
                    if ($inventory_check && $inventory_data = $inventory_check->fetch_assoc()) {
                        $in_inventory = true;
                        $inventory_stock = $inventory_data['stock'] ?? 0;
                        $inventory_price = $inventory_data['price'] ?? 0;
                        $stock_status = $inventory_data['stock_status'] ?? 'N/A';
                    }

                    // Determine status
                    $status = 'N/A';
                    $status_class = '';
                    if ($has_restock && $in_inventory) {
                        if ($restock_total == $inventory_stock) {
                            $status = '✅ Synced';
                            $status_class = 'status-normal';
                        } else {
                            $status = '⚠️ Mismatch';
                            $status_class = 'status-low';
                        }
                    } elseif ($has_restock && !$in_inventory) {
                        $status = '❌ Not in Inventory';
                        $status_class = 'status-low';
                    } elseif (!$has_restock) {
                        $status = '📦 No Restock Yet';
                    }

                    echo "<tr>";
                    echo "<td>$product_id</td>";
                    echo "<td>$product_name</td>";
                    echo "<td>" . ($has_restock ? '✅ Yes' : '❌ No') . "</td>";
                    echo "<td>" . ($in_inventory ? '✅ Yes' : '❌ No') . "</td>";
                    echo "<td>$restock_total</td>";
                    echo "<td>$inventory_stock</td>";
                    echo "<td>₱" . number_format($latest_price, 2) . " / ₱" . number_format($inventory_price, 2) . "</td>";
                    echo "<td class='$status_class'>$status</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <h2>🔧 Recent Restock Records</h2>
        <?php
        $recent_restocks = $conn->query("
            SELECT r.*, np.product_name 
            FROM restocking r
            LEFT JOIN new_products np ON r.product_id = np.id
            ORDER BY r.restock_date DESC 
            LIMIT 10
        ");
        ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Cost/Unit</th>
                    <th>Final Price</th>
                    <th>Expiration</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($restock = $recent_restocks->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('Y-m-d H:i', strtotime($restock['restock_date'])); ?></td>
                    <td><?php echo htmlspecialchars($restock['product_name'] ?? 'N/A'); ?></td>
                    <td><?php echo $restock['restock_quantity']; ?></td>
                    <td>₱<?php echo number_format($restock['cost_per_unit'], 2); ?></td>
                    <td>₱<?php echo number_format($restock['final_price'], 2); ?></td>
                    <td><?php echo $restock['expiration_date']; ?></td>
                    <td><?php echo isset($restock['status']) ? htmlspecialchars($restock['status']) : '<span style="color: orange;">Not Set</span>'; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="alert alert-success">
            <strong>✅ What to Check:</strong><br>
            1. Products with restock records should appear in inventory<br>
            2. Total stock in restocking should match stock in inventory<br>
            3. Latest price should be reflected in inventory<br>
            4. All restock records should have status = 'completed'
        </div>

        <p style="text-align: center; margin-top: 30px;">
            <a href="admin_pg.php" style="padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;">← Back to Admin Panel</a>
        </p>
    </div>
</body>
</html>
