<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../config/database.php';

// Auth Check (Super Admin or Admin)
Auth::requireRole(['admin', 'superadmin']);

// Fetch all students (users with role student + profile details)
$database = new Database();
$db = $database->connect();

$query = "SELECT u.id, u.name, u.email, s.course, s.batch, s.cgpa, s.pending_cgpa, s.id as student_id, s.verification_status 
          FROM users u 
          LEFT JOIN students s ON u.id = s.user_id 
          WHERE u.role = 'student'
          ORDER BY u.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

Response::success(['message' => $students]);
