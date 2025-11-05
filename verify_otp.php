<?php
// Enable error logging
ini_set('display_errors', 0); // Don't display errors in JSON response
ini_set('log_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'connect.php';

require_once __DIR__ . '/phpmailer/src/Exception.php';
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['verify_otp'])) {
            $email = $_SESSION['temp_email'] ?? '';
            $otp = trim($_POST['otp'] ?? '');
            
            // Validate inputs
            if (empty($email)) {
                echo json_encode(['success' => false, 'message' => 'Session expired. Please register again.']);
                exit;
            }
            
            if (empty($otp) || strlen($otp) !== 6) {
                echo json_encode(['success' => false, 'message' => 'Please enter a valid 6-digit code.']);
                exit;
            }

            // Verify OTP
            $stmt = $conn->prepare("SELECT * FROM otp_codes WHERE email = ? AND otp_code = ? AND verified = 0 AND expires_at > NOW() ORDER BY created_at DESC LIMIT 1");
            if (!$stmt) {
                throw new Exception("Database error: " . $conn->error);
            }
            
            $stmt->bind_param("ss", $email, $otp);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                // Mark OTP as verified
                $updateStmt = $conn->prepare("UPDATE otp_codes SET verified = 1 WHERE email = ? AND otp_code = ?");
                $updateStmt->bind_param("ss", $email, $otp);
                $updateStmt->execute();

                // Get user data from session
                if (!isset($_SESSION['temp_user_data'])) {
                    echo json_encode(['success' => false, 'message' => 'Session data lost. Please register again.']);
                    exit;
                }
                
                $userData = $_SESSION['temp_user_data'];
                
                // Check if username or email already exists
                $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR Email = ?");
                $checkStmt->bind_param("ss", $userData['username'], $userData['email']);
                $checkStmt->execute();
                if ($checkStmt->get_result()->num_rows > 0) {
                    echo json_encode(['success' => false, 'message' => 'Username or email already registered.']);
                    exit;
                }
                
                // Insert new user with default role_id for customers (4)
                $stmt = $conn->prepare("INSERT INTO users (firstName, lastName, username, Email, Password, role_id) VALUES (?, ?, ?, ?, ?, 4)");
                if (!$stmt) {
                    throw new Exception("Database error: " . $conn->error);
                }
                
                $stmt->bind_param("sssss", 
                    $userData['firstName'], 
                    $userData['lastName'], 
                    $userData['username'], 
                    $userData['email'], 
                    $userData['password']
                );
                
                if ($stmt->execute()) {
                    // Clear temporary session data
                    unset($_SESSION['temp_user_data']);
                    unset($_SESSION['temp_email']);
                    
                    echo json_encode(['success' => true, 'message' => 'Registration successful!']);
                } else {
                    throw new Exception("Failed to create user: " . $stmt->error);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid or expired OTP code. Please try again.']);
            }
        } elseif (isset($_POST['resend_otp'])) {
        $email = $_SESSION['temp_email'] ?? '';
        
        if (!empty($email)) {
            // Generate new OTP
            $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // Delete old unverified OTP codes for this email
            $conn->query("DELETE FROM otp_codes WHERE email = '" . $conn->real_escape_string($email) . "' AND verified = 0");
            
            // Insert new OTP
            $stmt = $conn->prepare("INSERT INTO otp_codes (email, otp_code, expires_at, verified) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)");
            $stmt->bind_param("ss", $email, $otp);
            
            if ($stmt->execute()) {
                // Send email with new OTP
                $mail = new PHPMailer(true);
                
                try {
                    // Server settings
                    $mail->SMTPDebug = 0;
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'jffrsnfeliciano0000@gmail.com'; // System email
                    $mail->Password = 'spvw ying kumg wwms'; // App password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->CharSet = 'UTF-8';
                    
                    // Set additional parameters
                    $mail->Timeout = 60;
                    $mail->AuthType = 'LOGIN';
                    $mail->SMTPKeepAlive = true;
                    
                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => true,
                            'verify_peer_name' => true,
                            'allow_self_signed' => false
                        )
                    );

                    $mail->setFrom('jffrsnfeliciano0000@gmail.com', 'K-Food Delight');
                    $mail->addAddress($email);

                    $mail->isHTML(true);
                    $mail->Subject = 'New Verification Code - K-Food Delight';
                    $mail->Body = "Your new verification code is: <b>{$otp}</b><br>This code will expire in 10 minutes.";

                    $mail->send();
                    echo json_encode(['success' => true, 'message' => 'New OTP code sent successfully!']);
                } catch (Exception $e) {
                    error_log("Mailer Error (Resend): " . $e->getMessage());
                    echo json_encode(['success' => false, 'message' => 'Failed to send new OTP code.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to generate new OTP code.']);
            }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
            }
        }
    }
} catch (Exception $e) {
    error_log("Verify OTP Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
}
?>