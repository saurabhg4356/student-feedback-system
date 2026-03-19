<?php
$servername = "localhost:3307";  // Port 3307 (as shown in your screenshot)
$username = "root";
$password = "";
$dbname = "student_feedback_system";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

session_start();
?>
