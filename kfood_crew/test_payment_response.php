<?php
// Simple test to see what get_payment_details.php returns
session_start();

// Set test session values (replace with your actual crew user ID)
$_SESSION['user_id'] = 32; // Aira Araneta's ID from the screenshot
$_SESSION['role_id'] = 3; // Crew role

// Make the request
$orderId = 132;
$url = "http://localhost/Capstone/kfood_crew/get_payment_details.php?order_id=" . $orderId;

// Get the response
$response = file_get_contents($url);

// Output it formatted
header('Content-Type: text/html');
echo "<h1>Test Payment Details Response for Order #$orderId</h1>";
echo "<pre>";
echo "Raw Response:\n";
echo htmlspecialchars($response);
echo "\n\nParsed JSON:\n";
$data = json_decode($response, true);
print_r($data);
echo "\n\nScreenshot URL field: ";
echo isset($data['screenshot_url']) ? $data['screenshot_url'] : 'NOT FOUND';
echo "</pre>";
?>
