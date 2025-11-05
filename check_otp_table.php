<?php
require_once 'connect.php';

echo "<h2>Checking OTP Codes Table Structure</h2>";

// Check table structure
$result = $conn->query("DESCRIBE otp_codes");

if ($result) {
    echo "<h3>Current Table Structure:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    $columns = [];
    while ($row = $result->fetch_assoc()) {
        $columns[] = $row['Field'];
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check required columns
    $required_columns = ['id', 'email', 'otp_code', 'verified', 'created_at', 'expires_at'];
    $missing_columns = array_diff($required_columns, $columns);
    
    if (empty($missing_columns)) {
        echo "<p style='color: green;'>✓ All required columns exist</p>";
    } else {
        echo "<p style='color: red;'>✗ Missing columns: " . implode(', ', $missing_columns) . "</p>";
        echo "<p>Adding missing columns...</p>";
        
        foreach ($missing_columns as $column) {
            switch ($column) {
                case 'verified':
                    $sql = "ALTER TABLE otp_codes ADD COLUMN verified TINYINT(1) DEFAULT 0";
                    break;
                case 'expires_at':
                    $sql = "ALTER TABLE otp_codes ADD COLUMN expires_at DATETIME NOT NULL";
                    break;
                case 'created_at':
                    $sql = "ALTER TABLE otp_codes ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
                    break;
            }
            
            if (isset($sql) && $conn->query($sql)) {
                echo "<p style='color: green;'>✓ Added column: {$column}</p>";
            } else {
                echo "<p style='color: red;'>✗ Failed to add {$column}: " . $conn->error . "</p>";
            }
        }
    }
    
    // Test insert
    echo "<h3>Testing OTP Insert:</h3>";
    $test_email = "test@example.com";
    $test_otp = "123456";
    
    $stmt = $conn->prepare("INSERT INTO otp_codes (email, otp_code, expires_at, verified) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
    if ($stmt) {
        $stmt->bind_param("ss", $test_email, $test_otp);
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✓ Test insert successful</p>";
            
            // Clean up test data
            $conn->query("DELETE FROM otp_codes WHERE email = '$test_email'");
            echo "<p>Test data cleaned up</p>";
        } else {
            echo "<p style='color: red;'>✗ Test insert failed: " . $stmt->error . "</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Failed to prepare statement: " . $conn->error . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>✗ Failed to describe table: " . $conn->error . "</p>";
}

// Check users table as well
echo "<hr><h2>Checking Users Table</h2>";
$result = $conn->query("DESCRIBE users");

if ($result) {
    echo "<h3>Users Table Structure:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>✗ Failed to describe users table: " . $conn->error . "</p>";
}

echo "<hr>";
echo "<a href='register.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;'>Try Registration</a>";
?>
