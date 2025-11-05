<?php
require_once 'connect.php';

echo "<h2>Fixing OTP Codes Table AUTO_INCREMENT</h2>";

// Step 1: Check current structure
echo "<h3>Step 1: Current Table Structure</h3>";
$result = $conn->query("DESCRIBE otp_codes");
$has_auto_increment = false;

while ($row = $result->fetch_assoc()) {
    if ($row['Field'] == 'id') {
        echo "ID column Extra: <strong>" . $row['Extra'] . "</strong><br>";
        if (strpos($row['Extra'], 'auto_increment') !== false) {
            $has_auto_increment = true;
        }
    }
}

if (!$has_auto_increment) {
    echo "<p style='color: red;'>✗ AUTO_INCREMENT is NOT set on id column</p>";
} else {
    echo "<p style='color: green;'>✓ AUTO_INCREMENT is set</p>";
}

// Step 2: Check current AUTO_INCREMENT value
echo "<h3>Step 2: Current AUTO_INCREMENT Value</h3>";
$result = $conn->query("SHOW TABLE STATUS LIKE 'otp_codes'");
$status = $result->fetch_assoc();
echo "Current AUTO_INCREMENT: <strong>" . $status['Auto_increment'] . "</strong><br>";

// Step 3: Check for records with id = 0
echo "<h3>Step 3: Records with ID = 0</h3>";
$result = $conn->query("SELECT COUNT(*) as count FROM otp_codes WHERE id = 0");
$row = $result->fetch_assoc();
$zero_count = $row['count'];

if ($zero_count > 0) {
    echo "<p style='color: red;'>Found {$zero_count} records with id = 0</p>";
    
    // Fix: Delete old records with id = 0
    echo "<p>Cleaning up old records with id = 0...</p>";
    $conn->query("DELETE FROM otp_codes WHERE id = 0");
    echo "<p style='color: green;'>✓ Cleaned up records with id = 0</p>";
} else {
    echo "<p style='color: green;'>✓ No records with id = 0</p>";
}

// Step 4: Get max ID
echo "<h3>Step 4: Maximum ID</h3>";
$result = $conn->query("SELECT MAX(id) as max_id FROM otp_codes");
$row = $result->fetch_assoc();
$max_id = $row['max_id'] ?? 0;
echo "Maximum ID: <strong>{$max_id}</strong><br>";

// Step 5: Fix AUTO_INCREMENT
echo "<h3>Step 5: Fixing AUTO_INCREMENT</h3>";

if (!$has_auto_increment) {
    echo "<p>Adding AUTO_INCREMENT to id column...</p>";
    $sql = "ALTER TABLE otp_codes MODIFY COLUMN id INT NOT NULL AUTO_INCREMENT PRIMARY KEY";
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✓ Successfully added AUTO_INCREMENT</p>";
    } else {
        echo "<p style='color: red;'>✗ Failed to add AUTO_INCREMENT: " . $conn->error . "</p>";
    }
}

// Set the AUTO_INCREMENT to next value
$next_id = $max_id + 1;
echo "<p>Setting AUTO_INCREMENT to {$next_id}...</p>";
$sql = "ALTER TABLE otp_codes AUTO_INCREMENT = {$next_id}";
if ($conn->query($sql)) {
    echo "<p style='color: green;'>✓ AUTO_INCREMENT set to {$next_id}</p>";
} else {
    echo "<p style='color: red;'>✗ Failed to set AUTO_INCREMENT: " . $conn->error . "</p>";
}

// Step 6: Test insert
echo "<h3>Step 6: Testing Insert</h3>";
$test_email = "test_" . time() . "@example.com";
$test_otp = "999999";

$stmt = $conn->prepare("INSERT INTO otp_codes (email, otp_code, expires_at, verified) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
$stmt->bind_param("ss", $test_email, $test_otp);

if ($stmt->execute()) {
    $new_id = $stmt->insert_id;
    echo "<p style='color: green;'>✓ Test insert successful! New ID: {$new_id}</p>";
    
    if ($new_id > 0) {
        echo "<p style='color: green;'>✓✓ AUTO_INCREMENT is working correctly!</p>";
    } else {
        echo "<p style='color: red;'>✗ Still getting ID = 0</p>";
    }
    
    // Clean up
    $conn->query("DELETE FROM otp_codes WHERE email = '$test_email'");
    echo "<p>Test record cleaned up</p>";
} else {
    echo "<p style='color: red;'>✗ Test insert failed: " . $stmt->error . "</p>";
}

// Final check
echo "<hr>";
echo "<h3>Final Status:</h3>";
$result = $conn->query("SHOW TABLE STATUS LIKE 'otp_codes'");
$status = $result->fetch_assoc();
echo "<p>AUTO_INCREMENT is now: <strong style='color: green; font-size: 1.2em;'>" . $status['Auto_increment'] . "</strong></p>";

echo "<hr>";
echo "<a href='register.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;'>Try Registration Again</a>";
?>
