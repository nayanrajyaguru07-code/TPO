<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Student.php';

// Auth Check (Super Admin or Admin)
Auth::requireRole(['admin', 'superadmin']);

try {
    $student = new Student();
    $rawInput = file_get_contents("php://input");
    $data = json_decode($rawInput);

    if (json_last_error() !== JSON_ERROR_NONE) {
        Response::error('Invalid JSON Input: ' . json_last_error_msg());
    }

    if (!$data) {
        Response::error('No data received');
    }

    if (!empty($data->ids) && !empty($data->status)) {
        // Bulk verify
        if ($student->bulkVerify($data->ids, $data->status)) {
            Response::success([], 'Students updated successfully');
        } else {
            Response::error('Failed to update students');
        }
    } elseif (!empty($data->id) && !empty($data->action) && $data->action === 'approve_cgpa') {
         // Approve CGPA specific action
         if ($student->approveCGPA($data->id)) {
             Response::success([], 'CGPA Request Approved');
         } else {
             Response::error('Failed to approve CGPA');
         }
    } elseif (!empty($data->id) && !empty($data->status)) {
        // Single verify
        $student->id = $data->id;
        $reason = $data->reason ?? null;

        if ($student->verify($data->status, $reason)) {
            Response::success([], 'Student updated successfully');
        } else {
            Response::error('Failed to update student');
        }   
    } else {
        Response::error('Incomplete data.');
    }

} catch (Exception $e) {
    Response::error('Server Error: ' . $e->getMessage(), 500);
}
