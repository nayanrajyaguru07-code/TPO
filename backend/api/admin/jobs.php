<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Job.php';

// Auth Check (Super Admin or Admin)
Auth::requireRole(['admin', 'superadmin']);

$job = new Job();
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $stmt = $job->read();
        $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Response::success(['message' => $jobs]);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->company_id) && !empty($data->title)) {
            $job->company_id = $data->company_id;
            $job->title = $data->title;
            $job->description = $data->description ?? '';
            $job->criteria = $data->criteria ?? '';
            $job->location = $data->location ?? '';
            $job->salary = $data->salary ?? '';

            if($job->create()) {
                Response::success([], 'Job posted successfully');
            } else {
                Response::error('Failed to post job');
            }
        } else {
            Response::error('Inefficient data');
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id) && !empty($data->title)) {
            $job->id = $data->id;
            $job->title = $data->title;
            $job->description = $data->description ?? '';
            $job->criteria = $data->criteria ?? '';
            $job->location = $data->location ?? '';
            $job->salary = $data->salary ?? '';
            $job->status = $data->status ?? 'open';

            if($job->update()) {
                Response::success([], 'Job updated');
            } else {
                Response::error('Failed to update job');
            }
        } else {
            Response::error('ID and Title are required');
        }
        break;

    default:
        Response::error('Method not allowed', 405);
}
