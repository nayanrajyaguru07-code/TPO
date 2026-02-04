<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../config/database.php';

// Auth Check
Auth::requireRole(['admin', 'superadmin']);

$database = new Database();
$conn = $database->connect();

// Stats to fetch:
// 1. Total Companies
// 2. Total Jobs (Open)
// 3. Total Students (Verified vs Pending)
// 4. Today's Attendance (Present vs Absent)

try {
    // 1. Companies
    $stmt = $conn->query("SELECT COUNT(*) as count FROM companies");
    $companies = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // 2. Jobs
    $stmt = $conn->query("SELECT COUNT(*) as count FROM jobs WHERE status = 'open'");
    $jobs = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // 3. Students
    $stmt = $conn->query("SELECT 
                            COUNT(*) as total,
                            SUM(CASE WHEN verification_status = 'verified' THEN 1 ELSE 0 END) as verified,
                            SUM(CASE WHEN verification_status = 'pending' THEN 1 ELSE 0 END) as pending
                          FROM students");
    $studentStats = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$studentStats) {
        $studentStats = ['total' => 0, 'verified' => 0, 'pending' => 0];
    }

    // 4. Attendance (Today)
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT 
                                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late
                            FROM attendance WHERE date = :date");
    $stmt->bindParam(':date', $today);
    $stmt->execute();
    $attendance = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$attendance) {
        $attendance = ['present' => 0, 'absent' => 0, 'late' => 0];
    }

    // 5. Placements
    $stmt = $conn->query("SELECT 
                            (SELECT COUNT(DISTINCT student_id) FROM applications WHERE status = 'selected') as total_placed,
                            (SELECT COUNT(DISTINCT student_id) FROM applications) as unique_applicants
                          ");
    $placements = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$placements) {
        $placements = ['total_placed' => 0, 'unique_applicants' => 0];
    }

    Response::success([
        'companies' => $companies ?? 0,
        'jobs' => $jobs ?? 0,
        'students' => $studentStats,
        'attendance' => $attendance,
        'placements' => $placements
    ]);

} catch (Exception $e) {
    Response::error($e->getMessage());
}
?>
