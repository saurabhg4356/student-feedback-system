<?php
include 'config.php';

if ($_POST) {
    $student_id = $_POST['student_id'];
    $password = md5($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ? AND password = ?");
    $stmt->execute([$student_id, $password]);
    $student = $stmt->fetch();
    
    if ($student) {
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_name'] = $student['name'];
        $_SESSION['student_department'] = $student['department'];
        $_SESSION['student_year'] = $student['year'];
        $_SESSION['student_division'] = $student['division'];
        header('Location: student_dashboard.php');
        exit();
    } else {
        header('Location: login.php?error=invalid_student_credentials');
        exit();
    }
}
?>
