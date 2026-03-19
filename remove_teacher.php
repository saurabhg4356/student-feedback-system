<?php
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$teacherId = $input['teacher_id'];
$department = $_SESSION['admin_department'];

try {
    $pdo->beginTransaction();
    
    // Verify teacher belongs to this department
    $stmt = $pdo->prepare("SELECT id FROM teachers WHERE id = ? AND department = ?");
    $stmt->execute([$teacherId, $department]);
    if ($stmt->rowCount() === 0) {
        throw new Exception("Teacher not found or doesn't belong to your department");
    }
    
    // Delete feedback first (foreign key constraint)
    $stmt = $pdo->prepare("DELETE FROM feedback WHERE teacher_id = ?");
    $stmt->execute([$teacherId]);
    
    // Delete class assignments
    $stmt = $pdo->prepare("DELETE FROM class_assignments WHERE teacher_id = ?");
    $stmt->execute([$teacherId]);
    
    // Delete teacher
    $stmt = $pdo->prepare("DELETE FROM teachers WHERE id = ?");
    $stmt->execute([$teacherId]);
    
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Teacher removed successfully']);
    
} catch (Exception $e) {
    $pdo->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
