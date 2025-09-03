<?php
class Student {
    private $conn;
    private $table_name = "students";

    public $id;
    public $user_id;
    public $first_name;
    public $last_name;
    public $course_program;  // Changed back from course_id to course_program
    public $year_level;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, first_name=:first_name, 
                  last_name=:last_name, course_program=:course_program, 
                  year_level=:year_level";
        
        $stmt = $this->conn->prepare($query);

        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->course_program = htmlspecialchars(strip_tags($this->course_program));
        $this->year_level = htmlspecialchars(strip_tags($this->year_level));

        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":course_program", $this->course_program);
        $stmt->bindParam(":year_level", $this->year_level);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getStudentByUserId($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->user_id = $row['user_id'];
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->course_program = $row['course_program'];
            $this->year_level = $row['year_level'];
            return true;
        }
        return false;
    }

    public function getAllStudents() {
        $query = "SELECT s.*, u.username FROM " . $this->table_name . " s LEFT JOIN users u ON s.user_id = u.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    // Add this method to get the course program
    public function getCourseProgram() {
        return $this->course_program;
    }
}
?>