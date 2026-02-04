<?php
session_start();
$_SESSION['role'] = 'admin';
$_SESSION['user_id'] = 1;
$_SERVER['REQUEST_METHOD'] = 'POST';

// Include the target file. 
// It will read from php://input, which comes from our pipe.
require 'api/admin/verify_students.php';
?>
