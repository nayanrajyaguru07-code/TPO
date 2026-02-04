<?php
require_once __DIR__ . '/../config/database.php';

class Application {
    private $conn;
    private $table = 'applications';

    public $id;
    public $job_id;
    public $student_id;
    public $status;
    public $applied_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function apply() {
        // Check if already applied
        if ($this->hasApplied()) {
            return false;
        }

        $query = 'INSERT INTO ' . $this->table . ' (job_id, student_id) VALUES (:job_id, :student_id)';
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':job_id', $this->job_id);
        $stmt->bindParam(':student_id', $this->student_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function hasApplied() {
        $query = 'SELECT id FROM ' . $this->table . ' WHERE job_id = :job_id AND student_id = :student_id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':job_id', $this->job_id);
        $stmt->bindParam(':student_id', $this->student_id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    // Get jobs a student has applied to
    public function getStudentApplications() {
        $query = 'SELECT a.id, a.status, a.applied_at, j.title, j.salary, c.name as company_name 
                  FROM ' . $this->table . ' a
                  JOIN jobs j ON a.job_id = j.id
                  JOIN companies c ON j.company_id = c.id
                  WHERE a.student_id = ?
                  ORDER BY a.applied_at DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->student_id);
        $stmt->execute();
        return $stmt;
    }

    // Get applicants for a job (for Admin)
    public function getJobApplicants($job_id) {
        $query = 'SELECT a.id, a.status, u.name, u.email, s.resume_url 
                  FROM ' . $this->table . ' a
                  JOIN users u ON a.student_id = u.id
                  JOIN students s ON u.id = s.user_id
                  WHERE a.job_id = ?';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $job_id);
        $stmt->execute();
        return $stmt;
    }

    public function getPlacementStats() {
        // Stats per Company: Company Name, Jobs Posted, Students Applied (Unique), Selected (Placed)
        $query = "SELECT c.id, c.name, 
                         COUNT(DISTINCT j.id) as total_jobs,
                         COUNT(a.id) as total_applications,
                         SUM(CASE WHEN a.status = 'selected' THEN 1 ELSE 0 END) as total_placed
                  FROM companies c
                  LEFT JOIN jobs j ON c.id = j.company_id
                  LEFT JOIN applications a ON j.id = a.job_id
                  GROUP BY c.id
                  ORDER BY total_placed DESC, total_applications DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    // Get Applicants for a specific Company (to show in the Modal)
    public function getCompanyApplicants($company_id) {
         $query = "SELECT a.id as application_id, u.name, u.email, j.title as job_title, a.status
                   FROM applications a
                   JOIN jobs j ON a.job_id = j.id
                   JOIN users u ON a.student_id = u.id
                   WHERE j.company_id = :company_id
                   ORDER BY u.name ASC";
         $stmt = $this->conn->prepare($query);
         $stmt->bindParam(':company_id', $company_id);
         $stmt->execute();
         return $stmt;
    }

    public function markPlaced($application_id) {
        $query = "UPDATE " . $this->table . " SET status = 'selected' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $application_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
