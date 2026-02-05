<?php
include 'db.php';

// Add login_count column if it doesn't exist
$sql = "SHOW COLUMNS FROM users LIKE 'login_count'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    $alter_sql = "ALTER TABLE users ADD COLUMN login_count INT DEFAULT 0";
    if ($conn->query($alter_sql) === TRUE) {
        echo "Table updated successfully: Added login_count column.";
    } else {
        echo "Error updating table: " . $conn->error;
    }
} else {
    echo "Column login_count already exists.";
}
?>
