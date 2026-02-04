<?php
// Mock Environment for API Execution
session_start();
$_SESSION['role'] = 'admin';
$_SESSION['user_id'] = 1;
$_SESSION['email'] = 'admin@pms.com';
$_SESSION['name'] = 'Admin User';

// Mock Request
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['date'] = date('Y-m-d');

// Enable error capture
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "--- Simulating GET api/admin/attendance.php ---\n";
try {
    ob_start();
    include 'api/admin/attendance.php';
    $output = ob_get_clean();
    echo "API Response: $output\n";
    
    $json = json_decode($output, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "INVALID JSON: " . json_last_error_msg() . "\n";
    } else {
        echo "VALID JSON.\n";
    }

} catch (Throwable $t) {
    echo "FATAL EXCEPTION: " . $t->getMessage() . "\n";
}
?>
