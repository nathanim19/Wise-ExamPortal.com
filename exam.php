<?php
session_start();
include("database.php");

$exam_id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ?");
$stmt->execute([$exam_id]);
$questions = $stmt->fetchAll();
?>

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