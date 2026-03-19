<?php
include 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$department = $_SESSION['admin_department'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Your existing styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        
        .dashboard-header {
            background: rgba(255,255,255,0.95);
            padding: 1.5rem 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .dashboard-header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 1.8rem;
        }
        
        .btn-logout {
            background: #e74c3c;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .dashboard-content {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }
        
        .teacher-management {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .btn-add {
            background: #27ae60;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-add:hover {
            background: #229954;
            transform: translateY(-2px);
        }
        
        .selection-panel {
            margin-bottom: 2rem;
        }
        
        .selection-group {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .selection-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .selection-btn:hover,
        .selection-btn.active {
            background: #5a6fd8;
            transform: translateY(-2px);
        }
        
        .teacher-card {
            background: white;
            border: 2px solid #ecf0f1;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .teacher-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);
        }
        
        .teacher-info h4 {
            margin: 0 0 0.5rem 0;
            color: #2c3e50;
            font-size: 1.2rem;
        }
        
        .teacher-info p {
            margin: 0.3rem 0;
            color: #7f8c8d;
        }
        
        .dropdown {
            position: relative;
            display: inline-block;
        }
        
        .action-btn {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .action-btn:hover {
            background: #7f8c8d;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background: white;
            min-width: 180px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            z-index: 1;
            border-radius: 8px;
            overflow: hidden;
            right: 0;
            top: 100%;
            margin-top: 5px;
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
        }
        
        .dropdown-content a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: background 0.3s;
        }
        
        .dropdown-content a:hover {
            background: #f1f2f6;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }
        
        .btn-save {
            background: #27ae60;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .btn-cancel {
            background: #95a5a6;
            color: white;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h1>Admin Dashboard - <?php echo $department; ?> Department</h1>
            <a href="logout.php" class="btn-logout">Logout</a>
        </header>

        <div class="dashboard-content">
            <div class="teacher-management">
                <h2>Teacher Management</h2>
                <button class="btn-add" onclick="openAddTeacherModal()">Add Teacher</button>
            </div>

            <div class="selection-panel">
                <h3>Select Class</h3>
                
                <div class="year-selection">
                    <h4>Year Selection:</h4>
                    <div class="selection-group">
                        <button onclick="selectYear('First Year')" class="selection-btn">First Year</button>
                        <button onclick="selectYear('Second Year')" class="selection-btn">Second Year</button>
                        <button onclick="selectYear('Third Year')" class="selection-btn">Third Year</button>
                    </div>
                </div>

                <div class="division-selection" id="divisionSelection" style="display: none;">
                    <h4>Division Selection:</h4>
                    <div class="selection-group">
                        <button onclick="selectDivision('Division A')" class="selection-btn">Division A</button>
                        <button onclick="selectDivision('Division B')" class="selection-btn">Division B</button>
                    </div>
                </div>
            </div>

            <div class="teachers-panel" id="teachersPanel" style="display: none;">
                <h3>Teacher Reviews</h3>
                <div id="teachersList"></div>
            </div>
        </div>
    </div>

    <!-- Add Teacher Modal -->
    <div id="addTeacherModal" class="modal">
        <div class="modal-content">
            <h2>Add New Teacher</h2>
            <form id="addTeacherForm">
                <div class="form-group">
                    <label for="teacherName">Teacher Name</label>
                    <input type="text" id="teacherName" name="teacherName" required>
                </div>
                
                <div class="form-group">
                    <label for="teacherEmail">Teacher Email</label>
                    <input type="email" id="teacherEmail" name="teacherEmail" required>
                </div>
                
                <div class="form-group">
                    <label for="teacherSubject">Subject</label>
                    <input type="text" id="teacherSubject" name="teacherSubject" required>
                </div>
                
                <div class="form-group">
                    <label for="classAssignments">Class Assignments (separate multiple with commas)</label>
                    <textarea id="classAssignments" name="classAssignments" rows="4" placeholder="IT Second Year Division A, CS Third Year Division A, AI/ML Second Year Division B"></textarea>
                </div>
                
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeAddTeacherModal()">Cancel</button>
                    <button type="submit" class="btn-save">Save Teacher</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedYear = '';
        let selectedDivision = '';
        const department = '<?php echo $department; ?>';

        function selectYear(year) {
            selectedYear = year;
            document.getElementById('divisionSelection').style.display = 'block';
            
            // Update active state
            document.querySelectorAll('.year-selection .selection-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        function selectDivision(division) {
            selectedDivision = division;
            loadTeachers();
            
            // Update active state
            document.querySelectorAll('.division-selection .selection-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        function loadTeachers() {
            fetch('get_teachers.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    department: department,
                    year: selectedYear,
                    division: selectedDivision
                })
            })
            .then(response => response.json())
            .then(data => {
                displayTeachers(data);
            });
        }

        function displayTeachers(teachers) {
            const panel = document.getElementById('teachersPanel');
            const list = document.getElementById('teachersList');
            
            if (teachers.length === 0) {
                list.innerHTML = '<p>No teachers found for this class.</p>';
                panel.style.display = 'block';
                return;
            }

            let html = '';
            teachers.forEach(teacher => {
                html += `
                    <div class="teacher-card">
                        <div class="teacher-info">
                            <h4>${teacher.name}</h4>
                            <p>Subject: ${teacher.subject}</p>
                            <p>Average Rating: ${teacher.avg_rating || 'No ratings yet'}</p>
                        </div>
                        <div class="teacher-actions">
                            <div class="dropdown">
                                <button class="action-btn">⋮</button>
                                <div class="dropdown-content">
                                    <a href="#" onclick="viewDescriptions(${teacher.teacher_id})">View Descriptions</a>
                                    <a href="#" onclick="viewComplaints(${teacher.teacher_id})">View Complaints</a>
                                    <a href="#" onclick="viewOtherClasses(${teacher.teacher_id})">Other Classes</a>
                                    <a href="#" onclick="removeTeacher(${teacher.teacher_id})" style="color: #e74c3c;">Remove Teacher</a>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            list.innerHTML = html;
            panel.style.display = 'block';
        }

        function viewDescriptions(teacherId) {
            window.open(`view_feedback.php?teacher_id=${teacherId}&type=descriptions`, 'popup', 'width=800,height=600');
        }

        function viewComplaints(teacherId) {
            window.open(`view_feedback.php?teacher_id=${teacherId}&type=complaints`, 'popup', 'width=800,height=600');
        }

        function viewOtherClasses(teacherId) {
            window.open(`view_feedback.php?teacher_id=${teacherId}&type=descriptions&other_class=1`, 'popup', 'width=900,height=700');
        }

        function openAddTeacherModal() {
            document.getElementById('addTeacherModal').style.display = 'block';
        }

        function closeAddTeacherModal() {
            document.getElementById('addTeacherModal').style.display = 'none';
            document.getElementById('addTeacherForm').reset();
        }

        function removeTeacher(teacherId) {
            if (confirm('Are you sure you want to remove this teacher? This action cannot be undone.')) {
                fetch('remove_teacher.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        teacher_id: teacherId,
                        department: department
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Teacher removed successfully');
                        loadTeachers(); // Reload the list
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        }

        // Handle add teacher form submission
        document.getElementById('addTeacherForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = {
                name: formData.get('teacherName'),
                email: formData.get('teacherEmail'),
                subject: formData.get('teacherSubject'),
                assignments: formData.get('classAssignments'),
                department: department
            };

            fetch('add_teacher.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert('Teacher added successfully');
                    closeAddTeacherModal();
                    if (selectedYear && selectedDivision) {
                        loadTeachers(); // Reload if class is selected
                    }
                } else {
                    alert('Error: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while adding the teacher');
            });
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('addTeacherModal');
            if (event.target == modal) {
                closeAddTeacherModal();
            }
        }
    </script>
</body>
</html>
