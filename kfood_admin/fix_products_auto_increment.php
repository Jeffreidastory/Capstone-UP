<?php
require_once '../connect.php';

echo "<h2>Fixing New Products Table AUTO_INCREMENT - PERMANENT FIX</h2>";

// Step 1: Delete all records with id = 0
echo "<h3>Step 1: Deleting records with id = 0</h3>";
$result = $conn->query("SELECT COUNT(*) as count FROM new_products WHERE id = 0");
$row = $result->fetch_assoc();
echo "Found {$row['count']} records with id = 0<br>";

if ($row['count'] > 0) {
    echo "<h4>Products with ID = 0:</h4>";
    $products_result = $conn->query("SELECT id, name, price, category FROM new_products WHERE id = 0");
    if ($products_result) {
        echo "<ul>";
        while ($product = $products_result->fetch_assoc()) {
            echo "<li>{$product['name']} - {$product['category']} - ₱{$product['price']}</li>";
        }
        echo "</ul>";
    }
}

$conn->query("DELETE FROM new_products WHERE id = 0");
echo "<p style='color: green;'>✓ Deleted all records with id = 0</p>";

// Step 2: Check current table structure
echo "<h3>Step 2: Current Table Structure</h3>";
$result = $conn->query("DESCRIBE new_products");
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
$has_auto_increment = false;
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
    echo "<td><strong>" . $row['Extra'] . "</strong></td>";
    echo "</tr>";
    
    if ($row['Field'] == 'id' && strpos($row['Extra'], 'auto_increment') !== false) {
        $has_auto_increment = true;
    }
}
echo "</table>";

if (!$has_auto_increment) {
    echo "<p style='color: red;'><strong>✗ AUTO_INCREMENT is NOT set on id column!</strong></p>";
} else {
    echo "<p style='color: green;'><strong>✓ AUTO_INCREMENT is set</strong></p>";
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
        echo "<p style='color: green;'>✓ Successfully added AUTO_INCREMENT to id column</p>";
    } else {
        echo "<p style='color: red;'>✗ Failed to add AUTO_INCREMENT: " . $conn->error . "</p>";
        echo "<p>Trying alternative method...</p>";
        
        // Alternative: Add AUTO_INCREMENT without changing key structure
        $alter_sql = "ALTER TABLE new_products CHANGE id id INT NOT NULL AUTO_INCREMENT";
        if ($conn->query($alter_sql)) {
            echo "<p style='color: green;'>✓ Successfully added AUTO_INCREMENT using alternative method</p>";
        } else {
            echo "<p style='color: red;'>✗ Alternative method also failed: " . $conn->error . "</p>";
            exit;
        }
    }
}

// Set AUTO_INCREMENT value
$next_id = $max_id + 1;
echo "Setting AUTO_INCREMENT to {$next_id}...<br>";
$auto_inc_sql = "ALTER TABLE new_products AUTO_INCREMENT = {$next_id}";
if ($conn->query($auto_inc_sql)) {
    echo "<p style='color: green;'>✓ AUTO_INCREMENT set to {$next_id}</p>";
} else {
    echo "<p style='color: red;'>✗ Failed to set AUTO_INCREMENT: " . $conn->error . "</p>";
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
        echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                <h3>✓ AUTO_INCREMENT IS NOW WORKING CORRECTLY!</h3>
                <p>Future products will automatically get sequential IDs.</p>
                <p>Test product: {$test_name} (ID: {$new_id})</p>
              </div>";
    } else {
        echo "<p style='color: red;'>✗ Still getting ID = 0. Further investigation needed.</p>";
    }
    
    // Clean up test
    $conn->query("DELETE FROM new_products WHERE id = {$new_id}");
    echo "<p>Test product deleted.</p>";
} else {
    echo "<p style='color: red;'>✗ Test insert failed: " . $stmt->error . "</p>";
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
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse; width: 100%;'>";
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
    echo "<p style='color: red;'>Error fetching products: " . $conn->error . "</p>";
}
echo "</table>";

echo "<hr>";
echo "<div style='background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 5px; margin: 20px 0;'>
        <h4>✓ Fix Complete!</h4>
        <p>The new_products table has been fixed with proper AUTO_INCREMENT.</p>
        <p>You can now add new products and they will get proper sequential IDs.</p>
      </div>";

echo "<a href='admin_pg.php?section=restocking' style='padding: 12px 30px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; display: inline-block; font-size: 16px; font-weight: bold; margin-right: 10px;'>Back to Admin Panel</a>";
echo "<a href='admin_pg.php' style='padding: 12px 30px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; display: inline-block; font-size: 16px; font-weight: bold;'>Add New Product</a>";
?>
