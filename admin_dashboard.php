<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}
include("database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="Admin_dashboard.css">
</head>
<body>
    <!-- Floating shapes for animated background -->
    <div class="shape shape1"></div>
    <div class="shape shape2"></div>
    <div class="shape shape3"></div>

    <div class="dashboard-container">
        <h1>Welcome, Admin</h1>
        <div class="cards-wrapper">
            <div class="dashboard-card">
                <h3>Create Exam</h3>
                <p>Add new exams for students.</p>
                <a href="create_exam.php" class="btn">Go</a>
            </div>
            
            <div class="dashboard-card">
                <h3>Add Questions</h3>
                <p>Add multiple-choice questions to exams.</p>
                <a href="add_question.php" class="btn">Go</a>
            </div>

            <!-- NEW CARD: Create Mock Exam -->
            <div class="dashboard-card">
                <h3>Create Mock Exam</h3>
                <p>Add a complete mock exam with multiple questions at once.</p>
                <a href="mock_exam.php" class="btn">Go</a>
            </div>

            <div class="dashboard-card">
                <h3>View Results</h3>
                <p>Check student results for all exams.</p>
                <a href="view_results.php" class="btn">Go</a>
            </div>

            <div class="dashboard-card">
                <h3>Logout</h3>
                <p>End session securely.</p>
                <a href="admin_logout.php" class="btn">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>