<?php
require_once __DIR__ . '/../config/database.php';

class Job {
    private $conn;
    private $table = 'jobs';

    public $id;
    public $company_id;
    public $title;
    public $description;
    public $criteria;
    public $location;
    public $salary;
    public $status;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' (company_id, title, description, criteria, location, salary) VALUES (:company_id, :title, :description, :criteria, :location, :salary)';
        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->criteria = htmlspecialchars(strip_tags($this->criteria));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->salary = htmlspecialchars(strip_tags($this->salary));

        $stmt->bindParam(':company_id', $this->company_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':criteria', $this->criteria);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':salary', $this->salary);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = 'UPDATE ' . $this->table . '
                  SET title = :title, description = :description, criteria = :criteria, location = :location, salary = :salary, status = :status
                  WHERE id = :id';
        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->criteria = htmlspecialchars(strip_tags($this->criteria));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->salary = htmlspecialchars(strip_tags($this->salary));
        $this->status = htmlspecialchars(strip_tags($this->status)); // Open/Closed
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':criteria', $this->criteria);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':salary', $this->salary);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = 'SELECT j.id, j.company_id, j.title, j.description, j.status, j.criteria, j.location, j.salary, j.created_at, c.name as company_name 
                  FROM ' . $this->table . ' j
                  LEFT JOIN companies c ON j.company_id = c.id
                  ORDER BY j.created_at DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readForStudent($student_user_id) {
        // Includes has_applied flag
        $query = "SELECT j.id, j.title, j.description, j.criteria, j.location, j.salary, j.status, c.name as company_name,
                        (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id AND a.student_id = :student_id) as has_applied
                  FROM " . $this->table . " j
                  LEFT JOIN companies c ON j.company_id = c.id
                  WHERE j.status = 'open'
                  ORDER BY j.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_user_id);
        $stmt->execute();
        return $stmt;
    }

    public function readSingle() {
        $query = 'SELECT j.id, j.title, j.description, j.criteria, j.status, j.location, j.salary, j.created_at, c.name as company_name 
                  FROM ' . $this->table . ' j
                  LEFT JOIN companies c ON j.company_id = c.id
                  WHERE j.id = ?
                  LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row) {
             $this->title = $row['title'];
             $this->description = $row['description'];
             $this->company_id = $row['company_name'];
             return $row;
        }
        return false;
    }
}
