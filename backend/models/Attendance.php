<?php
require_once __DIR__ . '/../config/database.php';

class Attendance {
    private $conn;
    private $table = 'attendance';

    public $id;
    public $student_id;
    public $date;
    public $status;
    public $remarks;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Mark Attendance (Insert or Update)
    public function mark($student_id, $date, $status, $company_id = null, $remarks = '') {
        // Upsert logic: If record exists for (student_id, date, company_id), update it.
        // Note: New unique key is (student_id, date, company_id)
        
        $query = "INSERT INTO " . $this->table . " (student_id, date, status, company_id, remarks) 
                  VALUES (:student_id, :date, :status, :company_id, :remarks)
                  ON DUPLICATE KEY UPDATE status = :status_update, remarks = :remarks_update";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':company_id', $company_id);
        $stmt->bindParam(':remarks', $remarks);
        
        // For Update part
        $stmt->bindParam(':status_update', $status);
        $stmt->bindParam(':remarks_update', $remarks);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Get Attendance Log for a specific Date & Company
    public function getLog($date, $company_id = null) {
        $query = "SELECT DISTINCT u.id as student_id, u.name, u.email, s.course, s.batch, a.status, a.remarks
                  FROM students s
                  JOIN users u ON s.user_id = u.id ";

        // If company_id is provided, we ONLY show students who applied to any job of this company.
        if ($company_id) {
            $query .= "JOIN applications app ON app.student_id = u.id
                       JOIN jobs j ON app.job_id = j.id AND j.company_id = :company_id "; // Filter by company
        }
        
        $query .= "LEFT JOIN " . $this->table . " a ON s.user_id = a.student_id AND a.date = :date ";
        
        if ($company_id) {
            $query .= "AND a.company_id = :company_id_join ";
        } else {
             $query .= "AND a.company_id IS NULL "; 
        }

        $query .= "WHERE s.verification_status = 'verified' ORDER BY u.name ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date', $date);
        
        if ($company_id) {
            $stmt->bindParam(':company_id', $company_id);
            $stmt->bindParam(':company_id_join', $company_id);
        }
        
        $stmt->execute();

        return $stmt;
    }

    // Get Student's own attendance history
    public function getStudentHistory($student_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE student_id = :student_id ORDER BY date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt;
    }
}
?>
