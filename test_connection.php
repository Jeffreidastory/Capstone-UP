<?php
// Test database connection
require_once 'connect.php';

echo "<h2>Database Connection Test</h2>";

if ($conn) {
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    echo "<p>Host: " . $host . "</p>";
    echo "<p>Database: " . $db . "</p>";
    
    // Test if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result && $result->num_rows > 0) {
        echo "<p style='color: green;'>✓ Users table exists</p>";
    } else {
        echo "<p style='color: red;'>✗ Users table not found</p>";
    }
    
    // Test if otp_codes table exists
    $result = $conn->query("SHOW TABLES LIKE 'otp_codes'");
    if ($result && $result->num_rows > 0) {
        echo "<p style='color: green;'>✓ OTP codes table exists</p>";
    } else {
        echo "<p style='color: red;'>✗ OTP codes table not found</p>";
        echo "<p>Creating otp_codes table...</p>";
        
        $create_table = "CREATE TABLE IF NOT EXISTS otp_codes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL,
            otp_code VARCHAR(6) NOT NULL,
            verified TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            expires_at DATETIME NOT NULL,
            INDEX idx_email (email),
            INDEX idx_otp (otp_code)
        )";
        
        if ($conn->query($create_table)) {
            echo "<p style='color: green;'>✓ OTP codes table created successfully</p>";
        } else {
            echo "<p style='color: red;'>✗ Failed to create table: " . $conn->error . "</p>";
        }
    }
    
} else {
    echo "<p style='color: red;'>✗ Database connection failed</p>";
    if (isset($conn)) {
        echo "<p>Error: " . $conn->connect_error . "</p>";
    }
}
?>
