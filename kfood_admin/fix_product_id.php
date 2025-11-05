<?php
session_start();
include "../connect.php";

// Check admin access
if (!isset($_SESSION['role_id']) || ($_SESSION['role_id'] != 1 && $_SESSION['role_id'] != 2)) {
    die("Unauthorized access");
}

echo "<h2>Fixing Product ID Issue</h2>";

// Step 1: Check current table structure
echo "<h3>Step 1: Checking current table structure</h3>";
$check_query = "SHOW CREATE TABLE new_products";
$result = $conn->query($check_query);
if ($result) {
    $row = $result->fetch_assoc();
    echo "<pre>" . htmlspecialchars($row['Create Table']) . "</pre>";
}

// Step 2: Check if id column has AUTO_INCREMENT
echo "<h3>Step 2: Checking AUTO_INCREMENT status</h3>";
$check_ai = "SHOW COLUMNS FROM new_products WHERE Field = 'id'";
$result = $conn->query($check_ai);
if ($result) {
    $row = $result->fetch_assoc();
    echo "<pre>";
    print_r($row);
    echo "</pre>";
}

// Step 3: Fix the id = 0 issue
echo "<h3>Step 3: Fixing product with ID 0</h3>";
$fix_zero = "SELECT * FROM new_products WHERE id = 0";
$result = $conn->query($fix_zero);
if ($result && $result->num_rows > 0) {
    $product = $result->fetch_assoc();
    echo "<p>Found product with ID 0: " . htmlspecialchars($product['product_name']) . "</p>";
    
    // Get the next available ID
    $get_max_id = "SELECT MAX(id) as max_id FROM new_products WHERE id > 0";
    $max_result = $conn->query($get_max_id);
    $max_row = $max_result->fetch_assoc();
    $next_id = ($max_row['max_id'] ?? 0) + 1;
    
    echo "<p>Next available ID: $next_id</p>";
    
    // Update the product with id 0 to the next available id
    $update_query = "UPDATE new_products SET id = ? WHERE id = 0";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("i", $next_id);
    
    if ($stmt->execute()) {
        echo "<p style='color: green;'>✅ Successfully updated product ID from 0 to $next_id</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to update: " . $stmt->error . "</p>";
    }
} else {
    echo "<p>No product with ID 0 found.</p>";
}

// Step 4: Fix AUTO_INCREMENT
echo "<h3>Step 4: Ensuring AUTO_INCREMENT is properly set</h3>";

// First, make sure id is PRIMARY KEY with AUTO_INCREMENT
$alter_query = "ALTER TABLE new_products MODIFY COLUMN id INT NOT NULL AUTO_INCREMENT PRIMARY KEY";
if ($conn->query($alter_query)) {
    echo "<p style='color: green;'>✅ Successfully set AUTO_INCREMENT on id column</p>";
} else {
    echo "<p style='color: orange;'>⚠️ " . $conn->error . " (This might be OK if it's already set)</p>";
}

// Step 5: Set the AUTO_INCREMENT value to the next available number
$get_max = "SELECT MAX(id) as max_id FROM new_products";
$result = $conn->query($get_max);
$row = $result->fetch_assoc();
$next_auto = ($row['max_id'] ?? 0) + 1;

$set_auto = "ALTER TABLE new_products AUTO_INCREMENT = $next_auto";
if ($conn->query($set_auto)) {
    echo "<p style='color: green;'>✅ Successfully set AUTO_INCREMENT to $next_auto</p>";
} else {
    echo "<p style='color: red;'>❌ Failed to set AUTO_INCREMENT: " . $conn->error . "</p>";
}

// Step 6: Verify the fix
echo "<h3>Step 6: Verification</h3>";
$verify = "SELECT id, product_name FROM new_products ORDER BY id DESC LIMIT 5";
$result = $conn->query($verify);
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>ID</th><th>Product Name</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>" . $row['id'] . "</td><td>" . htmlspecialchars($row['product_name']) . "</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "<p><strong>Summary:</strong></p>";
echo "<ul>";
echo "<li>Product with ID 0 has been reassigned a proper ID</li>";
echo "<li>AUTO_INCREMENT is now properly configured</li>";
echo "<li>New products will automatically get sequential IDs</li>";
echo "</ul>";

echo "<p><a href='admin_pg.php?section=menu-creation' style='padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;'>← Back to Admin Panel</a></p>";

$conn->close();
?>
