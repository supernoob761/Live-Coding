<?php
// Security: Start session and set headers
session_start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

require_once '../config/Database.php';
require_once '../models/Question.php';

class QuestionController {
    private $db;
    private $question;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->question = new Question($this->db);
    }

    // CSRF Protection
    private function validateCSRF() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $headers = getallheaders();
            $csrfToken = $headers['X-CSRF-Token'] ?? '';
            
            if(!isset($_SESSION['csrf_token']) || $csrfToken !== $_SESSION['csrf_token']) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
                exit();
            }
        }
    }

    // Generate CSRF Token
    public function generateCSRFToken() {
        if(!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Handle routing
    public function handleRequest() {
        $this->validateCSRF();
        
        $action = $_GET['action'] ?? '';
        
        switch($action) {
            case 'create':
                $this->create();
                break;
            case 'read':
                $this->read();
                break;
            case 'readOne':
                $this->readOne();
                break;
            case 'update':
                $this->update();
                break;
            case 'delete':
                $this->delete();
                break;
            default:
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
        }
    }

    // CREATE operation
    private function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        $this->question->question = $data['question'] ?? '';
        $this->question->option_a = $data['option_a'] ?? '';
        $this->question->option_b = $data['option_b'] ?? '';
        $this->question->option_c = $data['option_c'] ?? '';
        $this->question->option_d = $data['option_d'] ?? '';
        $this->question->correct_answer = strtoupper($data['correct_answer'] ?? '');
        
        // Server-side validation
        $errors = $this->question->validate();
        if(!empty($errors)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'errors' => $errors]);
            return;
        }
        
        if($this->question->create()) {
            http_response_code(201);
            echo json_encode(['success' => true, 'message' => 'Question created successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to create question']);
        }
    }

    // READ operation
    private function read() {
        $result = $this->question->read();
        $questions = [];
        
        while($row = $result->fetch(PDO::FETCH_ASSOC)) {
            $questions[] = $row;
        }
        
        echo json_encode(['success' => true, 'data' => $questions]);
    }

    // READ ONE operation
    private function readOne() {
        $this->question->id = $_GET['id'] ?? 0;
        
        if($this->question->readOne()) {
            $data = [
                'id' => $this->question->id,
                'question' => $this->question->question,
                'option_a' => $this->question->option_a,
                'option_b' => $this->question->option_b,
                'option_c' => $this->question->option_c,
                'option_d' => $this->question->option_d,
                'correct_answer' => $this->question->correct_answer
            ];
            echo json_encode(['success' => true, 'data' => $data]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Question not found']);
        }
    }

    // UPDATE operation
    private function update() {
        $data = json_decode(file_get_contents("php://input"), true);
        
        $this->question->id = $data['id'] ?? 0;
        $this->question->question = $data['question'] ?? '';
        $this->question->option_a = $data['option_a'] ?? '';
        $this->question->option_b = $data['option_b'] ?? '';
        $this->question->option_c = $data['option_c'] ?? '';
        $this->question->option_d = $data['option_d'] ?? '';
        $this->question->correct_answer = strtoupper($data['correct_answer'] ?? '');
        
        // Server-side validation
        $errors = $this->question->validate();
        if(!empty($errors)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'errors' => $errors]);
            return;
        }
        
        if($this->question->update()) {
            echo json_encode(['success' => true, 'message' => 'Question updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to update question']);
        }
    }

    // DELETE operation
    private function delete() {
        $data = json_decode(file_get_contents("php://input"), true);
        $this->question->id = $data['id'] ?? 0;
        
        if($this->question->delete()) {
            echo json_encode(['success' => true, 'message' => 'Question deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Failed to delete question']);
        }
    }
}

// Initialize controller
$controller = new QuestionController();

// Handle CSRF token generation request
if(isset($_GET['action']) && $_GET['action'] === 'getCsrfToken') {
    echo json_encode(['token' => $controller->generateCSRFToken()]);
    exit();
}

// Handle all other requests
$controller->handleRequest();
?>
