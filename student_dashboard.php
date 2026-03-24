<?php
session_start();
include("database.php");

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit();
}

$exams = $conn->query("SELECT * FROM exams")->fetchAll();
?>

<div class="container">
    <h2>Available Exams</h2>

    <?php if(count($exams) == 0): ?>
        <p>No exams available at the moment.</p>
    <?php endif; ?>

    <?php foreach($exams as $exam): ?>
        <div class="exam-card">
            <h3><?= htmlspecialchars($exam['title']) ?></h3>
            <p>Duration: <?= htmlspecialchars($exam['duration']) ?> minutes</p>
            <p>Questions: <?= $conn->query("SELECT COUNT(*) FROM questions WHERE exam_id=".$exam['id'])->fetchColumn() ?></p>
            <a href="take_exam.php?exam_id=<?= $exam['id'] ?>"><button>Take Exam</button></a>
        </div>
    <?php endforeach; ?>

    <a href="student_logout.php">Logout</a>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="STUDENTS_DASHBOARD.css">
</head>
<body>
    
</body>
</html>