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
                console.log(JSON.stringify(data))
            }
            
            try {
                const response = await fetch(url, options);
                const result = await response.json();
                
                console.log(result)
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
</script>
</body>                                                                                             