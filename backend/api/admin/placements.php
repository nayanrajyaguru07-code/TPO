<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Application.php';

Auth::requireRole(['admin', 'superadmin']);

$app = new Application();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // If company_id is provided, fetch applicants for that company
    if (isset($_GET['company_id'])) {
        $stmt = $app->getCompanyApplicants($_GET['company_id']);
        $applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Response::success(['message' => $applicants]);
    } else {
        // Otherwise, fetch general stats
        $stmt = $app->getPlacementStats();
        $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Response::success(['message' => $stats]);
    }

} elseif ($method === 'POST') {
    // Mark as Placed
    $data = json_decode(file_get_contents("php://input"));

    if (empty($data->application_ids) || !is_array($data->application_ids)) {
        Response::error('Invalid data. Expected array of application_ids.');
    }

    $successCount = 0;
    foreach ($data->application_ids as $id) {
        if ($app->markPlaced($id)) {
            $successCount++;
        }
    }

    if ($successCount > 0) {
        Response::success([], "$successCount students marked as placed.");
    } else {
        Response::error('Failed to update status.');
    }

} else {
    Response::error('Method not allowed', 405);
}
?>
