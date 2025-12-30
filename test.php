<!-- 
=====================================================
AJAX QUIZ APPLICATION - PHP MVC ARCHITECTURE
=====================================================

AJAX Definition & Operating Principle:
AJAX (Asynchronous JavaScript and XML) is a technique that allows web pages to communicate 
with a server asynchronously without reloading the entire page. It uses:
- XMLHttpRequest or Fetch API to send HTTP requests
- JavaScript to handle responses and update the DOM
- JSON (modern standard, replacing XML) for data exchange

Key Benefits:
- Better user experience (no page reloads)
- Reduced server load (partial updates)
- Real-time interactions
- Improved performance

This application demonstrates:
1. CRUD operations (Create, Read, Update, Delete) for quiz questions
2. MVC architecture with PHP
3. AJAX integration using Fetch API
4. JSON response handling
5. Security best practices (CSRF protection, validation)
-->

<!-- =====================================================
     DATABASE SCHEMA (database.sql)
     ===================================================== -->
-- 
-- Create this database first:
-- 
-- CREATE DATABASE quiz_app;
-- USE quiz_app;

CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer CHAR(1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO questions (question, option_a, option_b, option_c, option_d, correct_answer) VALUES
('What does AJAX stand for?', 'Asynchronous JavaScript and XML', 'Advanced Java and XML', 'Automatic JavaScript and XML', 'Asynchronous Java and XLS', 'A'),
('Which method is used to send data to the server?', 'GET', 'POST', 'Both GET and POST', 'None', 'C'),
('What does MVC stand for?', 'Model View Controller', 'Main View Container', 'Multiple View Control', 'Model Variable Control', 'A');


<!-- =====================================================
     FILE: config/Database.php
     ===================================================== -->
<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'quiz_app';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }
        return $this->conn;
    }
}
?>


<!-- =====================================================
     FILE: models/Question.php
     MODEL - Manages database operations
     ===================================================== -->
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


<!-- =====================================================
     FILE: controllers/QuestionController.php
     CONTROLLER - Handles requests and responses
     ===================================================== -->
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


<!-- =====================================================
     FILE: views/index.php
     VIEW - Frontend with AJAX integration
     ===================================================== -->
