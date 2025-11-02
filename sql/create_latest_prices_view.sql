CREATE OR REPLACE VIEW latest_product_prices AS
SELECT 
    r1.product_id,
    r1.final_price
FROM restocking r1
INNER JOIN (
    SELECT product_id, MAX(restock_date) as latest_date
    FROM restocking
    GROUP BY product_id
) r2 ON r1.product_id = r2.product_id AND r1.restock_date = r2.latest_date;