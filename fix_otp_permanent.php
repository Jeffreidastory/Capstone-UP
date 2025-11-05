<?php
require_once 'connect.php';

echo "<h2>Fixing OTP Codes Table AUTO_INCREMENT - PERMANENT FIX</h2>";

// Step 1: Delete all records with id = 0
echo "<h3>Step 1: Deleting records with id = 0</h3>";
$result = $conn->query("SELECT COUNT(*) as count FROM otp_codes WHERE id = 0");
$row = $result->fetch_assoc();
echo "Found {$row['count']} records with id = 0<br>";

$conn->query("DELETE FROM otp_codes WHERE id = 0");
echo "<p style='color: green;'>✓ Deleted all records with id = 0</p>";

// Step 2: Check current table structure
echo "<h3>Step 2: Current Table Structure</h3>";
$result = $conn->query("SHOW CREATE TABLE otp_codes");
$row = $result->fetch_assoc();
echo "<pre style='background: #f0f0f0; padding: 10px; overflow-x: auto;'>" . htmlspecialchars($row['Create Table']) . "</pre>";

// Step 3: Drop and recreate with AUTO_INCREMENT
echo "<h3>Step 3: Recreating Table with AUTO_INCREMENT</h3>";

// Backup existing data
echo "Backing up existing data...<br>";
$result = $conn->query("SELECT * FROM otp_codes WHERE id > 0");
$backup_data = [];
while ($row = $result->fetch_assoc()) {
    $backup_data[] = $row;
}
echo "Backed up " . count($backup_data) . " records<br>";

// Drop and recreate table
echo "Dropping old table...<br>";
$conn->query("DROP TABLE IF EXISTS otp_codes");

echo "Creating new table with AUTO_INCREMENT...<br>";
$create_sql = "CREATE TABLE otp_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    otp_code VARCHAR(6) NOT NULL,
    verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    INDEX idx_email (email),
    INDEX idx_otp (otp_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($create_sql)) {
    echo "<p style='color: green;'>✓ Table recreated successfully with AUTO_INCREMENT</p>";
    
    // Restore data
    if (count($backup_data) > 0) {
        echo "Restoring backed up data...<br>";
        foreach ($backup_data as $data) {
            $stmt = $conn->prepare("INSERT INTO otp_codes (id, email, otp_code, verified, created_at, expires_at) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssss", 
                $data['id'], 
                $data['email'], 
                $data['otp_code'], 
                $data['verified'], 
                $data['created_at'], 
                $data['expires_at']
            );
            $stmt->execute();
        }
        
        // Set AUTO_INCREMENT to next value
        $result = $conn->query("SELECT MAX(id) as max_id FROM otp_codes");
        $row = $result->fetch_assoc();
        $next_id = ($row['max_id'] ?? 0) + 1;
        $conn->query("ALTER TABLE otp_codes AUTO_INCREMENT = $next_id");
        
        echo "<p style='color: green;'>✓ Restored " . count($backup_data) . " records</p>";
        echo "<p style='color: green;'>✓ AUTO_INCREMENT set to: $next_id</p>";
    } else {
        echo "<p>No data to restore. Starting fresh with AUTO_INCREMENT = 1</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Failed to create table: " . $conn->error . "</p>";
    exit;
}

// Step 4: Verify the fix
echo "<h3>Step 4: Testing INSERT</h3>";
$test_email = "test_" . time() . "@example.com";
$test_otp = "999999";

$stmt = $conn->prepare("INSERT INTO otp_codes (email, otp_code, expires_at, verified) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
$stmt->bind_param("ss", $test_email, $test_otp);

if ($stmt->execute()) {
    $new_id = $stmt->insert_id;
    echo "<p style='color: green; font-size: 18px;'>✓✓✓ SUCCESS! New record inserted with ID: <strong>{$new_id}</strong></p>";
    
    if ($new_id > 0) {
        echo "<p style='color: green; background: #d4edda; padding: 15px; border-radius: 5px; font-size: 16px;'>
                <strong>✓ AUTO_INCREMENT IS NOW WORKING CORRECTLY!</strong><br>
                Future records will automatically get sequential IDs.
              </p>";
    } else {
        echo "<p style='color: red;'>✗ Still getting ID = 0. Please contact support.</p>";
    }
    
    // Clean up test
    $conn->query("DELETE FROM otp_codes WHERE email = '$test_email'");
} else {
    echo "<p style='color: red;'>✗ Test insert failed: " . $stmt->error . "</p>";
}

// Step 5: Show final status
echo "<h3>Step 5: Final Table Status</h3>";
$result = $conn->query("SHOW TABLE STATUS LIKE 'otp_codes'");
$status = $result->fetch_assoc();
echo "<p>Current AUTO_INCREMENT value: <strong style='color: green; font-size: 20px;'>" . $status['Auto_increment'] . "</strong></p>";

echo "<hr>";
echo "<div style='background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 5px; margin: 20px 0;'>
        <h4>✓ Fix Complete!</h4>
        <p>The otp_codes table has been recreated with proper AUTO_INCREMENT.</p>
        <p>You can now register new users and OTP codes will get proper sequential IDs.</p>
      </div>";

echo "<a href='register.php' style='padding: 12px 30px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; display: inline-block; font-size: 16px; font-weight: bold;'>Try Registration Now!</a>";
?>