<?php
session_start();
if(!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJAX Quiz Manager - MVC Architecture</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 2px solid #e9ecef;
        }
        
        .form-section h2 {
            color: #495057;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #495057;
            font-weight: 600;
            font-size: 14px;
        }
        
        input[type="text"], textarea, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #dee2e6;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        button {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        button:hover {
            background: #5568d3;
        }
        
        button:disabled {
            background: #adb5bd;
            cursor: not-allowed;
        }
        
        .btn-secondary {
            background: #6c757d;
            margin-left: 10px;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .questions-list {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            border: 2px solid #e9ecef;
        }
        
        .questions-list h2 {
            color: #495057;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .question-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .question-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .question-text {
            font-weight: 600;
            color: #212529;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .option {
            padding: 8px 12px;
            margin: 5px 0;
            background: #f8f9fa;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .option.correct {
            background: #d4edda;
            border-left: 4px solid #28a745;
        }
        
        .question-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        
        .btn-edit {
            background: #ffc107;
            padding: 8px 20px;
            font-size: 14px;
        }
        
        .btn-edit:hover {
            background: #e0a800;
        }
        
        .btn-delete {
            background: #dc3545;
            padding: 8px 20px;
            font-size: 14px;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #667eea;
            font-weight: 600;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        .tech-info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .tech-info h3 {
            color: #667eea;
            margin-bottom: 8px;
            font-size: 16px;
        }
        
        .tech-info ul {
            margin-left: 20px;
            color: #495057;
            font-size: 14px;
        }
        
        .tech-info li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 AJAX Quiz Manager</h1>
        <p class="subtitle">PHP MVC Architecture with AJAX - CRUD Operations Demo</p>
        
        <div class="tech-info">
            <h3>🔧 Technologies Demonstrated:</h3>
            <ul>
                <li><strong>AJAX:</strong> Asynchronous communication using Fetch API</li>
                <li><strong>MVC Architecture:</strong> Model (Question.php), View (index.php), Controller (QuestionController.php)</li>
                <li><strong>Security:</strong> CSRF token protection & server-side validation</li>
                <li><strong>JSON:</strong> Data exchange format for all AJAX requests</li>
                <li><strong>CRUD:</strong> Complete Create, Read, Update, Delete operations</li>
            </ul>
        </div>
        
        <div id="alertContainer"></div>
        
        <div class="form-section">
            <h2 id="formTitle">➕ Add New Question</h2>
            <form id="questionForm">
                <input type="hidden" id="questionId">
                
                <div class="form-group">
                    <label for="question">Question *</label>
                    <textarea id="question" required placeholder="Enter your question here..."></textarea>
                </div>
                
                <div class="options-grid">
                    <div class="form-group">
                        <label for="option_a">Option A *</label>
                        <input type="text" id="option_a" required placeholder="Option A">
                    </div>
                    
                    <div class="form-group">
                        <label for="option_b">Option B *</label>
                        <input type="text" id="option_b" required placeholder="Option B">
                    </div>
                    
                    <div class="form-group">
                        <label for="option_c">Option C *</label>
                        <input type="text" id="option_c" required placeholder="Option C">
                    </div>
                    
                    <div class="form-group">
                        <label for="option_d">Option D *</label>
                        <input type="text" id="option_d" required placeholder="Option D">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="correct_answer">Correct Answer *</label>
                    <select id="correct_answer" required>
                        <option value="">Select correct answer</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>
                
                <button type="submit" id="submitBtn">Add Question</button>
                <button type="button" class="btn-secondary" id="cancelBtn" style="display:none;">Cancel</button>
            </form>
        </div>
        
        <div class="questions-list">
            <h2>📝 Quiz Questions</h2>
            <div id="questionsList">
                <div class="loading">Loading questions...</div>
            </div>
        </div>
    </div>

    <script>
        // =====================================================
        // AJAX Implementation using Fetch API
        // =====================================================
        
        let csrfToken = '<?php echo $_SESSION['csrf_token']; ?>';
        let isEditing = false;
        
        // Utility function to show alerts
        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alertContainer');
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            alertContainer.appendChild(alert);
            
            setTimeout(() => {
                alert.remove();
            }, 5000);
        }
        
        // AJAX function to make API calls
        async function ajaxRequest(url, method = 'GET', data = null) {
            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                }
            };
            
            if (data) {
                options.body = JSON.stringify(data);
            }
            
            try {
                const response = await fetch(url, options);
                const result = await response.json();
                
                if (!response.ok) {
                    throw new Error(result.message || 'Request failed');
                }
                
                return result;
            } catch (error) {
                console.error('AJAX Error:', error);
                throw error;
            }
        }
        
        // READ - Load all questions
        async function loadQuestions() {
            try {
                const result = await ajaxRequest('../controllers/QuestionController.php?action=read');
                displayQuestions(result.data);
            } catch (error) {
                document.getElementById('questionsList').innerHTML = 
                    '<div class="empty-state">❌ Failed to load questions</div>';
            }
        }
        
        // Display questions in DOM
        function displayQuestions(questions) {
            const container = document.getElementById('questionsList');
            
            if (questions.length === 0) {
                container.innerHTML = '<div class="empty-state">📭 No questions yet. Add your first question above!</div>';
                return;
            }
            
            container.innerHTML = questions.map(q => `
                <div class="question-card">
                    <div class="question-text">${q.question}</div>
                    <div class="option ${q.correct_answer === 'A' ? 'correct' : ''}">
                        A) ${q.option_a}
                    </div>
                    <div class="option ${q.correct_answer === 'B' ? 'correct' : ''}">
                        B) ${q.option_b}
                    </div>
                    <div class="option ${q.correct_answer === 'C' ? 'correct' : ''}">
                        C) ${q.option_c}
                    </div>
                    <div class="option ${q.correct_answer === 'D' ? 'correct' : ''}">
                        D) ${q.option_d}
                    </div>
                    <div class="question-actions">
                        <button class="btn-edit" onclick="editQuestion(${q.id})">✏️ Edit</button>
                        <button class="btn-delete" onclick="deleteQuestion(${q.id})">🗑️ Delete</button>
                    </div>
                </div>
            `).join('');
        }
        
        // CREATE/UPDATE - Submit form
        document.getElementById('questionForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';
            
            const data = {
                question: document.getElementById('question').value,
                option_a: document.getElementById('option_a').value,
                option_b: document.getElementById('option_b').value,
                option_c: document.getElementById('option_c').value,
                option_d: document.getElementById('option_d').value,
                correct_answer: document.getElementById('correct_answer').value
            };
            
            try {
                if (isEditing) {
                    // UPDATE operation
                    data.id = document.getElementById('questionId').value;
                    await ajaxRequest(
                        '../controllers/QuestionController.php?action=update',
                        'POST',
                        data
                    );
                    showAlert('Question updated successfully!', 'success');
                } else {
                    // CREATE operation
                    await ajaxRequest(
                        '../controllers/QuestionController.php?action=create',
                        'POST',
                        data
                    );
                    showAlert('Question added successfully!', 'success');
                }
                
                resetForm();
                loadQuestions();
            } catch (error) {
                showAlert(error.message, 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = isEditing ? 'Update Question' : 'Add Question';
            }
        });
        
