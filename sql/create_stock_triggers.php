<?php
require_once '../connect.php';

try {
    $conn->begin_transaction();

    // Drop existing triggers if they exist
    $conn->query("DROP TRIGGER IF EXISTS after_restocking_insert");
    $conn->query("DROP TRIGGER IF EXISTS after_restocking_update");

    // Create trigger for INSERT
    $create_insert_trigger = "
    CREATE TRIGGER after_restocking_insert 
    AFTER INSERT ON restocking
    FOR EACH ROW
    BEGIN
        UPDATE products p
        SET 
            stock = (
                SELECT COALESCE(SUM(current_stock), 0)
                FROM restocking r
                WHERE r.product_id = p.id
                AND STR_TO_DATE(r.expiration_date, '%Y-%m-%d') >= CURDATE()
            ),
            price = (
                SELECT final_price
                FROM restocking r2
                WHERE r2.product_id = p.id
                AND STR_TO_DATE(r2.expiration_date, '%Y-%m-%d') >= CURDATE()
                ORDER BY r2.restock_date DESC, r2.id DESC
                LIMIT 1
            ),
            expiry_date = (
                SELECT expiration_date
                FROM restocking r3
                WHERE r3.product_id = p.id
                AND STR_TO_DATE(r3.expiration_date, '%Y-%m-%d') >= CURDATE()
                ORDER BY r3.restock_date DESC, r3.id DESC
                LIMIT 1
            ),
            stock_status = CASE 
                WHEN (
                    SELECT COALESCE(SUM(current_stock), 0)
                    FROM restocking r4
                    WHERE r4.product_id = p.id
                    AND STR_TO_DATE(r4.expiration_date, '%Y-%m-%d') >= CURDATE()
                ) <= 5 THEN 'Critical Stock'
                ELSE 'Sufficient'
            END
        WHERE p.id = NEW.product_id;
    END;";

    // Create trigger for UPDATE
    $create_update_trigger = "
    CREATE TRIGGER after_restocking_update
    AFTER UPDATE ON restocking
    FOR EACH ROW
    BEGIN
        UPDATE products p
        SET 
            stock = (
                SELECT COALESCE(SUM(current_stock), 0)
                FROM restocking r
                WHERE r.product_id = p.id
                AND STR_TO_DATE(r.expiration_date, '%Y-%m-%d') >= CURDATE()
            ),
            price = (
                SELECT final_price
                FROM restocking r2
                WHERE r2.product_id = p.id
                AND STR_TO_DATE(r2.expiration_date, '%Y-%m-%d') >= CURDATE()
                ORDER BY r2.restock_date DESC, r2.id DESC
                LIMIT 1
            ),
            expiry_date = (
                SELECT expiration_date
                FROM restocking r3
                WHERE r3.product_id = p.id
                AND STR_TO_DATE(r3.expiration_date, '%Y-%m-%d') >= CURDATE()
                ORDER BY r3.restock_date DESC, r3.id DESC
                LIMIT 1
            ),
            stock_status = CASE 
                WHEN (
                    SELECT COALESCE(SUM(current_stock), 0)
                    FROM restocking r4
                    WHERE r4.product_id = p.id
                    AND STR_TO_DATE(r4.expiration_date, '%Y-%m-%d') >= CURDATE()
                ) <= 5 THEN 'Critical Stock'
                ELSE 'Sufficient'
            END
        WHERE p.id = NEW.product_id;
    END;";

    // Create the triggers
    if ($conn->multi_query($create_insert_trigger . $create_update_trigger)) {
        do {
            // Handle multiple results
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
    }

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Triggers created successfully']);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>