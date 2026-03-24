

<?php
session_start();
include("database.php");

// Get exam name from URL
if(!isset($_GET['exam'])){
    echo "No exam selected.";
    exit;
}

$exam_name = $_GET['exam'];

// Fetch questions from mock_exam table
$stmt = $conn->prepare("SELECT * FROM mock_exam WHERE exam_name=?");
$stmt->execute([$exam_name]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(!$questions){
    echo "No questions found for this exam.";
    exit;
}

// Handle submission
$score = 0;
$flagged = [];

if(isset($_POST['submit'])){
    $answers = $_POST['answer'] ?? [];
    $flagged = json_decode($_POST['flagged'] ?? '[]', true);

    foreach($questions as $i => $q){
        if(isset($answers[$i]) && $answers[$i] === $q['correct_option']){
            $score++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Take Mock Exam: <?php echo htmlspecialchars($exam_name); ?></title>
<style>
body{font-family:sans-serif;background:#f5f5f5;padding:20px;}
.container{max-width:900px;margin:auto;background:white;padding:20px;border-radius:10px;}
.question{border:1px solid #ccc;padding:15px;margin-bottom:20px;border-radius:8px;position:relative;}
.flag-btn{position:absolute;top:15px;right:15px;background:#ff9800;color:white;border:none;padding:5px 10px;border-radius:5px;cursor:pointer;}
.flagged{background:#f44336 !important;}
input[type=radio]{margin-right:8px;}
.btn{padding:10px 15px;background:#0075ff;color:white;border:none;border-radius:5px;cursor:pointer;}
.summary{background:#e0f7fa;padding:15px;margin-bottom:20px;border-radius:8px;}
</style>
</head>
<body>

<div class="container">
<h1>Mock Exam: <?php echo htmlspecialchars($exam_name); ?></h1>

<?php if(isset($_POST['submit'])): ?>
    <div class="summary">
        <h2>Your Score: <?php echo $score; ?> / <?php echo count($questions); ?></h2>
        <?php if($flagged): ?>
            <h3>Flagged Questions Summary:</h3>
            <?php foreach($flagged as $index): 
                $q = $questions[$index]; ?>
                <div style="border:1px solid red;padding:10px;margin-bottom:10px;">
                    <strong>Q<?php echo $index+1; ?>:</strong> <?php echo htmlspecialchars($q['question']); ?><br>
                    Correct Answer: <?php echo $q['correct_option']; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No questions were flagged.</p>
        <?php endif; ?>
    </div>
<?php else: ?>

<form method="post" id="examForm">
    <?php foreach($questions as $i => $q): ?>
        <div class="question" id="question-<?php echo $i; ?>">
            <button type="button" class="flag-btn" onclick="toggleFlag(<?php echo $i; ?>)">Flag</button>
            <p><strong>Q<?php echo $i+1; ?>:</strong> <?php echo htmlspecialchars($q['question']); ?></p>
            <label><input type="radio" name="answer[<?php echo $i; ?>]" value="A"> <?php echo htmlspecialchars($q['option_a']); ?></label><br>
            <label><input type="radio" name="answer[<?php echo $i; ?>]" value="B"> <?php echo htmlspecialchars($q['option_b']); ?></label><br>
            <label><input type="radio" name="answer[<?php echo $i; ?>]" value="C"> <?php echo htmlspecialchars($q['option_c']); ?></label><br>
            <label><input type="radio" name="answer[<?php echo $i; ?>]" value="D"> <?php echo htmlspecialchars($q['option_d']); ?></label>
        </div>
    <?php endforeach; ?>
    <input type="hidden" name="flagged" id="flaggedInput">
    <button type="submit" name="submit" class="btn">Submit Exam</button>
</form>

<script>
let flaggedQuestions = new Set();

function toggleFlag(index){
    const qDiv = document.getElementById("question-" + index);
    if(flaggedQuestions.has(index)){
        flaggedQuestions.delete(index);
        qDiv.classList.remove("flagged");
    } else {
        flaggedQuestions.add(index);
        qDiv.classList.add("flagged");
    }
}

// Submit flagged questions as hidden input
document.getElementById("examForm").addEventListener("submit", function(){
    document.getElementById("flaggedInput").value = JSON.stringify(Array.from(flaggedQuestions));
});
</script>

<?php endif; ?>
</div>


</body>
</html>