// =====================================================
// AJAX QUIZ APPLICATION - COMPLETE JAVASCRIPT
// Continuation from index.php <script> section
// =====================================================

// READ ONE - Edit question
async function editQuestion(id) {
    try {
        const result = await ajaxRequest(
            `../controllers/QuestionController.php?action=readOne&id=${id}`
        );
        
        const question = result.data;
        
        // Populate form with question data
        document.getElementById('questionId').value = question.id;
        document.getElementById('question').value = question.question;
        document.getElementById('option_a').value = question.option_a;
        document.getElementById('option_b').value = question.option_b;
        document.getElementById('option_c').value = question.option_c;
        document.getElementById('option_d').value = question.option_d;
        document.getElementById('correct_answer').value = question.correct_answer;
        
        // Update UI for editing mode
        isEditing = true;
        document.getElementById('formTitle').textContent = '✏️ Edit Question';
        document.getElementById('submitBtn').textContent = 'Update Question';
        document.getElementById('cancelBtn').style.display = 'inline-block';
        
        // Scroll to form
        document.querySelector('.form-section').scrollIntoView({ behavior: 'smooth' });
    } catch (error) {
        showAlert('Failed to load question for editing', 'error');
    }
}

// DELETE - Delete question
async function deleteQuestion(id) {
    if (!confirm('Are you sure you want to delete this question?')) {
        return;
    }
    
    try {
        await ajaxRequest(
            '../controllers/QuestionController.php?action=delete',
            'POST',
            { id: id }
        );
        
        showAlert('Question deleted successfully!', 'success');
        loadQuestions();
    } catch (error) {
        showAlert('Failed to delete question', 'error');
    }
}

// Reset form to initial state
function resetForm() {
    document.getElementById('questionForm').reset();
    document.getElementById('questionId').value = '';
    isEditing = false;
    document.getElementById('formTitle').textContent = '➕ Add New Question';
    document.getElementById('submitBtn').textContent = 'Add Question';
    document.getElementById('cancelBtn').style.display = 'none';
}

// Cancel editing
document.getElementById('cancelBtn').addEventListener('click', resetForm);

// Initial load
document.addEventListener('DOMContentLoaded', () => {
    loadQuestions();
});

// =====================================================
// AJAX FLOW EXPLANATION
// =====================================================

/*
HOW AJAX WORKS IN THIS APPLICATION:

1. CLIENT-SIDE (JavaScript):
   - User interacts with the page (click, submit, etc.)
   - JavaScript captures the event
   - Fetch API sends HTTP request to server (GET/POST)
   - Request includes CSRF token for security
   - Data sent as JSON in request body

2. SERVER-SIDE (PHP):
   - QuestionController receives the request
   - Validates CSRF token
   - Routes to appropriate method (create/read/update/delete)
   - Question model interacts with database
   - Response sent back as JSON

3. CLIENT-SIDE (JavaScript):
   - Receives JSON response
   - Updates DOM dynamically (no page reload)
   - Shows success/error messages
   - Refreshes question list if needed

BENEFITS OF THIS APPROACH:
- Smooth user experience (no page reloads)
- Real-time updates
- Better performance (only needed data transferred)
- Clear separation of concerns (MVC)
- Secure (CSRF protection, validation)

KEY AJAX CONCEPTS DEMONSTRATED:
- Asynchronous requests (async/await)
- JSON data exchange
- HTTP methods (GET, POST)
- Error handling
- DOM manipulation
- Event handling
*/