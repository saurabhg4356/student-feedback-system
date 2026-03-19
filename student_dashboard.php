<?php
include 'config.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit();
}

$student_id = $_SESSION['student_id'];

// Get student data
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

if (!$student) {
    session_destroy();
    header('Location: login.php?error=Invalid session');
    exit();
}

// Get teachers
$stmt = $pdo->prepare("
    SELECT t.id, t.name, ca.subject 
    FROM teachers t 
    JOIN class_assignments ca ON t.id = ca.teacher_id 
    WHERE ca.department = ? AND ca.year = ? AND ca.division = ?
");
$stmt->execute([$student['department'], $student['year'], $student['division']]);
$teachers = $stmt->fetchAll();

if (!$teachers) {
    $teachers = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #c5b5b5;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.2rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .header h1 {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
        }

        .header .student-info {
            font-size: 1rem;
            font-weight: 500;
            opacity: 0.9;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.4);
            border-radius: 25px;
            color: white;
            padding: 0.5rem 1.3rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        /* Main Container */
        .main-container {
            max-width: 1200px;
            margin: 2rem auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 2.5rem;
        }

        /* Teacher Info */
        .teacher-info {
            margin-bottom: 2rem;
            text-align: center;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .teacher-name {
            font-size: 1.6rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.3rem;
        }

        .teacher-subject {
            font-size: 1.1rem;
            color: #7f8c8d;
            margin-bottom: 1rem;
        }

        /* Questions Container - EXACTLY like your image */
        .questions-container {
            background: #f8f9fa;
            border-radius: 15px;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        /* Header with Questions and Good/Average/Worst */
        .questions-header {
            background: linear-gradient(135deg, #8b4a8c 0%, #a855a8 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .questions-title {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .rating-labels {
            display: flex;
            gap: 3rem;
        }

        .rating-label {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 15px;
            font-weight: 600;
            font-size: 1rem;
            min-width: 80px;
            text-align: center;
        }

        /* Questions Body */
        .questions-body {
            padding: 1.5rem;
            max-height: 450px;
            overflow-y: auto;
        }

        /* Each Question Row - EXACTLY like your image */
        .question-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            margin-bottom: 0.8rem;
            background: rgba(139, 74, 140, 0.1);
            border-radius: 10px;
            transition: all 0.3s ease;
            border-left: 4px solid #8b4a8c;
        }

        .question-row:hover {
            background: rgba(139, 74, 140, 0.15);
            box-shadow: 0 4px 15px rgba(139, 74, 140, 0.1);
            transform: translateX(5px);
        }

        .question-text {
            flex: 1;
            font-size: 0.95rem;
            font-weight: 600;
            color: #4a5568;
            line-height: 1.4;
            max-width: 60%;
        }

        /* Radio Buttons Row - EXACTLY like your image */
        .radio-options {
            display: flex;
            gap: 3rem;
            align-items: center;
        }

        .radio-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
        }

        .radio-option input[type="radio"] {
            width: 20px;
            height: 20px;
            margin-bottom: 0.3rem;
            cursor: pointer;
            accent-color: #8b4a8c;
        }

        .radio-option label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            text-align: center;
        }

        .radio-option input[type="radio"]:checked + label {
            color: #8b4a8c;
            font-weight: 700;
        }

        /* Text Areas */
        .text-areas {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .textarea-group {
            display: flex;
            flex-direction: column;
        }

        .textarea-label {
            font-weight: 700;
            font-size: 1rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        textarea {
            min-height: 100px;
            padding: 0.8rem;
            border: 2px solid #bdc3c7;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            resize: vertical;
            transition: border-color 0.3s ease;
        }

        textarea:focus {
            outline: none;
            border-color: #8b4a8c;
        }

        .complaint-textarea {
            border-color: #e74c3c;
            background-color: #fdf2f2;
        }

        .complaint-textarea:focus {
            border-color: #c0392b;
        }

        /* Navigation Buttons */
        .nav-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .nav-btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .prev-btn {
            background: #95a5a6;
            color: white;
        }

        .prev-btn:hover:not(:disabled) {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        .next-btn {
            background: #f39c12;
            color: white;
        }

        .next-btn:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }

        .submit-btn {
            background: #e74c3c;
            color: white;
        }

        .submit-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .nav-btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
        }

        /* Scrollbar Styles */
        .questions-body::-webkit-scrollbar {
            width: 8px;
        }

        .questions-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .questions-body::-webkit-scrollbar-thumb {
            background: #8b4a8c;
            border-radius: 4px;
        }

        .questions-body::-webkit-scrollbar-thumb:hover {
            background: #7a4179;
        }

        /* No teachers message */
        .no-teachers-message {
            text-align: center;
            padding: 3rem;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
        }

        .no-teachers-message h3 {
            color: #495057;
            margin-bottom: 1rem;
        }

        .no-teachers-message p {
            color: #6c757d;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-container {
                margin: 1rem;
                padding: 1.5rem;
            }

            .header {
                padding: 1rem;
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }

            .questions-header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .rating-labels {
                gap: 2rem;
            }

            .question-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .question-text {
                max-width: 100%;
                margin-bottom: 1rem;
            }

            .radio-options {
                width: 100%;
                justify-content: flex-start;
                gap: 2rem;
            }

            .text-areas {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .nav-buttons {
                justify-content: center;
                flex-wrap: wrap;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .main-container {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Student Dashboard - <?php echo htmlspecialchars($student['name'] ?? 'Unknown'); ?></h1>
        <div class="student-info">
            <?php echo htmlspecialchars(($student['department'] ?? '') . ' - ' . ($student['year'] ?? '') . ' - ' . ($student['division'] ?? '')); ?>
        </div>
        <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
    </header>

    <div class="main-container">
        <?php if (empty($teachers)): ?>
            <div class="no-teachers-message">
                <h3>No teachers assigned to your class yet.</h3>
                <p>Please contact your administrator.</p>
            </div>
        <?php else: ?>
            <div class="teacher-info">
                <div class="teacher-name" id="teacherName">Select a teacher</div>
                <div class="teacher-subject" id="teacherSubject"></div>
            </div>

            <!-- Questions Container - EXACTLY like your image -->
            <div class="questions-container" id="questionsContainer">
                <!-- Content will be populated here -->
            </div>

            <div class="text-areas">
                <div class="textarea-group">
                    <label class="textarea-label">Description</label>
                    <textarea id="description" placeholder="Additional comments about this teacher..."></textarea>
                </div>
                <div class="textarea-group">
                    <label class="textarea-label">Complaint</label>
                    <textarea id="complaint" class="complaint-textarea" placeholder="Any complaints or concerns..."></textarea>
                </div>
            </div>

            <div class="nav-buttons">
                <button id="prevBtn" class="nav-btn prev-btn" disabled>Previous</button>
                <button id="nextBtn" class="nav-btn next-btn">Next</button>
                <button id="submitBtn" class="nav-btn submit-btn" style="display:none;">Submit</button>
            </div>
        <?php endif; ?>
    </div>

    <script>
        const teachers = <?php echo json_encode($teachers); ?>;
        const studentId = <?php echo $student_id; ?>;
        
        const questions = [
            "How would you rate the instructor's mastery of the material?",
            "How well did your instructor answer students' questions?",
            "How helpful were the homework assignments to your understanding of the material?",
            "How easy was it to approach the instructor with questions or concerns?",
            "How clearly did the instructor provide expectations for the course?",
            "How well did the instructor adhere to the syllabus?",
            "How clearly did your instructor explain the course material?",
            "How knowledgeable was your instructor?",
            "How effective were classroom discussions led by the instructor?",
            "How timely and useful was instructor feedback on assignments?"
        ];

        let currentTeacherIndex = 0;
        const feedbackData = {};

        // Get DOM elements
        const teacherNameEl = document.getElementById('teacherName');
        const teacherSubjectEl = document.getElementById('teacherSubject');
        const questionsContainerEl = document.getElementById('questionsContainer');
        const descriptionEl = document.getElementById('description');
        const complaintEl = document.getElementById('complaint');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitBtn');

        function loadTeacher(index) {
            if (!teachers || teachers.length === 0) {
                teacherNameEl.textContent = 'No teachers assigned to your class';
                return;
            }

            const teacher = teachers[index];
            currentTeacherIndex = index;
            
            teacherNameEl.textContent = teacher.name;
            teacherSubjectEl.textContent = teacher.subject;
            
            // Render questions EXACTLY like your image
            renderQuestionsLayout();
            
            // Load saved data
            loadSavedData(teacher.id);
            
            // Update navigation
            updateNavigation();
        }

        function renderQuestionsLayout() {
            questionsContainerEl.innerHTML = '';
            
            // Create header - EXACTLY like your image
            const header = document.createElement('div');
            header.className = 'questions-header';
            header.innerHTML = `
                <div class="questions-title">Questions</div>
                <div class="rating-labels">
                    <div class="rating-label">Good</div>
                    <div class="rating-label">Average</div>
                    <div class="rating-label">Worst</div>
                </div>
            `;
            questionsContainerEl.appendChild(header);
            
            // Create questions body
            const questionsBody = document.createElement('div');
            questionsBody.className = 'questions-body';
            
            // Create each question row - EXACTLY like your image
            questions.forEach((question, i) => {
                const questionRow = document.createElement('div');
                questionRow.className = 'question-row';
                
                questionRow.innerHTML = `
                    <div class="question-text">${i + 1}. ${question}</div>
                    <div class="radio-options">
                        <div class="radio-option">
                            <input type="radio" name="q${i}" value="Good" id="q${i}_good">
                            <label for="q${i}_good">Good</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" name="q${i}" value="Average" id="q${i}_average">
                            <label for="q${i}_average">Average</label>
                        </div>
                        <div class="radio-option">
                            <input type="radio" name="q${i}" value="Worst" id="q${i}_worst">
                            <label for="q${i}_worst">Worst</label>
                        </div>
                    </div>
                `;
                
                questionsBody.appendChild(questionRow);
            });
            
            questionsContainerEl.appendChild(questionsBody);
        }

        function loadSavedData(teacherId) {
            const savedData = feedbackData[teacherId];
            
            if (savedData) {
                questions.forEach((_, i) => {
                    const value = savedData[`q${i}`];
                    if (value) {
                        const radio = document.querySelector(`input[name="q${i}"][value="${value}"]`);
                        if (radio) radio.checked = true;
                    }
                });
                
                descriptionEl.value = savedData.description || '';
                complaintEl.value = savedData.complaint || '';
            } else {
                document.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.checked = false;
                });
                descriptionEl.value = '';
                complaintEl.value = '';
            }
        }

        function saveCurrentData() {
            const teacher = teachers[currentTeacherIndex];
            const data = {};
            
            questions.forEach((_, i) => {
                const radios = document.getElementsByName(`q${i}`);
                radios.forEach(radio => {
                    if (radio.checked) {
                        data[`q${i}`] = radio.value;
                    }
                });
            });
            
            data.description = descriptionEl.value.trim();
            data.complaint = complaintEl.value.trim();
            
            feedbackData[teacher.id] = data;
        }

        function validateCurrentData() {
            for (let i = 0; i < questions.length; i++) {
                const radios = document.getElementsByName(`q${i}`);
                let hasSelection = false;
                
                radios.forEach(radio => {
                    if (radio.checked) hasSelection = true;
                });
                
                if (!hasSelection) {
                    alert(`Please answer question ${i + 1} before proceeding.`);
                    return false;
                }
            }
            return true;
        }

        function updateNavigation() {
            prevBtn.disabled = currentTeacherIndex === 0;
            
            if (currentTeacherIndex === teachers.length - 1) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-block';
            } else {
                nextBtn.style.display = 'inline-block';
                submitBtn.style.display = 'none';
            }
        }

        // Event Listeners
        prevBtn.addEventListener('click', () => {
            saveCurrentData();
            if (currentTeacherIndex > 0) {
                loadTeacher(currentTeacherIndex - 1);
            }
        });

        nextBtn.addEventListener('click', () => {
            if (!validateCurrentData()) return;
            
            saveCurrentData();
            if (currentTeacherIndex < teachers.length - 1) {
                loadTeacher(currentTeacherIndex + 1);
            }
        });

        submitBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            
            if (!validateCurrentData()) return;
            
            saveCurrentData();
            
            if (!confirm('Are you sure you want to submit your feedback? You cannot change it after submission.')) {
                return;
            }

            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;

            try {
                const response = await fetch('submit_feedback.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        feedbackData: feedbackData,
                        studentId: studentId
                    })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();

                if (result.success) {
                    alert('Thank you for your feedback! Your responses have been submitted.');
                    window.location.href = 'index.php';
                } else {
                    throw new Error(result.message || 'Unknown error occurred');
                }
            } catch (error) {
                console.error('Submission error:', error);
                alert('Error submitting feedback: ' + error.message + '. Please try again.');
                
                submitBtn.textContent = 'Submit';
                submitBtn.disabled = false;
            }
        });

        // Initialize
        if (teachers && teachers.length > 0) {
            loadTeacher(0);
        } else {
            teacherNameEl.textContent = 'No teachers assigned to your class';
        }
    </script>
</body>
</html>
