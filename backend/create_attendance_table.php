<?php
require_once __DIR__ . '/config/database.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    $query = "
    CREATE TABLE IF NOT EXISTS attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        date DATE NOT NULL,
        status ENUM('present', 'absent', 'late') NOT NULL DEFAULT 'absent',
        remarks TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_attendance (student_id, date)
    );
    ";

    $db->exec($query);
    echo "Attendance table created successfully.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
