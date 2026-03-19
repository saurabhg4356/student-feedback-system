<?php
include 'config.php';

if (!isset($_GET['teacher_id']) || !isset($_GET['type'])) {
    exit('Invalid request');
}

$teacherId = $_GET['teacher_id'];
$type = $_GET['type'];
$otherClass = isset($_GET['other_class']) ? $_GET['other_class'] : false;

// Get teacher info
$stmt = $pdo->prepare("SELECT name, subjects FROM teachers WHERE id = ?");
$stmt->execute([$teacherId]);
$teacher = $stmt->fetch();

if ($otherClass) {
    // Get feedback from all classes where this teacher teaches
    $stmt = $pdo->prepare("
        SELECT DISTINCT
            f.student_id,
            s.student_id as student_code,
            s.department,
            s.year,
            s.division,
            AVG(CASE WHEN f.rating = 'Good' THEN 3 WHEN f.rating = 'Average' THEN 2 ELSE 1 END) as avg_rating,
            MAX(f.description) as description,
            MAX(f.complaint) as complaint,
            DATE(f.created_at) as feedback_date
        FROM feedback f 
        JOIN students s ON f.student_id = s.id
        WHERE f.teacher_id = ?
        GROUP BY f.student_id, f.teacher_id
        ORDER BY f.created_at DESC
    ");
} else {
    // Get feedback from current admin's department only
    $dept = $_SESSION['admin_department'];
    $stmt = $pdo->prepare("
        SELECT DISTINCT
            f.student_id,
            s.student_id as student_code,
            s.department,
            s.year,
            s.division,
            AVG(CASE WHEN f.rating = 'Good' THEN 3 WHEN f.rating = 'Average' THEN 2 ELSE 1 END) as avg_rating,
            MAX(f.description) as description,
            MAX(f.complaint) as complaint,
            DATE(f.created_at) as feedback_date
        FROM feedback f 
        JOIN students s ON f.student_id = s.id
        WHERE f.teacher_id = ? AND s.department = ?
        GROUP BY f.student_id, f.teacher_id
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([$teacherId, $dept]);
}

if ($otherClass) {
    $stmt->execute([$teacherId]);
}

$feedbacks = $stmt->fetchAll();

function getRatingLabel($avgRating) {
    if ($avgRating >= 2.5) return 'GOOD';
    if ($avgRating >= 1.5) return 'AVERAGE';
    return 'WORST';
}

function getRatingClass($avgRating) {
    if ($avgRating >= 2.5) return 'good';
    if ($avgRating >= 1.5) return 'average';
    return 'worst';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($type); ?> for <?php echo htmlspecialchars($teacher['name']); ?></title>
    <link rel="stylesheet" href="css/student_dashboard.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        .feedback-item {
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            background: #fafbfc;
            transition: all 0.3s ease;
        }
        .feedback-item:hover {
            border-color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
        }
        .student-info {
            font-weight: 700;
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 0.8rem;
        }
        .class-info {
            font-size: 0.9rem;
            color: #7f8c8d;
            margin-bottom: 0.5rem;
        }
        .rating-badge {
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        .rating-badge.good {
            background: #27ae60;
            color: white;
        }
        .rating-badge.average {
            background: #f39c12;
            color: white;
        }
        .rating-badge.worst {
            background: #e74c3c;
            color: white;
        }
        .feedback-text {
            font-size: 1rem;
            line-height: 1.6;
            color: #555;
            margin-bottom: 0.8rem;
        }
        .date-info {
            font-size: 0.85rem;
            color: #95a5a6;
            text-align: right;
        }
        .no-feedback {
            text-align: center;
            color: #7f8c8d;
            font-style: italic;
            padding: 2rem;
        }
        .back-btn {
            background: #667eea;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 1rem;
        }
        .back-btn:hover {
            background: #5a6fd8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><?php echo ucfirst($type); ?> for <?php echo htmlspecialchars($teacher['name']); ?></h2>
        
        <?php if ($otherClass): ?>
            <div class="class-info" style="background: #e8f4fd; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <strong>📊 Showing feedback from all classes where this teacher teaches</strong>
            </div>
        <?php endif; ?>
        
        <?php if (empty($feedbacks)): ?>
            <div class="no-feedback">
                No <?php echo $type; ?> available for this teacher.
            </div>
        <?php else: ?>
            <?php foreach ($feedbacks as $feedback): ?>
                <div class="feedback-item">
                    <div class="student-info">
                        Student: <?php echo htmlspecialchars($feedback['student_code']); ?>
                    </div>
                    <div class="class-info">
                        📚 <?php echo $feedback['department'] . ' - ' . $feedback['year'] . ' - ' . $feedback['division']; ?>
                    </div>
                    <div class="rating-badge <?php echo getRatingClass($feedback['avg_rating']); ?>">
                        <?php echo getRatingLabel($feedback['avg_rating']); ?>
                    </div>
                    
                    <?php 
                    $content = $type === 'complaints' ? $feedback['complaint'] : $feedback['description'];
                    ?>
                    <div class="feedback-text">
                        <?php echo !empty($content) ? htmlspecialchars($content) : 'No ' . substr($type, 0, -1) . ' provided'; ?>
                    </div>
                    
                    <div class="date-info">
                        <?php echo date('M j, Y', strtotime($feedback['feedback_date'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <button class="back-btn" onclick="window.close()">Close</button>
    </div>
</body>
</html>
