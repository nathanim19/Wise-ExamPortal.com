<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}
include("database.php");

// Handle form submission
if(isset($_POST['submit'])){
    $exam_name = $_POST['exam_name'];
    $questions = $_POST['question'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $option_d = $_POST['option_d'];
    $correct = $_POST['correct'];

    $stmt = $conn->prepare("INSERT INTO mock_exam (exam_name, question, option_a, option_b, option_c, option_d, correct_option) VALUES (?,?,?,?,?,?,?)");

    $count = count($questions);
    $added = 0;

    for($i=0; $i<$count; $i++){
        if(!empty($questions[$i])){
            $stmt->execute([
                $exam_name,
                $questions[$i],
                $option_a[$i],
                $option_b[$i],
                $option_c[$i],
                $option_d[$i],
                $correct[$i]
            ]);
            $added++;
        }
    }

    $message = "$added question(s) added successfully to '$exam_name'.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Mock Exam</title>
<link rel="stylesheet" href="Admin_dashboard.css">
<style>
.container{max-width:900px;margin:40px auto;padding:20px;background:#f5f5f5;border-radius:10px;}
h1{margin-bottom:20px;}
.question-block{border:1px solid #ccc;padding:15px;margin-bottom:20px;border-radius:8px;background:white;}
input[type=text]{width:100%;padding:8px;margin:5px 0;}
select{width:100%;padding:8px;margin:5px 0;}
.btn{padding:10px 15px;background:#0075ff;color:white;border:none;border-radius:5px;cursor:pointer;}
.add-btn{margin-top:10px;background:#28a745;}
</style>
</head>
<body>

<div class="container">
<h1>Create Mock Exam</h1>

<?php if(isset($message)){ echo "<p style='color:green;font-weight:bold;'>$message</p>"; } ?>

<form method="post" id="mockForm">
    <label>Exam Name:</label>
    <input type="text" name="exam_name" required placeholder="Enter exam name">

    <div id="questions-container">
        <div class="question-block">
            <label>Question 1:</label>
            <input type="text" name="question[]" required placeholder="Enter question">
            <input type="text" name="option_a[]" required placeholder="Option A">
            <input type="text" name="option_b[]" required placeholder="Option B">
            <input type="text" name="option_c[]" required placeholder="Option C">
            <input type="text" name="option_d[]" required placeholder="Option D">
            <label>Correct Option:</label>
            <select name="correct[]" required>
                <option value="">Select</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>
        </div>
    </div>

    <button type="button" class="btn add-btn" onclick="addQuestion()">+ Add Another Question</button><br><br>
    <button type="submit" name="submit" class="btn">Save Mock Exam</button>
</form>
</div>

<script>
let questionCount = 1;
function addQuestion(){
    questionCount++;
    const container = document.getElementById('questions-container');
    const div = document.createElement('div');
    div.className = 'question-block';
    div.innerHTML = `
        <label>Question ${questionCount}:</label>
        <input type="text" name="question[]" required placeholder="Enter question">
        <input type="text" name="option_a[]" required placeholder="Option A">
        <input type="text" name="option_b[]" required placeholder="Option B">
        <input type="text" name="option_c[]" required placeholder="Option C">
        <input type="text" name="option_d[]" required placeholder="Option D">
        <label>Correct Option:</label>
        <select name="correct[]" required>
            <option value="">Select</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select>
    `;
    container.appendChild(div);
}
</script>

</body>
</html>