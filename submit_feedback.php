<?php
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('No data received');
    }
    
    $feedbackData = $input['feedbackData'];
    $studentId = $_SESSION['student_id'];
    
    if (empty($feedbackData)) {
        throw new Exception('No feedback data provided');
    }

    $pdo->beginTransaction();
    
    // Delete existing feedback for this student
    $stmt = $pdo->prepare("DELETE FROM feedback WHERE student_id = ?");
    $stmt->execute([$studentId]);
    
    foreach ($feedbackData as $teacherId => $feedback) {
        // Calculate average rating
        $totalScore = 0;
        $questionCount = 0;
        
        for ($i = 0; $i < 10; $i++) {
            if (isset($feedback["q$i"]) && !empty($feedback["q$i"])) {
                $questionCount++;
                switch ($feedback["q$i"]) {
                    case 'Good': $totalScore += 3; break;
                    case 'Average': $totalScore += 2; break;
                    case 'Worst': $totalScore += 1; break;
                }
            }
        }
        
        $avgRating = $questionCount > 0 ? round($totalScore / $questionCount, 2) : 0;
        
        // Store only one record per teacher with description and complaint
        $stmt = $pdo->prepare("
            INSERT INTO feedback (student_id, teacher_id, question_number, rating, description, complaint, average_rating) 
            VALUES (?, ?, 1, 'Summary', ?, ?, ?)
        ");
        
        $stmt->execute([
            $studentId, 
            $teacherId, 
            $feedback['description'] ?? '',
            $feedback['complaint'] ?? '',
            $avgRating
        ]);
        
        // Store individual question ratings
        for ($i = 0; $i < 10; $i++) {
            if (isset($feedback["q$i"]) && !empty($feedback["q$i"])) {
                $stmt = $pdo->prepare("
                    INSERT INTO feedback (student_id, teacher_id, question_number, rating, description, complaint, average_rating) 
                    VALUES (?, ?, ?, ?, '', '', ?)
                ");
                
                $stmt->execute([
                    $studentId, 
                    $teacherId, 
                    $i + 2, // Start from 2 since 1 is summary
                    $feedback["q$i"],
                    $avgRating
                ]);
            }
        }
    }
    
    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Feedback submitted successfully']);
    
} catch (Exception $e) {
    if (isset($pdo)) {
        $pdo->rollback();
    }
    error_log("Feedback submission error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
