<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .register-container {
            max-width: 480px;
            margin: 2.2rem auto;
            background: #f8fbff;
            border-radius: 13px;
            box-shadow: 0 4px 18px rgba(100,80,220,0.12);
            padding: 2.7rem 2.7rem 2rem 2.7rem;
        }
        .register-container h2 {
            text-align: center;
            margin-bottom: 1.8rem;
            color: #5646c2;
            font-size: 1.73rem;
            font-weight: 600;
        }
        .register-form label {
            display: block;
            margin-bottom: 0.42rem;
            font-weight: 500;
            color: #333;
            font-size: 1.08rem;
        }
        .register-form input, .register-form select {
            width: 100%;
            padding: 0.68rem;
            border: 1px solid #aab5e9;
            border-radius: 7px;
            font-size: 1.01rem;
            margin-bottom: 1.14rem;
            box-sizing: border-box;
        }
        .register-btn {
            width: 100%;
            padding: 0.85rem 0;
            background: linear-gradient(90deg,#867aff,#3c2ae7 83%);
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 1.18rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 9px rgba(120,100,210,0.11);
            margin-bottom: 0.27rem;
            transition: background .17s;
        }
        .register-btn:hover {
            background: linear-gradient(90deg,#3c2ae7,#867aff 83%);
        }
        .success-msg {
            color: #4caf50; 
            text-align: center;
            margin-bottom: 1.2rem;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .error-msg {
            color: #e53935; 
            text-align: center;
            margin-bottom: 1.2rem;
            font-weight: 600;
        }
        
        /* **NEW: Success buttons styling** */
        .success-buttons {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .success-buttons a {
            flex: 1;
            padding: 0.8rem 1.5rem;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }
        .login-btn {
            background: linear-gradient(90deg, #4caf50, #45a049);
            color: white;
            box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
        }
        .login-btn:hover {
            background: linear-gradient(90deg, #45a049, #4caf50);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.4);
        }
        .back-btn {
            background: #f1f3f4;
            color: #5646c2;
            border: 2px solid #5646c2;
        }
        .back-btn:hover {
            background: #5646c2;
            color: white;
            transform: translateY(-2px);
        }
        
        /* **Hide form when success is shown** */
        .form-hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Student Registration</h2>
        
        <?php
        $showForm = true; // Default: show form
        
        if (isset($_GET['success'])) {
            echo '<div class="success-msg">✅ Registration successful! You can now log in with your new account.</div>';
            echo '<div class="success-buttons">';
            echo '<a href="index.php" class="login-btn">Go to Login</a>';
            echo '<a href="registration.php" class="back-btn">Register Another</a>';
            echo '</div>';
            $showForm = false; // Hide form when showing success
        }
        
        if (isset($_GET['error'])) {
            echo '<div class="error-msg">❌ ' . htmlspecialchars($_GET['error']) . '</div>';
        }
        ?>
        
        <?php if ($showForm): ?>
        <form class="register-form" method="POST" action="register_student.php">
            <label for="student_id">Student ID</label>
            <input type="text" name="student_id" id="student_id" required>

            <label for="name">Name</label>
            <input type="text" name="name" id="name" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required minlength="6">

            <label for="department">Department</label>
            <select name="department" id="department" required>
                <option value="">Select department</option>
                <option value="IT">IT</option>
                <option value="CS">CS</option>
                <option value="AI/ML">AI/ML</option>
                <option value="Data Science">Data Science</option>
            </select>

            <label for="year">Year</label>
            <select name="year" id="year" required>
                <option value="">Select year</option>
                <option value="First Year">First Year</option>
                <option value="Second Year">Second Year</option>
                <option value="Third Year">Third Year</option>
            </select>

            <label for="division">Division</label>
            <select name="division" id="division" required>
                <option value="">Select division</option>
                <option value="Division A">Division A</option>
                <option value="Division B">Division B</option>
            </select>

            <button type="submit" class="register-btn">Register</button>
        </form>
        
        <!-- **NEW: Link to login page** -->
        <div style="text-align: center; margin-top: 1.5rem;">
            <p style="color: #666;">Already have an account? 
                <a href="index.php" style="color: #5646c2; font-weight: 600; text-decoration: none;">Login here</a>
            </p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
