<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/User.php';

$user = new User();
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->email) && !empty($data->password)) {
    $user->email = $data->email;

    if ($user->emailExists()) {
        if (password_verify($data->password, $user->password)) {
            
            // Start Session
            Auth::login([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]);

            Response::success([
                'role' => $user->role,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email
                ]
            ], 'Login successful');
        } else {
            Response::error('Invalid credentials', 401);
        }
    } else {
        Response::error('Invalid credentials', 401);
    }
} else {
    Response::error('Incomplete data');
}
