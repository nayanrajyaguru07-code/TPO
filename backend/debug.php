<?php
// backend/debug.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html');

echo "<h1>PMS Backend Debugger</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Try File Inclusions
echo "<h2>1. File Paths Test</h2>";
$dbPath = __DIR__ . '/config/database.php';
if (file_exists($dbPath)) {
    echo "✅ database.php found at: " . htmlspecialchars($dbPath) . "<br>";
    require_once $dbPath;
} else {
    echo "❌ database.php NOT found at: " . htmlspecialchars($dbPath) . "<br>";
    exit("Cannot proceed without database.php");
}

// Try Database Connection
echo "<h2>2. Database Connection Test</h2>";
echo "Attempting to connect to MySQL...<br>";

try {
    $db = new Database();
    // Use reflection to access private properties if needed, or just call connect
    // But since connect() echoes JSON on error and exits, we need to temporarily modify behavior or catch output?
    // Wait, connect() has try-catch now that exits.
    // If I call $db->connect(), it might exit script if it fails.
    // Let's manually duplicate connection logic here to see raw error.
    
    $host = 'localhost';
    $db_name = 'pms_db';
    $username = 'root';
    $password = ''; // Default XAMPP

    echo "Host: $host<br>";
    echo "DB Name: $db_name<br>";
    echo "User: $username<br>";
    
    $dsn = "mysql:host=$host;dbname=$db_name";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ <strong style='color:green'>Connection Successful!</strong><br>";
    echo "Database '$db_name' is accessible.<br>";

} catch(PDOException $e) {
    echo "❌ <strong style='color:red'>Connection FAILED:</strong> " . $e->getMessage() . "<br>";
    echo "<hr>";
    echo "<h3>Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li>Is XAMPP MySQL running? (Green in Control Panel)</li>";
    echo "<li>Did you import 'sql/pms_schema.sql' via phpMyAdmin?</li>";
    echo "<li>Does your MySQL 'root' user have a password? (Update backend/config/database.php if so)</li>";
    echo "<li>Is MySQL running on port 3306?</li>";
    echo "</ul>";
}
?>
