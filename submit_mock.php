<?php
// submit_mock.php
include("database.php");

// Get exam name and flagged questions (sent from JS as JSON)
$exam_name = $_POST['exam_name'];
$flagged_json = $_POST['flagged'] ?? '[]';
$flagged_questions = json_decode($flagged_json, true);

// Fetch all questions for the exam
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_name=?");
$stmt->execute([$exam_name]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = count($questions);
$score = 0;
$results = [];

foreach($questions as $i => $q){
    $student_answer = $_POST["answer_$i"] ?? '';
    $correct = $q['correct_option'];
    $is_correct = ($student_answer === $correct);
    if($is_correct) $score++;

    $results[] = [
        'number' => $i+1,
        'question' => $q['question'],
        'student_answer' => $student_answer,
        'correct_answer' => $correct,
        'flagged' => in_array($i, $flagged_questions)
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Exam Results</title>
<link rel="stylesheet" href="index.css">
<style>
body{padding:2rem; font-family:'Segoe UI', sans-serif; background:var(--color-bg); color:var(--color-text);}
.result-block{border:1px solid var(--color-bg-secondary); padding:1rem; margin-bottom:1rem; border-radius:8px; position:relative;}
.flagged{border:2px solid red;}
.correct{background: #16a34a33; padding:5px;}
.incorrect{background: #dc262633; padding:5px;}
</style>
</head>
<body>
<?php include("navbar.php"); ?>

<h2><?php echo htmlspecialchars($exam_name); ?> - Results</h2>
<p><strong>Score: <?php echo $score ?> / <?php echo $total ?></strong></p>

<h3>Flagged Questions Summary</h3>
<?php
$any_flagged = false;
foreach($results as $r){
    if($r['flagged']){
        $any_flagged = true;
        $correct_class = ($r['student_answer'] === $r['correct_answer']) ? "correct" : "incorrect";
        echo "<div class='result-block flagged'>
                <h4>Q{$r['number']}. {$r['question']}</h4>
                <p>Your Answer: <span class='$correct_class'>{$r['student_answer']}</span></p>
                <p>Correct Answer: {$r['correct_answer']}</p>
              </div>";
    }
}
if(!$any_flagged){
    echo "<p>No questions were flagged.</p>";
}
?>

<h3>All Questions</h3>
<?php
foreach($results as $r){
    $correct_class = ($r['student_answer'] === $r['correct_answer']) ? "correct" : "incorrect";
    echo "<div class='result-block";
    if($r['flagged']) echo " flagged";
    echo "'>
            <h4>Q{$r['number']}. {$r['question']}</h4>
            <p>Your Answer: <span class='$correct_class'>{$r['student_answer']}</span></p>
            <p>Correct Answer: {$r['correct_answer']}</p>
          </div>";
}
?>

<a href="take_mock.php?exam=<?php echo urlencode($exam_name) ?>">Retake Exam</a>
</body>
</html>