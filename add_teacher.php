<?php
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

$name = trim($input['name']);
$email = trim($input['email']);
$subject = trim($input['subject']);
$assignments = trim($input['assignments']);
$department = $_SESSION['admin_department'];

try {
    $pdo->beginTransaction();
    
    // Check if teacher already exists
    $stmt = $pdo->prepare("SELECT id FROM teachers WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        throw new Exception("Teacher with this email already exists");
    }
    
    // Insert teacher
    $stmt = $pdo->prepare("INSERT INTO teachers (name, email, department, subjects) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $department, $subject]);
    $teacherId = $pdo->lastInsertId();
    
    // Parse and insert class assignments - FIXED VERSION
    if (!empty($assignments)) {
        $assignmentList = array_map('trim', explode(',', $assignments));
        
        foreach ($assignmentList as $assignment) {
            if (empty($assignment)) continue;
            
            // Parse assignment like "IT Second Year Division A"
            $parts = explode(' ', trim($assignment));
            
            if (count($parts) >= 4) {
                $assignDept = $parts[0]; // IT
                $assignYear = $parts[1] . ' ' . $parts[2]; // Second Year  
                $assignDiv = $parts[3] . ' ' . $parts[4]; // Division A
                
                // Insert class assignment
                $stmt = $pdo->prepare("
                    INSERT INTO class_assignments (teacher_id, department, year, division, subject) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$teacherId, $assignDept, $assignYear, $assignDiv, $subject]);
                
                // Debug: Log what we're inserting
                error_log("Inserted assignment: Teacher $teacherId, Dept: $assignDept, Year: $assignYear, Div: $assignDiv, Subject: $subject");
            }
        }
    } else {
        // If no specific assignments provided, assign to admin's department
        $stmt = $pdo->prepare("
            INSERT INTO class_assignments (teacher_id, department, year, division, subject) 
            VALUES (?, ?, 'Second Year', 'Division A', ?)
        ");
        $stmt->execute([$teacherId, $department, $subject]);
    }
    
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Teacher added successfully']);
    
} catch (Exception $e) {
    $pdo->rollback();
    error_log("Add teacher error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
