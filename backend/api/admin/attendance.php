<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Attendance.php';

// Check Auth - Admin/Superadmin only
Auth::requireRole(['admin', 'superadmin']);

$attendance = new Attendance();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET'; // Safe default

if ($method === 'GET') {
    // ?date=YYYY-MM-DD&company_id=123
    $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    $company_id = isset($_GET['company_id']) && !empty($_GET['company_id']) ? $_GET['company_id'] : null;
    
    $stmt = $attendance->getLog($date, $company_id);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    Response::success([
        'date' => $date,
        'company_id' => $company_id,
        'logs' => $logs
    ]);

} elseif ($method === 'POST') {
    // Expect: { student_id: INT, date: DATE, status: ENUM, remarks: STRING, company_id: INT }
    $data = json_decode(file_get_contents("php://input"));

    if (empty($data->student_id) || empty($data->date) || empty($data->status)) {
        Response::error('Missing required fields (student_id, date, status)');
    }

    $remarks = $data->remarks ?? '';
    $company_id = !empty($data->company_id) ? $data->company_id : null;

    if ($attendance->mark($data->student_id, $data->date, $data->status, $company_id, $remarks)) {
        Response::success([], 'Attendance updated');
    } else {
        Response::error('Failed to update attendance');
    }

} else {
    Response::error('Method not allowed', 405);
}
?>
