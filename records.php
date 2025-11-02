<?php
session_start();
include 'connect.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: loginpage.php');
    exit();
}

// Fetch stock records with images
$query = "
    SELECT 
        r.*,
        p.name as product_name,
        p.unit_measurement,
        p.image
    FROM restocking r
    JOIN new_products p ON r.product_id = p.id
    ORDER BY r.restock_date DESC
";

$result = mysqli_query($conn, $query);
$stock_records = [];

while ($row = mysqli_fetch_assoc($result)) {
    $stock_records[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Records - KFood</title>
    <link rel="stylesheet" href="css/records.css">
    <link rel="stylesheet" href="css/navbar-modern.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <div class="header">
            <h1>Stock Records</h1>
        </div>

        <div class="stock-records-grid">
            <?php foreach ($stock_records as $record): ?>
                <div class="stock-record-card">
                    <?php if (!empty($record['image'])): ?>
                    <div class="product-image">
                        <img src="uploaded_img/<?php echo htmlspecialchars($record['image']); ?>" 
                             alt="<?php echo htmlspecialchars($record['product_name']); ?>">
                    </div>
                    <?php endif; ?>
                    
                    <div class="stock-record-date">
                        <?php echo date('F j, Y g:i A', strtotime($record['restock_date'])); ?>
                    </div>
                    
                    <div class="stock-record-title">
                        <?php echo htmlspecialchars($record['product_name']); ?>
                    </div>
                    
                    <div class="info-section">
                        <div class="info-label">Quantity</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($record['restock_quantity']); ?> <?php echo htmlspecialchars($record['unit_measurement'] ?? 'piece'); ?>
                        </div>
                        <div class="info-label">Cost/Unit</div>
                        <div class="info-value">₱<?php echo number_format($record['cost_per_unit'], 2); ?></div>
                    </div>
                    
                    <div class="final-price">
                        <div class="price-label">Final Price</div>
                        <div>₱<?php echo number_format($record['final_price'], 2); ?></div>
                    </div>
                    
                    <div class="expiration-date">
                        Expires: <?php echo date('F j, Y', strtotime($record['expiration_date'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="js/stock-records.js"></script>
</body>
</html>