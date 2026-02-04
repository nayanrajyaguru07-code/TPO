<?php
require_once 'config/database.php';

$db = new Database();
$conn = $db->connect();

echo json_encode([
    'success' => true,
    'message' => 'DB Connected Successfully'
]);
