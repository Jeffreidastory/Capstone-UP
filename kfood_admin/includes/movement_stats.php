<?php
include '../connect.php';

function getMovementStats() {
    global $conn;
    
    $stats = [
        'total' => 0,
        'fast' => 0,
        'slow' => 0,
        'non' => 0,
        'products' => []
    ];
    
    // Calculate sales and movement for the last 30 days
    $movement_query = "
        SELECT 
            p.id,
            p.name,
            COALESCE(SUM(od.quantity), 0) as monthly_orders,
            p.stock
        FROM products p
        LEFT JOIN order_details od ON p.id = od.product_id
        LEFT JOIN orders o ON od.order_id = o.id
        WHERE (o.order_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) OR o.order_date IS NULL)
            AND (o.status = 'completed' OR o.status IS NULL)
        GROUP BY p.id, p.name
    ";
    
    $result = mysqli_query($conn, $movement_query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $stats['total']++;
        
        $monthly_orders = (int)$row['monthly_orders'];
        
        // Determine movement category
        if ($monthly_orders > 10) {
            $stats['fast']++;
            $movement_type = 'fast-moving';
        } elseif ($monthly_orders >= 3) {
            $stats['slow']++;
            $movement_type = 'slow-moving';
        } else {
            $stats['non']++;
            $movement_type = 'non-moving';
        }
        
        $stats['products'][] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'category' => $movement_type,
            'orders' => $monthly_orders,
            'stock' => $row['stock']
        ];
    }
    
    return $stats;
}

// Return stats in JSON format if requested via AJAX
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode(getMovementStats());
    exit;
}
?>