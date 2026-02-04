<?php
require_once __DIR__ . '/ErrorHandler.php';

class Response {
    public static function json($data, $statusCode = 200) {
        // Attempt to clear any previous output (e.g. Warnings) to ensure valid JSON
        if (ob_get_length()) ob_clean();

        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    public static function error($message, $statusCode = 400) {
        self::json(['success' => false, 'message' => $message], $statusCode);
    }

    public static function success($data = [], $message = 'Success') {
        self::json(array_merge(['success' => true, 'message' => $message], $data), 200);
    }

    public static function cors() {
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
        
        $method = $_SERVER['REQUEST_METHOD'] ?? '';

        if ($method == 'OPTIONS') {
            http_response_code(200);
            exit;
        }
    }
}

// Initialize CORS on include
Response::cors();
