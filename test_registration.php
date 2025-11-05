<?php
// Simple registration test
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'connect.php';

echo "<h2>Registration System Test</h2>";

// Test 1: Database Connection
echo "<h3>1. Database Connection:</h3>";
if ($conn) {
    echo "<p style='color: green;'>✓ Connected to database</p>";
} else {
    echo "<p style='color: red;'>✗ Failed to connect</p>";
    die();
}

// Test 2: Check tables exist
echo "<h3>2. Required Tables:</h3>";
$tables = ['users', 'otp_codes'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows > 0) {
        echo "<p style='color: green;'>✓ Table '{$table}' exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Table '{$table}' not found</p>";
    }
}

// Test 3: Check otp_codes structure
echo "<h3>3. OTP Codes Table Structure:</h3>";
$result = $conn->query("DESCRIBE otp_codes");
if ($result) {
    $columns = [];
    while ($row = $result->fetch_assoc()) {
        $columns[] = $row['Field'];
    }
    echo "<p>Columns: " . implode(', ', $columns) . "</p>";
    
    $required = ['email', 'otp_code', 'expires_at', 'verified'];
    $missing = array_diff($required, $columns);
    
    if (empty($missing)) {
        echo "<p style='color: green;'>✓ All required columns present</p>";
    } else {
        echo "<p style='color: red;'>✗ Missing columns: " . implode(', ', $missing) . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Could not check table structure</p>";
}

// Test 4: Test OTP insert
echo "<h3>4. Test OTP Insert:</h3>";
$test_email = "test_" . time() . "@example.com";
$test_otp = "123456";

try {
    $stmt = $conn->prepare("INSERT INTO otp_codes (email, otp_code, expires_at, verified) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ss", $test_email, $test_otp);
    
    if ($stmt->execute()) {
        echo "<p style='color: green;'>✓ OTP insert successful</p>";
        
        // Verify insert
        $check = $conn->query("SELECT * FROM otp_codes WHERE email = '$test_email'");
        if ($check && $check->num_rows > 0) {
            echo "<p style='color: green;'>✓ OTP record verified in database</p>";
            $row = $check->fetch_assoc();
            echo "<p>OTP Code: " . $row['otp_code'] . "</p>";
            echo "<p>Expires: " . $row['expires_at'] . "</p>";
            echo "<p>Verified: " . $row['verified'] . "</p>";
        }
        
        // Clean up
        $conn->query("DELETE FROM otp_codes WHERE email = '$test_email'");
        echo "<p>Test data cleaned up</p>";
    } else {
        throw new Exception("Execute failed: " . $stmt->error);
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Test 5: Check PHPMailer
echo "<h3>5. PHPMailer Check:</h3>";
$phpmailer_files = [
    'phpmailer/src/PHPMailer.php',
    'phpmailer/src/SMTP.php',
    'phpmailer/src/Exception.php'
];

foreach ($phpmailer_files as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ {$file} exists</p>";
    } else {
        echo "<p style='color: red;'>✗ {$file} NOT found</p>";
    }
}

// Test 6: Session test
echo "<h3>6. Session Test:</h3>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p style='color: green;'>✓ Session is active</p>";
    
    // Test storing data
    $_SESSION['test_data'] = 'test_value_' . time();
    echo "<p style='color: green;'>✓ Can write to session</p>";
    
    if (isset($_SESSION['test_data'])) {
        echo "<p style='color: green;'>✓ Can read from session</p>";
        unset($_SESSION['test_data']);
    }
} else {
    echo "<p style='color: red;'>✗ Session not active</p>";
}

echo "<hr>";
echo "<h3>Summary:</h3>";
echo "<p>If all tests pass above, your registration system should work.</p>";
echo "<a href='register.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Try Registration Now</a>";
?>
