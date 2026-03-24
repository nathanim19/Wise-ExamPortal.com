<?php
session_start();
include("database.php");

$stmt = $conn->query("
SELECT users.name, exams.title, results.score, results.total_questions, results.submitted_at
FROM results
JOIN users ON results.student_id = users.id
JOIN exams ON results.exam_id = exams.id
ORDER BY results.submitted_at DESC
");

$results = $stmt->fetchAll();
?>

<h2>Student Results</h2>

<table border="1">
<tr>
<th>Student</th>
<th>Exam</th>
<th>Score</th>
<th>Total</th>
<th>Date</th>
</tr>

<?php foreach($results as $row): ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['title'] ?></td>
<td><?= $row['score'] ?></td>
<td><?= $row['total_questions'] ?></td>
<td><?= $row['submitted_at'] ?></td>
</tr>
<?php endforeach; ?>
</table>