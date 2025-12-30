<?php
class Question {
    private $conn;
    private $table = 'questions';

    public $id;
    public $question;
    public $option_a;
    public $option_b;
    public $option_c;
    public $option_d;
    public $correct_answer;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE - Add new question
    public function create() {
        $query = "INSERT INTO {$this->table} 
                  (question, option_a, option_b, option_c, option_d, correct_answer) 
                  VALUES (:question, :option_a, :option_b, :option_c, :option_d, :correct_answer)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize inputs
        $this->question = htmlspecialchars(strip_tags($this->question));
        $this->option_a = htmlspecialchars(strip_tags($this->option_a));
        $this->option_b = htmlspecialchars(strip_tags($this->option_b));
        $this->option_c = htmlspecialchars(strip_tags($this->option_c));
        $this->option_d = htmlspecialchars(strip_tags($this->option_d));
        $this->correct_answer = htmlspecialchars(strip_tags($this->correct_answer));
        
        // Bind parameters
        $stmt->bindParam(':question', $this->question);
        $stmt->bindParam(':option_a', $this->option_a);
        $stmt->bindParam(':option_b', $this->option_b);
        $stmt->bindParam(':option_c', $this->option_c);
        $stmt->bindParam(':option_d', $this->option_d);
        $stmt->bindParam(':correct_answer', $this->correct_answer);
        
        return $stmt->execute();
    }

    // READ - Get all questions
    public function read() {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ - Get single question
    public function readOne() {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->question = $row['question'];
            $this->option_a = $row['option_a'];
            $this->option_b = $row['option_b'];
            $this->option_c = $row['option_c'];
            $this->option_d = $row['option_d'];
            $this->correct_answer = $row['correct_answer'];
            return true;
        }
        return false;
    }

    // UPDATE - Update question
    public function update() {
        $query = "UPDATE {$this->table} 
                  SET question = :question,
                      option_a = :option_a,
                      option_b = :option_b,
                      option_c = :option_c,
                      option_d = :option_d,
                      correct_answer = :correct_answer
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->question = htmlspecialchars(strip_tags($this->question));
        $this->option_a = htmlspecialchars(strip_tags($this->option_a));
        $this->option_b = htmlspecialchars(strip_tags($this->option_b));
        $this->option_c = htmlspecialchars(strip_tags($this->option_c));
        $this->option_d = htmlspecialchars(strip_tags($this->option_d));
        $this->correct_answer = htmlspecialchars(strip_tags($this->correct_answer));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind
        $stmt->bindParam(':question', $this->question);
        $stmt->bindParam(':option_a', $this->option_a);
        $stmt->bindParam(':option_b', $this->option_b);
        $stmt->bindParam(':option_c', $this->option_c);
        $stmt->bindParam(':option_d', $this->option_d);
        $stmt->bindParam(':correct_answer', $this->correct_answer);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    // DELETE - Delete question
    public function delete() {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }

    // Validate question data
    public function validate() {
        $errors = [];
        
        if(empty($this->question)) {
            $errors[] = "Question is required";
        }
        if(empty($this->option_a) || empty($this->option_b) || 
           empty($this->option_c) || empty($this->option_d)) {
            $errors[] = "All options are required";
        }
        if(!in_array($this->correct_answer, ['A', 'B', 'C', 'D'])) {
            $errors[] = "Correct answer must be A, B, C, or D";
        }
        
        return $errors;
    }
}
?>