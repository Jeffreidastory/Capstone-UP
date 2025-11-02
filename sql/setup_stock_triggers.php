<?php
include 'connect.php';

try {
    // Create trigger to ensure current_stock always matches restock_quantity on insert
    $trigger_sql = "
        DELIMITER //
        DROP TRIGGER IF EXISTS before_restocking_insert//
        CREATE TRIGGER before_restocking_insert 
        BEFORE INSERT ON restocking
        FOR EACH ROW 
        BEGIN
            SET NEW.current_stock = NEW.restock_quantity;
        END//
        DELIMITER ;
    ";

    // Create trigger to prevent current_stock from being set to 0 on update
    $update_trigger_sql = "
        DELIMITER //
        DROP TRIGGER IF EXISTS before_restocking_update//
        CREATE TRIGGER before_restocking_update
        BEFORE UPDATE ON restocking
        FOR EACH ROW 
        BEGIN
            IF NEW.current_stock = 0 AND OLD.current_stock > 0 AND NEW.restock_quantity > 0 THEN
                SET NEW.current_stock = NEW.restock_quantity;
            END IF;
        END//
        DELIMITER ;
    ";

    if ($conn->multi_query($trigger_sql . $update_trigger_sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Stock protection triggers created successfully'
        ]);
    } else {
        throw new Exception($conn->error);
    }

} catch (Exception $e) {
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