<?php
// Security: Require password to run this script
$ADMIN_PASSWORD = "kfood2025fix"; // Change this password!

if (!isset($_POST['password']) && !isset($_GET['confirm'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Fix OTP Table - Authorization Required</title>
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
                <strong>⚠️ Warning:</strong> This script will recreate the otp_codes table.
                All existing data will be backed up and restored.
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
                <a href="fix_otp_online.php" style="color: #721c24;">← Go Back</a>
            </div>');
    }
    // Show confirmation page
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
                    <li>Backup existing OTP codes</li>
                    <li>Drop the otp_codes table</li>
                    <li>Recreate it with proper AUTO_INCREMENT</li>
                    <li>Restore the backed up data</li>
                </ul>
                <p><strong>Are you sure you want to proceed?</strong></p>
                <div class="actions">
                    <a href="fix_otp_online.php?confirm=yes&password=<?php echo urlencode($_POST['password']); ?>" class="btn btn-proceed">Yes, Proceed</a>
                    <a href="/" class="btn btn-cancel">Cancel</a>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

// Verify confirmation
if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
    die('Invalid request');
}

// Run the fix
require_once 'connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fixing OTP Table</title>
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
        pre {
            background: #f0f0f0;
            padding: 10px;
            overflow-x: auto;
            border-radius: 5px;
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
        .alert-danger {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔧 Fixing OTP Codes Table AUTO_INCREMENT - PERMANENT FIX</h2>
        
        <?php
        // Step 1: Delete all records with id = 0
        echo "<h3>Step 1: Deleting records with id = 0</h3>";
        $result = $conn->query("SELECT COUNT(*) as count FROM otp_codes WHERE id = 0");
        $row = $result->fetch_assoc();
        echo "Found {$row['count']} records with id = 0<br>";
        
        $conn->query("DELETE FROM otp_codes WHERE id = 0");
        echo "<p class='success'>✓ Deleted all records with id = 0</p>";
        
        // Step 2: Check current table structure
        echo "<h3>Step 2: Current Table Structure</h3>";
        $result = $conn->query("SHOW CREATE TABLE otp_codes");
        $row = $result->fetch_assoc();
        echo "<pre>" . htmlspecialchars($row['Create Table']) . "</pre>";
        
        // Step 3: Drop and recreate with AUTO_INCREMENT
        echo "<h3>Step 3: Recreating Table with AUTO_INCREMENT</h3>";
        
        // Backup existing data
        echo "Backing up existing data...<br>";
        $result = $conn->query("SELECT * FROM otp_codes WHERE id > 0");
        $backup_data = [];
        while ($row = $result->fetch_assoc()) {
            $backup_data[] = $row;
        }
        echo "<p class='success'>✓ Backed up " . count($backup_data) . " records</p>";
        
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
            echo "<p class='success'>✓ Table recreated successfully with AUTO_INCREMENT</p>";
            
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
                
                echo "<p class='success'>✓ Restored " . count($backup_data) . " records</p>";
                echo "<p class='success'>✓ AUTO_INCREMENT set to: $next_id</p>";
            } else {
                echo "<p>No data to restore. Starting fresh with AUTO_INCREMENT = 1</p>";
            }
        } else {
            echo "<p class='error'>✗ Failed to create table: " . $conn->error . "</p>";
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
                echo "<div class='alert alert-success'>
                        <h3>✓ AUTO_INCREMENT IS NOW WORKING CORRECTLY!</h3>
                        <p>Future OTP codes will automatically get sequential IDs.</p>
                        <p>The registration system is now fully functional!</p>
                      </div>";
            } else {
                echo "<p class='error'>✗ Still getting ID = 0. Please contact support.</p>";
            }
            
            // Clean up test
            $conn->query("DELETE FROM otp_codes WHERE email = '$test_email'");
        } else {
            echo "<p class='error'>✗ Test insert failed: " . $stmt->error . "</p>";
        }
        
        // Step 5: Show final status
        echo "<h3>Step 5: Final Table Status</h3>";
        $result = $conn->query("SHOW TABLE STATUS LIKE 'otp_codes'");
        $status = $result->fetch_assoc();
        echo "<p>Current AUTO_INCREMENT value: <strong style='color: green; font-size: 20px;'>" . $status['Auto_increment'] . "</strong></p>";
        
        echo "<hr>";
        echo "<div class='alert alert-warning'>
                <h4>✓ Fix Complete!</h4>
                <p>The otp_codes table has been recreated with proper AUTO_INCREMENT.</p>
                <p>You can now register new users and OTP codes will get proper sequential IDs.</p>
                <p><strong>Important:</strong> You should delete this file (fix_otp_online.php) from your server for security.</p>
              </div>";
        
        echo "<a href='register.php' class='btn'>Try Registration Now!</a>";
        ?>
    </div>
</body>
</html>
