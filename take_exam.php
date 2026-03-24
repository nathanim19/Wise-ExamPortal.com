<?php
session_start();
include("database.php");

if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
}

$exam_id = $_GET['exam_id'];

$stmt = $conn->prepare("SELECT * FROM exams WHERE id=?");
$stmt->execute([$exam_id]);
$exam = $stmt->fetch();

$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id=?");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();
?>

<h2><?php echo $exam['title']; ?></h2>
<div id="timer"></div>

<form method="POST" action="submit_exam.php">
<input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

<?php foreach($questions as $q): ?>
    <p><?php echo $q['question']; ?></p>
    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="A"> <?php echo $q['option_a']; ?><br>
    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="B"> <?php echo $q['option_b']; ?><br>
    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="C"> <?php echo $q['option_c']; ?><br>
    <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="D"> <?php echo $q['option_d']; ?><br>
    <hr>
<?php endforeach; ?>

<button type="submit">Submit Exam</button>
</form>

<script>
let time = <?php echo $exam['duration']; ?> * 60;

let timer = setInterval(function(){
    let minutes = Math.floor(time/60);
    let seconds = time%60;

    document.getElementById("timer").innerHTML =
        minutes + ":" + (seconds<10?"0":"") + seconds;

    time--;

    if(time < 0){
        clearInterval(timer);
        alert("Time is up!");
        document.querySelector("form").submit();
    }
},1000);
</script>
<input type="hidden" name="flagged" id="flaggedInput">
<script>
// Before form submit, pass flagged questions
document.getElementById("examForm").addEventListener("submit", function(e){
    document.getElementById("flaggedInput").value = JSON.stringify(Array.from(flaggedQuestions));
});
</script>