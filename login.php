<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Feedback System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- Add this to your index.php login page -->
<?php if (isset($_GET['success'])): ?>
    <?php if ($_GET['success'] === 'password_reset'): ?>
        <div style="background: #d1f7c4; color: #047857; padding: 1rem; border-radius: 8px; text-align: center; margin-bottom: 1rem; border: 1px solid #10b981;">
            ✅ Password reset successfully! You can now log in with your new password.
        </div>
    <?php elseif ($_GET['success'] === 'registered'): ?>
        <div style="background: #d1f7c4; color: #047857; padding: 1rem; border-radius: 8px; text-align: center; margin-bottom: 1rem; border: 1px solid #10b981;">
            ✅ Registration successful! You can now log in with your credentials.
        </div>
    <?php endif; ?>
<?php endif; ?>



    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-image">
                <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Education">
            </div>
            
            <div class="login-options">
                <h2>Choose Login Type</h2>
                <div class="login-buttons">
                    <button onclick="showAdminLogin()" class="login-type-btn admin-btn">
                        <i class="fas fa-user-tie"></i>
                        Admin Login
                    </button>
                    <button onclick="showStudentLogin()" id="loginb" class="login-type-btn student-btn">
                        <i class="fas fa-graduation-cap"></i>
                        Student Login
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Login Modal -->
    <div id="adminLoginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('adminLoginModal')">&times;</span>
            
            <div id="departmentSelection">
                <h3>Select Department</h3>
                <div class="department-grid">
                    <button onclick="showAdminLoginForm('IT')" class="dept-btn">IT Department</button>
                    <button onclick="showAdminLoginForm('CS')" class="dept-btn">CS Department</button>
                    <button onclick="showAdminLoginForm('AI/ML')" class="dept-btn">AI/ML Department</button>
                    <button onclick="showAdminLoginForm('Data Science')" class="dept-btn">Data Science Department</button>
                </div>
            </div>

            <div id="adminLoginForm" style="display: none;">
                <h3 id="selectedDept"></h3>
                <form method="POST" action="admin_auth.php">
                    <input type="hidden" id="department" name="department">
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="forgot-password-link" style="text-align: center; margin-top: 1rem;">
                    <a href="forgot_password.php?type=admin" style="color: #667eea; text-decoration: none;">
                            Forgot Password?
                        </a>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                    
                    <button type="button" onclick="goBackToDepartments()" class="btn btn-secondary">Back</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Student Login Modal -->
    <div id="studentLoginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('studentLoginModal')">&times;</span>
            <h3>Student Login</h3>
            <form method="POST" action="student_auth.php">
                <div class="form-group">
                    <label>Student ID:</label>
                    <input type="text" name="student_id" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
                <div class="forgot-password-link" style="text-align: center; margin-top: 1rem;">
                <a href="forgot_password.php?type=student" style="color: #667eea; text-decoration: none;">
                        Forgot Password?
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
