ALTER TABLE products ADD COLUMN IF NOT EXISTS stock_status ENUM('out-of-stock', 'low-stock', 'sufficient', 'overstocked') DEFAULT 'sufficient';

-- Update existing products to have a default status
UPDATE products SET stock_status = 'sufficient' WHERE stock_status IS NULL;