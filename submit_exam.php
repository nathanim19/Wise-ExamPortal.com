<?php
session_start();
include("database.php");

$exam_id = $_POST['exam_id'];
$answers = $_POST['answer'] ?? [];
$score = 0;

$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id=?");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();

foreach($questions as $q){
    if(isset($answers[$q['id']]) &&
       $answers[$q['id']] == $q['correct_option']){
        $score++;
    }
}

$total = count($questions);

$stmt = $conn->prepare("INSERT INTO results
(student_id,exam_id,score,total_questions)
VALUES (?,?,?,?)");

$stmt->execute([$_SESSION['student_id'],$exam_id,$score,$total]);

echo "<h2>Your Score: $score / $total</h2>";
echo "<a href='student_dashboard.php'>Back to Dashboard</a>";
?>