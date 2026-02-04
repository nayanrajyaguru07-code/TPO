<?php
require_once __DIR__ . '/../../core/Response.php';
require_once __DIR__ . '/../../core/Auth.php';
require_once __DIR__ . '/../../models/Company.php';

// Auth Check (Super Admin or Admin)
Auth::requireRole(['admin', 'superadmin']);

$company = new Company();
$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $stmt = $company->read();
        $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Response::success(['message' => $companies]);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->name)) {
            $company->name = $data->name;
            $company->description = $data->description ?? '';
            $company->website = $data->website ?? '';
            $company->created_by = $_SESSION['user_id'];

            if($company->create()) {
                Response::success([], 'Company created');
            } else {
                Response::error('Failed to create company');
            }
        } else {
            Response::error('Name is required');
        }

        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id) && !empty($data->name)) {
            $company->id = $data->id;
            $company->name = $data->name;
            $company->description = $data->description ?? '';
            $company->website = $data->website ?? '';

            if($company->update()) {
                Response::success([], 'Company updated');
            } else {
                Response::error('Failed to update company');
            }
        } else {
            Response::error('ID and Name are required');
        }
        break;

    case 'DELETE':
        // Check for ID in query param
        if(isset($_GET['id'])) {
            $company->id = $_GET['id'];
            if($company->delete()) {
                Response::success([], 'Company deleted');
            } else {
                Response::error('Failed to delete company');
            }
        } else {
            Response::error('ID required');
        }
        break;

    default:
        Response::error('Method not allowed', 405);
}
