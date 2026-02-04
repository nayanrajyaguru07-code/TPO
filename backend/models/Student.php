<?php
require_once __DIR__ . '/../config/database.php';

class Student {
    private $conn;
    private $table = 'students';

    public $id;
    public $user_id;
    public $course;
    public $batch;
    public $cgpa;
    public $skills;
    public $resume_url;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function updateProfile() {
        // Check if student record exists for this user
        $checkQuery = 'SELECT id, cgpa FROM ' . $this->table . ' WHERE user_id = :user_id';
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':user_id', $this->user_id);
        $checkStmt->execute();

        $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update
            $query = 'UPDATE ' . $this->table . ' 
                      SET course = :course, batch = :batch, skills = :skills, resume_url = :resume_url';
            
            // Check if CGPA changed
            if ($this->cgpa != $existing['cgpa']) {
                $query .= ', pending_cgpa = :cgpa'; // Save to pending_cgpa
            }
            
            $query .= ' WHERE user_id = :user_id';
            
        } else {
            // Insert (New Profile) - Direct CGPA update allowed for first time? 
            // Or should it be pending too? Let's say first time is allowed or pending.
            // User requirement implies modification needs approval. First time entry might be trusted or verified later.
            // Let's allow first time entry to be set directly, subsequent updates to be pending.
            // Actually, for better security, maybe first time is set directly but still needs verification (is_verified handle that).
            // So for INSERT we can set cgpa directly.
            $query = 'INSERT INTO ' . $this->table . ' (user_id, course, batch, cgpa, skills, resume_url)
                      VALUES (:user_id, :course, :batch, :cgpa, :skills, :resume_url)';
        }

        $stmt = $this->conn->prepare($query);

        $this->course = htmlspecialchars(strip_tags($this->course));
        $this->batch = htmlspecialchars(strip_tags($this->batch));
        $this->cgpa = htmlspecialchars(strip_tags($this->cgpa));
        $this->skills = htmlspecialchars(strip_tags($this->skills));
        $this->resume_url = htmlspecialchars(strip_tags($this->resume_url));

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':course', $this->course);
        $stmt->bindParam(':batch', $this->batch);
        
        // Only bind :cgpa if we are updating it (either as cgpa or pending_cgpa)
        if (!$existing || $this->cgpa != $existing['cgpa']) {
             $stmt->bindParam(':cgpa', $this->cgpa);
        }
        
        $stmt->bindParam(':skills', $this->skills);
        $stmt->bindParam(':resume_url', $this->resume_url);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function approveCGPA($student_id) {
        $query = 'UPDATE ' . $this->table . ' 
                  SET cgpa = pending_cgpa, pending_cgpa = NULL 
                  WHERE id = :id AND pending_cgpa IS NOT NULL';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $student_id);
        return $stmt->execute();
    }

    public function getProfile() {
        $query = 'SELECT s.*, u.name, u.email FROM ' . $this->table . ' s
                  RIGHT JOIN users u ON s.user_id = u.id
                  WHERE u.id = ?';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verify Single Student
    public function verify($status, $reason = null) {
        $query = 'UPDATE ' . $this->table . ' 
                  SET is_verified = :is_verified, 
                      verification_status = :status, 
                      rejection_reason = :reason 
                  WHERE id = :id';
        
        $stmt = $this->conn->prepare($query);

        $is_verified = ($status === 'verified') ? 1 : 0;
        $reason = ($status === 'rejected') ? $reason : null;

        $stmt->bindParam(':is_verified', $is_verified);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':reason', $reason);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Bulk Verify
    public function bulkVerify($ids, $status) {
        if (empty($ids)) return false;

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $query = "UPDATE " . $this->table . " 
                  SET is_verified = ?, 
                      verification_status = ? 
                  WHERE id IN ($placeholders)";

        $stmt = $this->conn->prepare($query);

        $is_verified = ($status === 'verified') ? 1 : 0;

        // Bind SET values (Indices 1 and 2)
        $stmt->bindValue(1, $is_verified);
        $stmt->bindValue(2, $status);

        // Bind IDs (Indices starting from 3)
        foreach ($ids as $k => $id) {
            $stmt->bindValue($k + 3, $id);
        }

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
