<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Student.php';

Auth::requireRole('student');

$student = new Student();
$student->user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $profile = $student->getProfile();
        if ($profile) {
            Response::success($profile);
        } else {
            // Profile pending
            Response::success([], 'Profile incomplete');
        }
        break;

    case 'POST':
        // Handle Form Data (Multipart)
        $course = $_POST['course'] ?? '';
        $batch = $_POST['batch'] ?? '';
        $cgpa = $_POST['cgpa'] ?? 0;
        $skills = $_POST['skills'] ?? '';
        
        $resumeUrl = '';

        // Handle File Upload
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../../uploads/resumes/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileExt = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
            if ($fileExt !== 'pdf') {
                Response::error('Only PDF files are allowed for resumes.');
                exit;
            }

            $fileName = 'resume_' . $_SESSION['user_id'] . '_' . time() . '.pdf';
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['resume']['tmp_name'], $targetPath)) {
                // Save relative path or full URL
                $resumeUrl = '/uploads/resumes/' . $fileName;
            } else {
                Response::error('Failed to upload resume file.');
                exit;
            }
        } else {
             // Keep existing URL if not uploaded, or handle empty? 
             // We need to fetch existing profile to keep old resume if new one isn't uploaded.
             // For now, if empty, we might not update it in the model? 
             // Let's check model logic. Model updates whatever is in $this->resume_url.
             // We should fetch existing profile first if we want to preserve it.
             $existingProfile = $student->getProfile();
             if ($existingProfile && !empty($existingProfile['resume_url'])) {
                 $resumeUrl = $existingProfile['resume_url'];
             }
        }

        $student->course = $course;
        $student->batch = $batch;
        $student->cgpa = $cgpa;
        $student->skills = $skills;
        $student->resume_url = $resumeUrl;

        if($student->updateProfile()) {
            Response::success([], 'Profile updated successfully');
        } else {
            Response::error('Failed to update profile');
        }
        break;

    default:
        Response::error('Method not allowed', 405);
}
