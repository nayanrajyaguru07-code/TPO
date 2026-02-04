<?php
require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    $stmt = $db->query("DESCRIBE students");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo json_encode(['columns' => $columns]);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
