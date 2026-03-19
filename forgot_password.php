<?php
include 'config.php';

// Initialize variables
$message = '';
$step = isset($_GET['step']) ? $_GET['step'] : 1;
$user_type = isset($_GET['type']) ? $_GET['type'] : 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['email_submit'])) {
        // Step 1: Email submission
        $email = trim($_POST['email']);
        $user_type = $_POST['user_type'];
        
        if (empty($email)) {
            $message = '<div class="alert alert-error">Email is required</div>';
        } else {
            // Check if email exists in appropriate table with correct column names
            if ($user_type === 'admin') {
                // Check your actual admin table structure - might be 'username' instead of 'name'
                $stmt = $pdo->prepare("SELECT id, email FROM admins WHERE email = ?");
            } else {
                // Check your actual student table structure
                $stmt = $pdo->prepare("SELECT id, email, student_id FROM students WHERE email = ?");
            }
            
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Generate OTP
                $otp = sprintf('%06d', mt_rand(1, 999999));
                
                // Store OTP in database (expires in 15 minutes)
                $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                $stmt = $pdo->prepare("
                    INSERT INTO password_reset_otp (email, otp, user_type, expires_at) 
                    VALUES (?, ?, ?, ?) 
                    ON DUPLICATE KEY UPDATE otp = VALUES(otp), expires_at = VALUES(expires_at)
                ");
                $stmt->execute([$email, $otp, $user_type, $expires]);
                
                // **QUICK SOLUTION: Pass OTP in URL for testing display**
                header("Location: forgot_password.php?step=2&type=$user_type&email=" . urlencode($email) . "&test_otp=$otp");
                exit();
                
            } else {
                $message = '<div class="alert alert-error">Email not found in our records</div>';
            }
        }
    } elseif (isset($_POST['otp_submit'])) {
    // Step 2: OTP verification - FIXED VERSION
    $email = $_POST['email'];
    $otp = trim($_POST['otp']);
    $user_type = $_POST['user_type'];
    
    if (empty($otp)) {
        $message = '<div class="alert alert-error">OTP is required</div>';
    } else {
        // Use current PHP time instead of MySQL NOW() for better compatibility
        $current_time = date('Y-m-d H:i:s');
        
        $stmt = $pdo->prepare("
            SELECT id, expires_at FROM password_reset_otp 
            WHERE email = ? AND otp = ? AND user_type = ? AND expires_at > ?
        ");
        $stmt->execute([$email, $otp, $user_type, $current_time]);
        $result = $stmt->fetch();
        
        if ($result) {
            // OTP is valid and not expired
            header("Location: forgot_password.php?step=3&type=$user_type&email=" . urlencode($email) . "&otp=$otp");
            exit();
        } else {
            // Check if OTP exists but is expired
            $check_stmt = $pdo->prepare("
                SELECT otp, expires_at FROM password_reset_otp 
                WHERE email = ? AND user_type = ?
            ");
            $check_stmt->execute([$email, $user_type]);
            $check_result = $check_stmt->fetch();
            
            if ($check_result && $check_result['otp'] === $otp) {
                $message = '<div class="alert alert-error">OTP has expired. Please <a href="forgot_password.php?type=' . $user_type . '">request a new one</a>.</div>';
            } elseif ($check_result) {
                $message = '<div class="alert alert-error">Invalid OTP. Please check the code and try again.</div>';
            } else {
                $message = '<div class="alert alert-error">No OTP found. Please request a new OTP.</div>';
            }
        }
    }


} elseif (isset($_POST['password_submit'])) {
    // Step 3: Password reset - FIXED VERSION
    $email = $_POST['email'];
    $otp = $_POST['otp'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_type = $_POST['user_type'];
    
    if (empty($password) || empty($confirm_password)) {
        $message = '<div class="alert alert-error">Both password fields are required</div>';
    } elseif ($password !== $confirm_password) {
        $message = '<div class="alert alert-error">Passwords do not match</div>';
    } elseif (strlen($password) < 6) {
        $message = '<div class="alert alert-error">Password must be at least 6 characters</div>';
    } else {
        // **SIMPLIFIED OTP VERIFICATION - Use PHP time instead of MySQL NOW()**
        $current_time = date('Y-m-d H:i:s');
        
        $stmt = $pdo->prepare("
            SELECT id FROM password_reset_otp 
            WHERE email = ? AND otp = ? AND user_type = ? AND expires_at > ?
        ");
        $stmt->execute([$email, $otp, $user_type, $current_time]);
        
        if ($stmt->rowCount() > 0) {
            // **OTP IS VALID - UPDATE PASSWORD**
            $hashed_password = md5($password);
            $table = ($user_type === 'admin') ? 'admins' : 'students';
            
            try {
                // Update password in the appropriate table
                $update_stmt = $pdo->prepare("UPDATE $table SET password = ? WHERE email = ?");
                $success = $update_stmt->execute([$hashed_password, $email]);
                
                if ($success) {
                    // Delete the used OTP after successful password update
                    $delete_stmt = $pdo->prepare("DELETE FROM password_reset_otp WHERE email = ? AND otp = ?");
                    $delete_stmt->execute([$email, $otp]);
                    
                    // Success - redirect to login with success message
                    header('Location: index.php?success=password_reset');
                    exit();
                } else {
                    $message = '<div class="alert alert-error">Failed to update password. Please try again.</div>';
                }
            } catch (PDOException $e) {
                error_log("Password update error: " . $e->getMessage());
                $message = '<div class="alert alert-error">Database error occurred. Please try again.</div>';
            }
        } else {
            // **ADDITIONAL CHECK: See if OTP exists but expired**
            $check_stmt = $pdo->prepare("
                SELECT otp, expires_at FROM password_reset_otp 
                WHERE email = ? AND user_type = ?
            ");
            $check_stmt->execute([$email, $user_type]);
            $check_result = $check_stmt->fetch();
            
            if ($check_result) {
                if ($check_result['otp'] === $otp) {
                    $message = '<div class="alert alert-error">OTP has expired. Please <a href="forgot_password.php?type=' . $user_type . '">request a new one</a>.</div>';
                } else {
                    $message = '<div class="alert alert-error">Invalid OTP. Please go back and verify the correct OTP.</div>';
                }
            } else {
                $message = '<div class="alert alert-error">Session expired. Please <a href="forgot_password.php?type=' . $user_type . '">start over</a>.</div>';
            }
        }
    }
}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #555;
        }
        input[type="email"], input[type="text"], input[type="password"], select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        button {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            text-align: center;
        }
        .alert-error {
            background: #fee;
            border: 1px solid #fcc;
            color: #900;
        }
        .alert-success {
            background: #efe;
            border: 1px solid #cfc;
            color: #060;
        }
        /* **ADDED: Styling for OTP display box** */
        .test-otp-display {
            background: #fff3cd;
            border: 2px solid #ffeaa7;
            color: #856404;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .test-otp-display .otp-number {
            font-size: 1.5rem;
            color: #8b5cf6;
            font-weight: 700;
            letter-spacing: 2px;
        }
        .back-link {
            text-align: center;
            margin-top: 1rem;
        }
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .step-indicator {
            text-align: center;
            margin-bottom: 1rem;
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        
        <?php if ($step <= 3): ?>
            <div class="step-indicator">Step <?php echo $step; ?> of 3</div>
        <?php endif; ?>
        
        <?php echo $message; ?>
        
        <?php if ($step == 1): ?>
            <!-- Step 1: Email input -->
            <form method="POST">
                <div class="form-group">
                    <label>User Type</label>
                    <select name="user_type" required>
                        <option value="student" <?php echo $user_type === 'student' ? 'selected' : ''; ?>>Student</option>
                        <option value="admin" <?php echo $user_type === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your registered email" required>
                </div>
                
                <button type="submit" name="email_submit">Send OTP</button>
            </form>
            
        <?php elseif ($step == 2): ?>
            <!-- Step 2: OTP input -->
            <p style="text-align: center; color: #666;">
                OTP has been sent to: <strong><?php echo htmlspecialchars($_GET['email']); ?></strong>
            </p>
            
            <!-- **ADDED: Display OTP for testing** -->
            <?php if (isset($_GET['test_otp'])): ?>
                <div class="test-otp-display">
                    🔐 <strong>Test OTP:</strong><br>
                    <span class="otp-number"><?php echo htmlspecialchars($_GET['test_otp']); ?></span><br>
                    <small>(This is displayed for testing purposes only)</small>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_GET['email']); ?>">
                <input type="hidden" name="user_type" value="<?php echo htmlspecialchars($_GET['type']); ?>">
                
                <div class="form-group">
                    <label>Enter OTP</label>
                    <input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
                </div>
                
                <button type="submit" name="otp_submit">Verify OTP</button>
            </form>
            
        <?php elseif ($step == 3): ?>
            <!-- Step 3: New password -->
            <form method="POST">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_GET['email']); ?>">
                <input type="hidden" name="otp" value="<?php echo htmlspecialchars($_GET['otp']); ?>">
                <input type="hidden" name="user_type" value="<?php echo htmlspecialchars($_GET['type']); ?>">
                
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" placeholder="Enter new password" required>
                </div>
                
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Confirm new password" required>
                </div>
                
                <button type="submit" name="password_submit">Reset Password</button>
            </form>
            
        <?php else: ?>
            <!-- Step 4: Success -->
            <div style="text-align: center;">
                <h3 style="color: #060;">Password Reset Successfully!</h3>
                <p>You can now login with your new password.</p>
            </div>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="index.php">← Back to Login</a>
        </div>
    </div>
</body>
</html>
