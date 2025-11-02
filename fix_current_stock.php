<?php
include 'connect.php';

header('Content-Type: application/json');

try {
    $conn->begin_transaction();

    // Fix current_stock to match restock_quantity where it's 0
    $update_sql = "
        UPDATE restocking 
        SET current_stock = restock_quantity 
        WHERE current_stock = 0 
        AND restock_quantity > 0
        AND STR_TO_DATE(expiration_date, '%Y-%m-%d') >= CURDATE()
    ";
    
    $update = $conn->prepare($update_sql);
    if (!$update->execute()) {
        throw new Exception("Failed to update current stock: " . $conn->error);
    }

    $rows_updated = $update->affected_rows;

    // Also modify the insert trigger to ensure this doesn't happen again
    $trigger_sql = "
        CREATE TRIGGER IF NOT EXISTS set_current_stock_on_insert 
        BEFORE INSERT ON restocking
        FOR EACH ROW
        BEGIN
            SET NEW.current_stock = NEW.restock_quantity;
        END
    ";

    if (!$conn->query($trigger_sql)) {
        throw new Exception("Failed to create trigger: " . $conn->error);
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => "Fixed current_stock values for $rows_updated records and created prevention trigger",
        'rows_updated' => $rows_updated
    ]);

} catch (Exception $e) {
    if ($conn->ping()) {
        $conn->rollback();
    }
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn) && $conn->ping()) {
        $conn->close();
    }
}
?>