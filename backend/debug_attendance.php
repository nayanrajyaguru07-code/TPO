<?php
// Mock Session
session_start();
$_SESSION['role'] = 'admin';
$_SESSION['user_id'] = 1;

require_once 'models/Attendance.php';

try {
    $att = new Attendance();
    echo "Attempting to fetch log for today...\n";
    $stmt = $att->getLog(date('Y-m-d'));
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "Success.\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
