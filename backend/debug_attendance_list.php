<?php
require_once __DIR__ . '/config/database.php';

$database = new Database();
$conn = $database->connect();

echo "--- Debugging Attendance List ---\n";

// 1. Check Total Students
$stmt = $conn->query("SELECT COUNT(*) FROM students");
echo "Total Students: " . $stmt->fetchColumn() . "\n";

// 2. Check Verified Students
$stmt = $conn->query("SELECT id, user_id, verification_status FROM students");
echo "Student Statuses:\n";
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);

// 3. Test the exact Query from Attendance.php
$date = date('Y-m-d');
echo "\nTesting Attendance Query for Date: $date\n";
$query = "SELECT u.id as student_id, u.name, u.email, s.course, s.batch, a.status, a.remarks
          FROM students s
          JOIN users u ON s.user_id = u.id
          LEFT JOIN attendance a ON s.user_id = a.student_id AND a.date = '$date'
          WHERE s.verification_status = 'verified'
          ORDER BY u.name ASC";

$stmt = $conn->query($query);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Query Results Count: " . count($results) . "\n";
print_r($results);
?>
