<?php
include 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode([]);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$department = $input['department'];
$year = $input['year'];
$division = $input['division'];

try {
    $stmt = $pdo->prepare("
        SELECT DISTINCT
            t.id as teacher_id,
            t.name,
            ca.subject,
            COALESCE(AVG(
                CASE 
                    WHEN f.rating = 'Good' THEN 3 
                    WHEN f.rating = 'Average' THEN 2 
                    ELSE 1 
                END
            ), 0) as avg_rating
        FROM teachers t
        JOIN class_assignments ca ON t.id = ca.teacher_id
        LEFT JOIN feedback f ON t.id = f.teacher_id
        WHERE ca.department = ? AND ca.year = ? AND ca.division = ?
        GROUP BY t.id, t.name, ca.subject
        ORDER BY t.name
    ");
    
    $stmt->execute([$department, $year, $division]);
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format avg_rating
    foreach ($teachers as &$teacher) {
        $teacher['avg_rating'] = $teacher['avg_rating'] > 0 ? number_format($teacher['avg_rating'], 1) . '/3.0' : 'No ratings yet';
    }
    
    echo json_encode($teachers);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>
