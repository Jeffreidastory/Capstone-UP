<?php
require_once '../connect.php';

echo "<h2>Fixing AUTO_INCREMENT Issue</h2>";

$errors = [];
$success = [];

try {
    // Step 1: Check if id column has AUTO_INCREMENT
    echo "<h3>Step 1: Checking current table structure...</h3>";
    $result = $conn->query("DESCRIBE new_products");
    $has_auto_increment = false;
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] == 'id') {
            echo "ID column Extra: " . $row['Extra'] . "<br>";
            if (strpos($row['Extra'], 'auto_increment') !== false) {
                $has_auto_increment = true;
            }
        }
    }
    
    if (!$has_auto_increment) {
        echo "<strong style='color: red;'>AUTO_INCREMENT is NOT set on id column!</strong><br>";
        
        // Step 2: Fix products with ID = 0
        echo "<h3>Step 2: Finding and fixing products with ID = 0...</h3>";
        $result = $conn->query("SELECT * FROM new_products WHERE id = 0 ORDER BY created_at");
        $products_to_fix = [];
        while ($row = $result->fetch_assoc()) {
            $products_to_fix[] = $row;
        }
        
        if (count($products_to_fix) > 0) {
            echo "Found " . count($products_to_fix) . " products with ID = 0<br>";
            
            // Get the maximum ID
            $result = $conn->query("SELECT MAX(id) as max_id FROM new_products WHERE id > 0");
            $row = $result->fetch_assoc();
            $next_id = ($row['max_id'] ?? 0) + 1;
            
            echo "Next available ID: " . $next_id . "<br>";
            
            // Update each product with ID 0 - use direct query
            foreach ($products_to_fix as $product) {
                $product_name = $conn->real_escape_string($product['name']);
                $update_sql = "UPDATE new_products SET id = {$next_id} WHERE id = 0 AND name = '{$product_name}' LIMIT 1";
                
                if ($conn->query($update_sql)) {
                    echo "✓ Updated product '{$product['name']}' from ID 0 to ID {$next_id}<br>";
                    $success[] = "Updated {$product['name']} to ID {$next_id}";
                    $next_id++;
                } else {
                    echo "✗ Failed to update {$product['name']}: " . $conn->error . "<br>";
                    $errors[] = "Failed to update {$product['name']}";
                }
            }
        } else {
            echo "No products with ID = 0 found.<br>";
        }
        
        // Step 3: Set AUTO_INCREMENT on id column
        echo "<h3>Step 3: Setting AUTO_INCREMENT on id column...</h3>";
        
        // First, get the next ID value
        $result = $conn->query("SELECT MAX(id) as max_id FROM new_products");
        $row = $result->fetch_assoc();
        $next_auto_increment = ($row['max_id'] ?? 0) + 1;
        
        // Modify the id column to add AUTO_INCREMENT
        $alter_sql = "ALTER TABLE new_products MODIFY COLUMN id INT NOT NULL AUTO_INCREMENT PRIMARY KEY";
        if ($conn->query($alter_sql)) {
            echo "✓ Successfully added AUTO_INCREMENT to id column<br>";
            $success[] = "Added AUTO_INCREMENT to id column";
            
            // Set the AUTO_INCREMENT value
            $auto_inc_sql = "ALTER TABLE new_products AUTO_INCREMENT = $next_auto_increment";
            if ($conn->query($auto_inc_sql)) {
                echo "✓ Set AUTO_INCREMENT starting value to {$next_auto_increment}<br>";
                $success[] = "Set AUTO_INCREMENT to {$next_auto_increment}";
            } else {
                echo "✗ Failed to set AUTO_INCREMENT value: " . $conn->error . "<br>";
                $errors[] = "Failed to set AUTO_INCREMENT value";
            }
        } else {
            echo "✗ Failed to add AUTO_INCREMENT: " . $conn->error . "<br>";
            $errors[] = "Failed to add AUTO_INCREMENT: " . $conn->error;
        }
    } else {
        echo "<strong style='color: green;'>AUTO_INCREMENT is already set on id column.</strong><br>";
        
        // Just fix products with ID 0 if any exist
        echo "<h3>Step 2: Checking for products with ID = 0...</h3>";
        $result = $conn->query("SELECT * FROM new_products WHERE id = 0 ORDER BY created_at");
        $products_to_fix = [];
        while ($row = $result->fetch_assoc()) {
            $products_to_fix[] = $row;
        }
        
        if (count($products_to_fix) > 0) {
            echo "Found " . count($products_to_fix) . " products with ID = 0<br>";
            
            // Get the maximum ID
            $result = $conn->query("SELECT MAX(id) as max_id FROM new_products WHERE id > 0");
            $row = $result->fetch_assoc();
            $next_id = ($row['max_id'] ?? 0) + 1;
            
            echo "Next available ID: " . $next_id . "<br>";
            
            // Update each product with ID 0 - use direct query
            foreach ($products_to_fix as $product) {
                $product_name = $conn->real_escape_string($product['name']);
                $update_sql = "UPDATE new_products SET id = {$next_id} WHERE id = 0 AND name = '{$product_name}' LIMIT 1";
                
                if ($conn->query($update_sql)) {
                    echo "✓ Updated product '{$product['name']}' from ID 0 to ID {$next_id}<br>";
                    $success[] = "Updated {$product['name']} to ID {$next_id}";
                    $next_id++;
                } else {
                    echo "✗ Failed to update {$product['name']}: " . $conn->error . "<br>";
                    $errors[] = "Failed to update {$product['name']}";
                }
            }
            
            // Update AUTO_INCREMENT value
            $auto_inc_sql = "ALTER TABLE new_products AUTO_INCREMENT = $next_id";
            if ($conn->query($auto_inc_sql)) {
                echo "✓ Updated AUTO_INCREMENT starting value to {$next_id}<br>";
                $success[] = "Updated AUTO_INCREMENT to {$next_id}";
            } else {
                echo "✗ Failed to update AUTO_INCREMENT value: " . $conn->error . "<br>";
                $errors[] = "Failed to update AUTO_INCREMENT value";
            }
        } else {
            echo "No products with ID = 0 found. Everything looks good!<br>";
        }
    }
    
    echo "<hr>";
    echo "<h3>Summary:</h3>";
    echo "<strong>Successful operations:</strong><br>";
    if (count($success) > 0) {
        foreach ($success as $msg) {
            echo "✓ " . $msg . "<br>";
        }
    } else {
        echo "No changes needed.<br>";
    }
    
    if (count($errors) > 0) {
        echo "<br><strong style='color: red;'>Errors:</strong><br>";
        foreach ($errors as $msg) {
            echo "✗ " . $msg . "<br>";
        }
    }
    
    echo "<hr>";
    echo "<a href='check_table_structure.php' style='padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>Check Table Structure Again</a> ";
    echo "<a href='admin_pg.php' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px;'>Back to Admin Panel</a>";
    
} catch (Exception $e) {
    echo "<strong style='color: red;'>Error: " . $e->getMessage() . "</strong>";
}
?>
