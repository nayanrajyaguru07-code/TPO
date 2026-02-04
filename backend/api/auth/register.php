<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../models/User.php';

// Instantiate User
$user = new User();

// Get raw posted data
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name) && !empty($data->email) && !empty($data->password)) {
    
    $user->email = $data->email;

    if ($user->emailExists()) {
        Response::error('Email already exists');
    }

    $user->name = $data->name;
    $user->password = password_hash($data->password, PASSWORD_DEFAULT);
    
    // Default role is student if not specified, but allow input now
    $role = $data->role ?? 'student';
    $allowed_roles = ['student', 'admin', 'superadmin']; // Allow dev registration
    
    if (in_array($role, $allowed_roles)) {
        $user->role = $role;
    } else {
        $user->role = 'student';
    }

    if ($user->create()) {
        Response::success([], 'User registered successfully');
    } else {
        Response::error('User could not be created');
    }

} else {
    Response::error('Incomplete data');
}
