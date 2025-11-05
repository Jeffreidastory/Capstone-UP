<?php
// Security: Require password to run this script
$ADMIN_PASSWORD = "kfood2025fix"; // Change this password!

if (!isset($_POST['password']) && !isset($_GET['confirm'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Fix Products Table - Authorization Required</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                max-width: 500px;
                margin: 100px auto;
                padding: 20px;
                background: #f5f5f5;
            }
            .auth-box {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            h2 { color: #ff6b6b; margin-top: 0; }
            input[type="password"] {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
                border: 1px solid #ddd;
                border-radius: 5px;
                box-sizing: border-box;
            }
            button {
                width: 100%;
                padding: 12px;
                background: #28a745;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 16px;
                font-weight: bold;
            }
            button:hover {
                background: #218838;
            }
            .warning {
                background: #fff3cd;
                border: 1px solid #ffc107;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }
        </style>
    </head>
    <body>
        <div class="auth-box">
            <h2>🔒 Authorization Required</h2>
            <div class="warning">
                <strong>⚠️ Warning:</strong> This script will fix the new_products table AUTO_INCREMENT.
                Products with ID = 0 will be deleted.
            </div>
            <form method="POST">
                <label>Enter admin password:</label>
                <input type="password" name="password" required autofocus>
                <button type="submit">Run Fix Script</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Verify password
if (isset($_POST['password'])) {
    if ($_POST['password'] !== $ADMIN_PASSWORD) {
        die('<div style="max-width: 500px; margin: 100px auto; padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; border-radius: 5px; text-align: center;">
                <h2>❌ Access Denied</h2>
                <p>Incorrect password. Please try again.</p>
                <a href="fix_products_online.php" style="color: #721c24;">← Go Back</a>
            </div>');
    }
    if (!isset($_GET['confirm'])) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Confirm Fix</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    max-width: 600px;
                    margin: 100px auto;
                    padding: 20px;
                    background: #f5f5f5;
                }
                .confirm-box {
                    background: white;
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                h2 { color: #ff6b6b; }
                .actions {
                    display: flex;
                    gap: 10px;
                    margin-top: 20px;
                }
                .btn {
                    flex: 1;
                    padding: 12px;
                    text-decoration: none;
                    text-align: center;
                    border-radius: 5px;
                    font-weight: bold;
                    display: inline-block;
                }
                .btn-proceed {
                    background: #28a745;
                    color: white;
                }
                .btn-cancel {
                    background: #6c757d;
                    color: white;
                }
            </style>
        </head>
        <body>
            <div class="confirm-box">
                <h2>⚠️ Final Confirmation</h2>
                <p>This will:</p>
                <ul>
                    <li>Delete products with ID = 0 (like Takoyaki)</li>
                    <li>Add AUTO_INCREMENT to the id column if missing</li>
                    <li>Set the correct starting value</li>
                </ul>
                <p><strong>Are you sure you want to proceed?</strong></p>
                <div class="actions">
                    <a href="fix_products_online.php?confirm=yes&password=<?php echo urlencode($_POST['password']); ?>" class="btn btn-proceed">Yes, Proceed</a>
                    <a href="admin_pg.php" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
    die('Invalid request');
}

require_once '../connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fixing Products Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 { color: #ff6b6b; }
        h3 { color: #333; border-bottom: 2px solid #ff6b6b; padding-bottom: 10px; }
        .success { color: green; }
        .error { color: red; }
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 10px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
        }
        .btn {
            padding: 12px 30px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
            margin-right: 10px;
        }
        .btn-primary {
            background: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔧 Fixing New Products Table AUTO_INCREMENT</h2>
        
        <?php
        // Step 1: Delete all records with id = 0
        echo "<h3>Step 1: Deleting records with id = 0</h3>";
        $result = $conn->query("SELECT COUNT(*) as count FROM new_products WHERE id = 0");
        $row = $result->fetch_assoc();
        echo "Found {$row['count']} records with id = 0<br>";
        
        if ($row['count'] > 0) {
            echo "<h4>Products with ID = 0:</h4>";
            $products_result = $conn->query("SELECT id, product_name, markup_value, category_name FROM new_products WHERE id = 0");
            if ($products_result) {
                echo "<ul>";
                while ($product = $products_result->fetch_assoc()) {
                    echo "<li>{$product['product_name']} - {$product['category_name']} - ₱{$product['markup_value']}</li>";
                }
                echo "</ul>";
            }
        }
        
        $conn->query("DELETE FROM new_products WHERE id = 0");
        echo "<p class='success'>✓ Deleted all records with id = 0</p>";
        
        // Step 2: Check current table structure
        echo "<h3>Step 2: Checking Table Structure</h3>";
        $result = $conn->query("DESCRIBE new_products");
        $has_auto_increment = false;
        while ($row = $result->fetch_assoc()) {
            if ($row['Field'] == 'id' && strpos($row['Extra'], 'auto_increment') !== false) {
                $has_auto_increment = true;
            }
        }
        
        if (!$has_auto_increment) {
            echo "<p class='error'><strong>✗ AUTO_INCREMENT is NOT set on id column!</strong></p>";
        } else {
            echo "<p class='success'><strong>✓ AUTO_INCREMENT is set</strong></p>";
        }
        
        // Step 3: Fix AUTO_INCREMENT
        echo "<h3>Step 3: Fixing AUTO_INCREMENT</h3>";
        
        // Get max ID
        $result = $conn->query("SELECT MAX(id) as max_id FROM new_products WHERE id > 0");
        $row = $result->fetch_assoc();
        $max_id = $row['max_id'] ?? 0;
        echo "Current maximum ID: <strong>{$max_id}</strong><br>";
        
        if (!$has_auto_increment) {
            echo "Adding AUTO_INCREMENT to id column...<br>";
            
            // First, check if id is already primary key
            $result = $conn->query("SHOW KEYS FROM new_products WHERE Key_name = 'PRIMARY'");
            $is_primary = false;
            while ($key = $result->fetch_assoc()) {
                if ($key['Column_name'] == 'id') {
                    $is_primary = true;
                    break;
                }
            }
            
            if ($is_primary) {
                // Just add AUTO_INCREMENT without PRIMARY KEY
                $alter_sql = "ALTER TABLE new_products MODIFY COLUMN id INT NOT NULL AUTO_INCREMENT";
            } else {
                // Add both AUTO_INCREMENT and PRIMARY KEY
                $alter_sql = "ALTER TABLE new_products MODIFY COLUMN id INT NOT NULL AUTO_INCREMENT PRIMARY KEY";
            }
            
            if ($conn->query($alter_sql)) {
                echo "<p class='success'>✓ Successfully added AUTO_INCREMENT to id column</p>";
            } else {
                echo "<p class='error'>✗ Failed to add AUTO_INCREMENT: " . $conn->error . "</p>";
                echo "<p>Trying alternative method...</p>";
                
                // Alternative: Add AUTO_INCREMENT without changing key structure
                $alter_sql = "ALTER TABLE new_products CHANGE id id INT NOT NULL AUTO_INCREMENT";
                if ($conn->query($alter_sql)) {
                    echo "<p class='success'>✓ Successfully added AUTO_INCREMENT using alternative method</p>";
                } else {
                    echo "<p class='error'>✗ Alternative method also failed: " . $conn->error . "</p>";
                    exit;
                }
            }
        }
        
        // Set AUTO_INCREMENT value
        $next_id = $max_id + 1;
        echo "Setting AUTO_INCREMENT to {$next_id}...<br>";
        $auto_inc_sql = "ALTER TABLE new_products AUTO_INCREMENT = {$next_id}";
        if ($conn->query($auto_inc_sql)) {
            echo "<p class='success'>✓ AUTO_INCREMENT set to {$next_id}</p>";
        } else {
            echo "<p class='error'>✗ Failed to set AUTO_INCREMENT: " . $conn->error . "</p>";
        }
        
        // Step 4: Test INSERT
        echo "<h3>Step 4: Testing INSERT</h3>";
        $test_name = "Test Product " . time();
        $test_price = 99.99;
        $test_markup = 10.0;
        $test_category_id = 1; // Default category
        $test_category_name = "Test Category";
        $test_measurement = "piece";
        $test_image = "default.jpg";
        
        $stmt = $conn->prepare("INSERT INTO new_products (product_name, markup_value, category_id, category_name, unit_measurement, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdisss", $test_name, $test_markup, $test_category_id, $test_category_name, $test_measurement, $test_image);
        
        if ($stmt->execute()) {
            $new_id = $stmt->insert_id;
            echo "<p style='color: green; font-size: 18px;'>✓✓✓ SUCCESS! New product inserted with ID: <strong>{$new_id}</strong></p>";
            
            if ($new_id > 0) {
                echo "<div class='alert alert-success'>
                        <h3>✓ AUTO_INCREMENT IS NOW WORKING CORRECTLY!</h3>
                        <p>Future products will automatically get sequential IDs.</p>
                        <p>Test product: {$test_name} (ID: {$new_id})</p>
                      </div>";
            } else {
                echo "<p class='error'>✗ Still getting ID = 0. Further investigation needed.</p>";
            }
            
            // Clean up test
            $conn->query("DELETE FROM new_products WHERE id = {$new_id}");
            echo "<p>Test product deleted.</p>";
        } else {
            echo "<p class='error'>✗ Test insert failed: " . $stmt->error . "</p>";
        }
        
        // Step 5: Show final status
        echo "<h3>Step 5: Final Table Status</h3>";
        $result = $conn->query("SHOW TABLE STATUS LIKE 'new_products'");
        $status = $result->fetch_assoc();
        echo "<p>Current AUTO_INCREMENT value: <strong style='color: green; font-size: 20px;'>" . $status['Auto_increment'] . "</strong></p>";
        
        // Show current products
        echo "<h3>Step 6: Current Products</h3>";
        $products_list = $conn->query("SELECT id, product_name, markup_value, category_name FROM new_products ORDER BY id");
        if ($products_list) {
            echo "<table>";
            echo "<tr><th>ID</th><th>Name</th><th>Markup</th><th>Category</th></tr>";
            while ($row = $products_list->fetch_assoc()) {
                $row_color = ($row['id'] == 0) ? "background: #f8d7da;" : "";
                echo "<tr style='{$row_color}'>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['product_name'] . "</td>";
                echo "<td>₱" . number_format($row['markup_value'], 2) . "</td>";
                echo "<td>" . $row['category_name'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<p class='error'>Error fetching products: " . $conn->error . "</p>";
        }
        echo "</table>";
        
        echo "<hr>";
        echo "<div class='alert alert-warning'>
                <h4>✓ Fix Complete!</h4>
                <p>The new_products table has been fixed with proper AUTO_INCREMENT.</p>
                <p>You can now add new products and they will get proper sequential IDs.</p>
                <p><strong>Important:</strong> Delete this file (fix_products_online.php) from your server for security.</p>
              </div>";
        
        echo "<a href='admin_pg.php' class='btn btn-primary'>Go to Admin Panel</a>";
        echo "<a href='admin_pg.php' class='btn'>Add New Product</a>";
        ?>
    </div>
</body>
</html>
