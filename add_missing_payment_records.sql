-- Add missing payment records for testing orders
-- Using reference data from order 121

SET @ewallet_col = 'e-wallet';

-- Order 124
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (124, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 125
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (125, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 126
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (126, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 127
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (127, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 128
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (128, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 129
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (129, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 130
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (130, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 131
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (131, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 132
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (132, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 133 (cancelled)
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (133, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());

-- Order 134
INSERT INTO payment_records (order_id, `e-wallet`, reference_number, payment_proof, payment_status, created_at, updated_at) 
VALUES (134, 'GCash', '96345 5654654', 'payment_121_1761396696.png', 'pending_verification', NOW(), NOW());
