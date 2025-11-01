<?php
// Include this at the top of your inventory section
$inventory_query = "
    SELECT p.*, 
           pc.name as category_name,
           CASE 
               WHEN p.stock <= 0 THEN 'Out of Stock'
               WHEN p.stock <= 10 THEN 'Low Stock'
               ELSE 'Sufficient'
           END as stock_status,
           r.expiration_date
    FROM products p
    LEFT JOIN product_categories pc ON p.category_id = pc.id
    LEFT JOIN (
        SELECT product_name, expiration_date
        FROM restocking
        WHERE id IN (
            SELECT MAX(id)
            FROM restocking
            GROUP BY product_name
        )
    ) r ON r.product_name = p.name
    ORDER BY p.name ASC
";

$inventory_result = mysqli_query($conn, $inventory_query);

if (!$inventory_result) {
    echo "<tr><td colspan='7' class='no-data'>Error loading inventory: " . mysqli_error($conn) . "</td></tr>";
} else if (mysqli_num_rows($inventory_result) > 0) {
    while ($product = mysqli_fetch_assoc($inventory_result)) {
        $status_class = strtolower(str_replace(' ', '-', $product['stock_status']));
        ?>
        <tr>
            <td>
                <?php if (!empty($product['image'])): ?>
                    <img src="../uploaded_img/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="product-image">
                <?php else: ?>
                    <span class="no-image">No Image</span>
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($product['name']); ?></td>
            <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
            <td><?php echo $product['stock'] . ' ' . htmlspecialchars($product['unit_measurement']); ?></td>
            <td>₱<?php echo number_format($product['price'], 2); ?></td>
            <td>
                <span class="status-badge <?php echo $status_class; ?>">
                    <?php echo $product['stock_status']; ?>
                </span>
            </td>
            <td>
                <button onclick="openStockModal(<?php echo $product['id']; ?>)" 
                        class="update-stock-btn">
                    Update Stock
                </button>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='7' class='no-data'>No products found</td></tr>";
}
?>