<?php
// Test email sending functionality
require_once __DIR__ . '/phpmailer/src/Exception.php';
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

echo "<h2>Testing Email Configuration</h2>";

// Check if PHPMailer is loaded
echo "<p>✓ PHPMailer files loaded successfully</p>";

// Test email address (change this to your email for testing)
$test_email = isset($_GET['email']) ? $_GET['email'] : '';

if (empty($test_email)) {
    echo '<form method="GET" style="margin: 20px 0;">
            <label>Enter your email to test: </label>
            <input type="email" name="email" required style="padding: 8px; width: 300px;">
            <button type="submit" style="padding: 8px 20px; background: #667eea; color: white; border: none; cursor: pointer;">Send Test Email</button>
          </form>';
    exit;
}

echo "<h3>Sending test email to: {$test_email}</h3>";

$mail = new PHPMailer(true);

try {
    // Enable verbose debug output for testing
    $mail->SMTPDebug = 2;  // Show detailed debug info
    $mail->Debugoutput = function($str, $level) {
        echo "<p style='background: #f0f0f0; padding: 5px; margin: 2px 0; font-family: monospace; font-size: 12px;'>$str</p>";
    };
    
    echo "<h4>Connecting to SMTP server...</h4>";
    
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'jffrsnfeliciano0000@gmail.com';
    $mail->Password = 'spvw ying kumg wwms';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    
    // Relaxed SSL for localhost testing
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    
    $mail->setFrom('jffrsnfeliciano0000@gmail.com', 'K-Food Delight Test');
    $mail->addAddress($test_email);
    
    $mail->isHTML(true);
    $mail->Subject = 'Test Email - K-Food Delight';
    $mail->Body = '<h2>Test Email</h2><p>If you receive this email, the email system is working correctly!</p>';
    $mail->AltBody = 'Test Email - If you receive this email, the email system is working correctly!';
    
    echo "<h4>Attempting to send email...</h4>";
    
    if ($mail->send()) {
        echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                <h3>✓ SUCCESS!</h3>
                <p>Test email sent successfully to {$test_email}</p>
                <p>Please check your inbox (and spam folder).</p>
              </div>";
    } else {
        echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                <h3>✗ FAILED</h3>
                <p>Failed to send email.</p>
              </div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;'>
            <h3>✗ ERROR</h3>
            <p><strong>Error Message:</strong> {$mail->ErrorInfo}</p>
            <p><strong>Exception:</strong> {$e->getMessage()}</p>
          </div>";
    
    echo "<h4>Troubleshooting Tips:</h4>";
    echo "<ul style='line-height: 1.8;'>
            <li>Make sure you have enabled <strong>2-Step Verification</strong> in your Gmail account</li>
            <li>Use an <strong>App Password</strong> instead of your regular Gmail password</li>
            <li>Check if your firewall is blocking outgoing SMTP connections on port 587</li>
            <li>Make sure you have internet connection</li>
            <li>Try enabling 'Less secure app access' in Gmail settings (not recommended for production)</li>
          </ul>";
}

echo "<hr>";
echo "<h4>Gmail App Password Setup:</h4>";
echo "<ol style='line-height: 1.8;'>
        <li>Go to your Google Account settings</li>
        <li>Click on 'Security'</li>
        <li>Under 'Signing in to Google', enable '2-Step Verification'</li>
        <li>Once enabled, go back to 'Security' and click on 'App passwords'</li>
        <li>Select 'Mail' and 'Other (Custom name)'</li>
        <li>Enter 'K-Food Delight' as the name</li>
        <li>Copy the 16-character password and use it in your code</li>
      </ol>";

echo "<p><a href='test_email.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 20px;'>Test Again</a></p>";
?>
