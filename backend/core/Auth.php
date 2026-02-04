<?php

class Auth {
    
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user) {
        self::startSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
    }

    public static function logout() {
        self::startSession();
        session_unset();
        session_destroy();
    }

    public static function user() {
        self::startSession();
        if (isset($_SESSION['user_id'])) {
            return [
                'id' => $_SESSION['user_id'],
                'role' => $_SESSION['role'],
                'name' => $_SESSION['name'],
                'email' => $_SESSION['email']
            ];
        }
        return null;
    }

    // Middleware to check if user is authenticated
    public static function requireLogin() {
        self::startSession();
        if (!isset($_SESSION['user_id'])) {
            Response::error('Unauthorized', 401);
        }
    }

    // Middleware to check specific role
    public static function requireRole($roles) {
        self::requireLogin();
        
        $currentRole = $_SESSION['role'] ?? '';
        
        // Convert string to array for easier checking
        if (is_string($roles)) {
            $roles = [$roles];
        }

        if (!in_array($currentRole, $roles)) {
            Response::error('Forbidden: Access Denied', 403);
        }
    }
}
