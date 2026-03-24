<?php
session_start();
include("database.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $title = $_POST['title'];
    $duration = $_POST['duration'];

    $stmt = $conn->prepare("INSERT INTO exams(title,duration) VALUES(?,?)");
    $stmt->execute([$title,$duration]);

    $exam_id = $conn->lastInsertId();

    header("Location: add_question.php?exam_id=".$exam_id);
}
?>


<form method="POST">
Exam Title: <input type="text" name="title" required><br><br>
Time Duration (minutes): <input type="number" name="duration" required><br><br>
<button type="submit">Create Exam</button>
</form>
<link rel="stylesheet" href="createExam.css">

<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>
