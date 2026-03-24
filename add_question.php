<?php
session_start();
include("database.php");

$exam_id = $_GET['exam_id'] ?? null;

if(!$exam_id){
    die("Exam ID not found!");
}

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $question = $_POST['question'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $correct = $_POST['correct'];

    $stmt = $conn->prepare("INSERT INTO questions 
    (exam_id,question,option_a,option_b,option_c,option_d,correct_option)
    VALUES (?,?,?,?,?,?,?)");

    $stmt->execute([$exam_id,$question,$a,$b,$c,$d,$correct]);

    echo "<p style='text-align:center; color:#0f0; font-weight:bold;'>Question Added Successfully!</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Question</title>
    <link rel="stylesheet" href="add_questions.css"> <!-- Link to your CSS -->
</head>
<body>
    <!-- Floating shapes for background -->
    <div class="shape shape1"></div>
    <div class="shape shape2"></div>
    <div class="shape shape3"></div>

    <!-- Form container -->
    <div class="form-container">
        <h2>Add Question</h2>
        <form method="POST">
            <label>Question:</label>
            <textarea name="question" placeholder="Enter question here" required></textarea>

            <label>Option A:</label>
            <input type="text" name="a" placeholder="Option A" required>

            <label>Option B:</label>
            <input type="text" name="b" placeholder="Option B" required>

            <label>Option C:</label>
            <input type="text" name="c" placeholder="Option C" required>

            <label>Option D:</label>
            <input type="text" name="d" placeholder="Option D" required>

            <label>Correct Option:</label>
            <select name="correct" required>
                <option value="">Select Correct Option</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>

            <button type="submit">Add Question</button>
        </form>
    </div>
</body>
</html>