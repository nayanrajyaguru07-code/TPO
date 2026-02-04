<?php
require_once __DIR__ . '/../config/database.php';

class Company {
    private $conn;
    private $table = 'companies';

    public $id;
    public $name;
    public $description;
    public $website;
    public $created_by;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function create() {
        $query = 'INSERT INTO ' . $this->table . ' (name, description, website, created_by) VALUES (:name, :description, :website, :created_by)';
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->website = htmlspecialchars(strip_tags($this->website));

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':website', $this->website);
        $stmt->bindParam(':created_by', $this->created_by);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function read() {
        $query = 'SELECT c.id, c.name, c.description, c.website, c.created_at, u.name as created_by_name 
                  FROM ' . $this->table . ' c
                  LEFT JOIN users u ON c.created_by = u.id
                  ORDER BY c.created_at DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readSingle() {
        $query = 'SELECT c.id, c.name, c.description, c.website, c.created_at, u.name as created_by_name 
                  FROM ' . $this->table . ' c
                  LEFT JOIN users u ON c.created_by = u.id
                  WHERE c.id = ?
                  LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->website = $row['website'];
            return true; 
        }
        return false;
    }

    public function update() {
        $query = 'UPDATE ' . $this->table . '
                  SET name = :name, description = :description, website = :website
                  WHERE id = :id';
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->website = htmlspecialchars(strip_tags($this->website));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':website', $this->website);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
