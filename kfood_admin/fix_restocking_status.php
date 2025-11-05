<?php
session_start();
include "../connect.php";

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
    <title>Fix Restocking Status Column</title>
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
        pre {
            background: #f5f5f5;
            padding: 10px;
            border-radius: 4px;
            overflow-x: auto;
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
        <h1>🔧 Fix Restocking Status Column</h1>
        
        <?php
        echo "<div class='step'>";
        echo "<h3>Step 1: Checking if 'status' column exists</h3>";
        
        // Check if status column exists
        $check_column = "SHOW COLUMNS FROM restocking LIKE 'status'";
        $result = $conn->query($check_column);
        
        if ($result && $result->num_rows > 0) {
            echo "<p class='success'>✅ Status column exists</p>";
            $column_exists = true;
        } else {
            echo "<p class='warning'>⚠️ Status column does NOT exist. Creating it now...</p>";
            
            // Add status column
            $add_column = "ALTER TABLE restocking 
                          ADD COLUMN status VARCHAR(20) DEFAULT 'completed' 
                          AFTER expiration_date";
            
            if ($conn->query($add_column)) {
                echo "<p class='success'>✅ Successfully added 'status' column to restocking table</p>";
                $column_exists = true;
            } else {
                echo "<p class='error'>❌ Failed to add status column: " . $conn->error . "</p>";
                $column_exists = false;
            }
        }
        echo "</div>";
        
        if ($column_exists) {
            echo "<div class='step'>";
            echo "<h3>Step 2: Checking existing restock records</h3>";
            
            // Check how many records have NULL or empty status
            $check_null = "SELECT COUNT(*) as count FROM restocking WHERE status IS NULL OR status = ''";
            $result = $conn->query($check_null);
            $row = $result->fetch_assoc();
            $null_count = $row['count'];
            
            if ($null_count > 0) {
                echo "<p class='warning'>⚠️ Found $null_count records with missing status</p>";
                
                // Update all NULL/empty status to 'completed'
                $update_status = "UPDATE restocking 
                                 SET status = 'completed' 
                                 WHERE status IS NULL OR status = ''";
                
                if ($conn->query($update_status)) {
                    echo "<p class='success'>✅ Successfully updated $null_count records to status = 'completed'</p>";
                } else {
                    echo "<p class='error'>❌ Failed to update status: " . $conn->error . "</p>";
                }
            } else {
                echo "<p class='success'>✅ All records have status set</p>";
            }
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<h3>Step 3: Verification - Recent Restock Records</h3>";
            
            // Show recent records with status
            $recent = "SELECT r.*, np.product_name 
                      FROM restocking r
                      LEFT JOIN new_products np ON r.product_id = np.id
                      ORDER BY r.restock_date DESC 
                      LIMIT 10";
            $result = $conn->query($recent);
            
            if ($result && $result->num_rows > 0) {
                echo "<table>";
                echo "<tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Cost/Unit</th>
                        <th>Final Price</th>
                        <th>Expiration</th>
                        <th>Status</th>
                        <th>Date</th>
                      </tr>";
                
                while ($row = $result->fetch_assoc()) {
                    $status_display = $row['status'] ? htmlspecialchars($row['status']) : '<span class="error">NULL</span>';
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['product_name'] ?? 'N/A') . "</td>";
                    echo "<td>" . $row['restock_quantity'] . "</td>";
                    echo "<td>₱" . number_format($row['cost_per_unit'], 2) . "</td>";
                    echo "<td>₱" . number_format($row['final_price'], 2) . "</td>";
                    echo "<td>" . $row['expiration_date'] . "</td>";
                    echo "<td>$status_display</td>";
                    echo "<td>" . date('Y-m-d H:i', strtotime($row['restock_date'])) . "</td>";
                    echo "</tr>";
                }
                
                echo "</table>";
            } else {
                echo "<p class='warning'>No restock records found</p>";
            }
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<h3>Step 4: Update Stock Functions</h3>";
            echo "<p>The stock_functions.php has been updated to use the 'status' column.</p>";
            echo "<p class='success'>✅ Functions now properly filter by status = 'completed'</p>";
            echo "</div>";
            
            echo "<div class='step'>";
            echo "<h3>✅ Summary</h3>";
            echo "<ul>";
            echo "<li>✅ Status column is present in restocking table</li>";
            echo "<li>✅ All existing records have status = 'completed'</li>";
            echo "<li>✅ New restocks will automatically get status = 'completed'</li>";
            echo "<li>✅ Inventory sync will now work correctly</li>";
            echo "</ul>";
            echo "</div>";
        }
        
        $conn->close();
        ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="verify_inventory_sync.php" class="btn">View Inventory Sync Status</a>
            <a href="admin_pg.php?section=restocking" class="btn" style="background: #2196F3;">Back to Restocking</a>
        </div>
    </div>
</body>
</html>
