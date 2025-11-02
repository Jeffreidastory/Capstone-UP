<?php
include 'connect.php';

$query = "SELECT 
    product_name, 
    current_stock, 
    expiration_date, 
    NOW() as current_time 
FROM restocking 
WHERE product_name IN ('Atchara', 'Ice Cream')";

$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    print_r($row);
    echo "\n";
}
?>