<?php
// Prevent HTML error output
ini_set('display_errors', 0);
error_reporting(E_ALL);

class ErrorHandler {
    public static function handleException($t) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Internal Server Error',
            'error' => $t->getMessage(),
            'file' => basename($t->getFile()),
            'line' => $t->getLine()
        ]);
        exit;
    }

    public static function handleError($errno, $errstr, $errfile, $errline) {
        // Convert warnings/notices to JSON response if they are fatal enough or if we want strictness
        // For now, let's log them and NOT break the JSON output if possible, 
        // OR return 500 if it's critical. 
        // A simple way is to throw an ErrorException to be caught by handleException
        throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
    }
}

set_exception_handler(['ErrorHandler', 'handleException']);
set_error_handler(['ErrorHandler', 'handleError']);
?>
