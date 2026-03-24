<?php
include("database.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if($stmt->rowCount() > 0){
        $message = "Email already registered. Please login.";
        $msg_color = "red";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'student')");
        $stmt->execute([$name,$email,$password]);
        $message = "Registration Successful!";
        $msg_color = "green";
    }
}
?>

<div class="card">
    <h2>Student Register</h2>

    <?php if(isset($message)): ?>
        <p class="message" style="color: <?= $msg_color ?>"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="name" required placeholder=" ">
            <label>Name</label>
        </div>

        <div class="form-group">
            <input type="email" name="email" required placeholder=" ">
            <label>Email</label>
        </div>

        <div class="form-group">
            <input type="password" name="password" required placeholder=" ">
            <label>Password</label>
        </div>

        <button type="submit">Register</button>
    </form>

    <p style="text-align:center; margin-top:10px;">
        Already have an account? <a href="student_login.php">Login</a>
    </p>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link rel="stylesheet" href="Sstyle.css">
</head>
<body>
    </html>