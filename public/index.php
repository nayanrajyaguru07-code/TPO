<?php

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\SuperAdminController;
use App\Controllers\AdminController;
use App\Controllers\StudentController;

$router = new Router();

// Auth Routes
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'postLogin']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'postRegister']);
$router->get('/logout', [AuthController::class, 'logout']);

// Default route
$router->get('/', function() {
    header('Location: /login');
    exit;
});

// Super Admin Routes
$router->get('/superadmin/dashboard', [SuperAdminController::class, 'dashboard']);
$router->get('/superadmin/admins', [SuperAdminController::class, 'admins']);

// API Routes for Super Admin
$router->get('/api/stats', [SuperAdminController::class, 'getStats']);
$router->get('/api/admins', [SuperAdminController::class, 'listAdmins']);
$router->post('/api/admins', [SuperAdminController::class, 'createAdmin']);

// Placement Admin Routes
$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
$router->get('/admin/companies', [AdminController::class, 'companies']);
$router->get('/admin/jobs', [AdminController::class, 'jobs']);

// API Routes for Placement Admin
$router->get('/api/admin/stats', [AdminController::class, 'getStats']);
$router->get('/api/admin/companies', [AdminController::class, 'listCompanies']);
$router->post('/api/admin/companies', [AdminController::class, 'saveCompany']);
$router->get('/api/admin/jobs', [AdminController::class, 'listJobs']);
$router->post('/api/admin/jobs', [AdminController::class, 'saveJob']);

// Student Routes
$router->get('/student/dashboard', [StudentController::class, 'dashboard']);
$router->get('/student/profile', [StudentController::class, 'profile']);
$router->post('/student/profile', [StudentController::class, 'updateProfile']);
$router->get('/student/jobs', [StudentController::class, 'jobs']);
$router->get('/student/applications', [StudentController::class, 'applications']);

// API Routes for Student
$router->get('/api/student/stats', [StudentController::class, 'getStats']);
$router->get('/api/student/jobs', [StudentController::class, 'listJobs']);
$router->post('/api/student/apply', [StudentController::class, 'apply']);
$router->get('/api/student/applications', [StudentController::class, 'listApplications']);

$router->dispatch();
