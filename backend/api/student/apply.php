<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Application.php';

Auth::requireRole('student');

$application = new Application();
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->job_id)) {
    $application->job_id = $data->job_id;
    $application->student_id = $_SESSION['user_id'];

    if ($application->hasApplied()) {
        Response::error('You have already applied for this job');
    }

    if ($application->apply()) {
        Response::success([], 'Application submitted successfully');
    } else {
        Response::error('Failed to apply');
    }
} else {
    Response::error('Job ID is required');
}
