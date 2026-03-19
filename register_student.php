<?php
include 'config.php';

// Validate required fields
$required = ['student_id','name','email','password','department','year','division'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        header("Location: registration.php?error=Please fill all required fields.");
        exit();
    }
}

// Get values
$student_id = trim($_POST['student_id']);
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];
$department = $_POST['department'];
$year = $_POST['year'];
$division = $_POST['division'];

// Validate password length
if (strlen($password) < 6) {
    header("Location: registration.php?error=Password must be at least 6 characters long.");
    exit();
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: registration.php?error=Please enter a valid email address.");
    exit();
}

// Hash password
$hashed_password = md5($password);

try {
    // Check if student already exists
    $stmt = $pdo->prepare("SELECT id FROM students WHERE student_id = ? OR email = ?");
    $stmt->execute([$student_id, $email]);
    if ($stmt->rowCount() > 0) {
        header("Location: registration.php?error=Student with this ID or email already exists.");
        exit();
    }

    // Insert student
    $stmt = $pdo->prepare("INSERT INTO students (student_id, name, email, password, department, year, division, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$student_id, $name, $email, $hashed_password, $department, $year, $division]);
    
    // Success - redirect with success message
    header("Location: registration.php?success=1");
    exit();
    
} catch (PDOException $e) {
    error_log("Registration error: " . $e->getMessage());
    header("Location: registration.php?error=Registration failed due to database error. Please try again.");
    exit();
}
?>
