<?php
include 'config.php';

if ($_POST) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $department = $_POST['department'];
    
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? AND password = ? AND department = ?");
    $stmt->execute([$email, $password, $department]);
    $admin = $stmt->fetch();
    
    if ($admin) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_department'] = $admin['department'];
        header('Location: admin_dashboard.php');
        exit();
    } else {
        header('Location: login.php?error=invalid_credentials');
        exit();
    }
}
?>
