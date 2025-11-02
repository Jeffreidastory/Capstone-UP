<?php
require_once '../connect.php';

try {
    // Check if status column exists
    $result = $conn->query("SHOW COLUMNS FROM restocking LIKE 'status'");
    
    // If status column doesn't exist, add it
    if ($result->num_rows == 0) {
        $sql = "ALTER TABLE restocking 
                ADD COLUMN status VARCHAR(20) DEFAULT 'completed' 
                AFTER expiration_date";
                
        if ($conn->query($sql)) {
            echo json_encode([
                'success' => true,
                'message' => 'Status column added successfully'
            ]);
        } else {
            throw new Exception("Error adding status column: " . $conn->error);
        }
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Status column already exists'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    $conn->close();
}
?>