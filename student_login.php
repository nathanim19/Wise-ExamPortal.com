<?php
session_start();
include("database.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role='student'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['student_id']=$user['id'];
        header("Location: student_dashboard.php");
    } else {
        echo "Invalid Login!";
    }
}
?>

<div class="card">
    <h2>Student Login</h2>

    <?php if(isset($message)): ?>
        <p class="message" style="color: <?= $msg_color ?>"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="email" name="email" required placeholder=" ">
            <label>Email</label>
        </div>

        <div class="form-group">
            <input type="password" name="password" required placeholder=" ">
            <label>Password</label>
        </div>

        <button type="submit">Login</button>
    </form>

    <p style="margin-top:15px;">Don't have an account? <a href="student_register.php">Register</a></p>
</div>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link rel="stylesheet" href="Students_login.css">
</head>
<body>