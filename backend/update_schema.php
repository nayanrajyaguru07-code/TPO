<?php
require_once __DIR__ . '/config/database.php';

$database = new Database();
$db = $database->connect();

try {
    // Add is_verified
    $sql = "ALTER TABLE students ADD COLUMN IF NOT EXISTS is_verified BOOLEAN DEFAULT 0";
    $db->exec($sql);
    echo "Added is_verified column.\n";

    // Add verification_status
    $sql = "ALTER TABLE students ADD COLUMN IF NOT EXISTS verification_status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending'";
    $db->exec($sql);
    echo "Added verification_status column.\n";

    // Add rejection_reason
    $sql = "ALTER TABLE students ADD COLUMN IF NOT EXISTS rejection_reason TEXT DEFAULT NULL";
    $db->exec($sql);
    echo "Added rejection_reason column.\n";

    echo "Database schema updated successfully.";

} catch (PDOException $e) {
    echo "Error updating schema: " . $e->getMessage();
}
?>
