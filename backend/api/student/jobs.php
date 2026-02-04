<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Job.php';
require_once __DIR__ . '/../../models/Application.php';

Auth::requireRole('student');

// Allow all authenticated users to view jobs, but usually for students
$job = new Job();
$application = new Application();
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // If query param 'my_applications' is present, return applications instead of all jobs
        if (isset($_GET['my_applications'])) {
            $application->student_id = $_SESSION['user_id'];
            $stmt = $application->getStudentApplications();
            $apps = $stmt->fetchAll(PDO::FETCH_ASSOC);
            Response::success(['message' => $apps]);
        } else {
            // Return all open jobs with application status
            $stmt = $job->readForStudent($_SESSION['user_id']);
            $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            Response::success(['message' => $jobs]);
        }
        break;

    default:
        Response::error('Method not allowed', 405);
}
