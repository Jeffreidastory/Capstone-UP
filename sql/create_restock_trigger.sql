DELIMITER //

CREATE TRIGGER after_restock_update
AFTER UPDATE ON restocking
FOR EACH ROW
BEGIN
    -- Only process when status changes to completed
    IF NEW.status = 'completed' AND OLD.status != 'completed' THEN
        -- Update stock in products table
        UPDATE products p
        SET p.stock = p.stock + NEW.restock_quantity,
            p.price = NEW.final_price -- Update to latest price
        WHERE p.id = NEW.product_id;
        
        -- Add record to stock history
        INSERT INTO stock_history 
        (product_id, type, quantity, previous_stock, new_stock)
        VALUES (
            NEW.product_id,
            'stock_in', 
            NEW.restock_quantity,
            (SELECT stock FROM products WHERE id = NEW.product_id),
            (SELECT stock FROM products WHERE id = NEW.product_id) + NEW.restock_quantity
        );
    END IF;
END//

DELIMITER ;