<?php
require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // 1. Add company_id column if not exists
    $check = $db->query("SHOW COLUMNS FROM attendance LIKE 'company_id'");
    if ($check->rowCount() == 0) {
        $db->exec("ALTER TABLE attendance ADD COLUMN company_id INT NULL AFTER date");
        $db->exec("ALTER TABLE attendance ADD CONSTRAINT fk_attendance_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE");
        echo "Added company_id column.\n";
    }

    // 2. Drop old unique key and add new one
    // Trying to drop 'unique_attendance' might fail if it doesn't exist, so catch error or check first.
    // However, in MySQL, checking constraints is verbose. We'll try to drop and catch.
    try {
        $db->exec("ALTER TABLE attendance DROP INDEX unique_attendance");
        echo "Dropped old unique index.\n";
    } catch (PDOException $e) {
        // Index might not exist or verify name
        echo "Info: " . $e->getMessage() . "\n";
    }

    $db->exec("ALTER TABLE attendance ADD CONSTRAINT unique_attendance_company UNIQUE (student_id, date, company_id)");
    echo "Added new unique constraint (student_id, date, company_id).\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
