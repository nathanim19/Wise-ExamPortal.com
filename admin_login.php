<?php
session_start();
include("database.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role='admin'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['admin_id']=$user['id'];
        header("Location: admin_dashboard.php");
    } else {
        $message = "Invalid Login!";
        $msg_color = "red";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="Sstyle.css">
</head>
<body>
    <!-- Floating animated shapes -->
    <div class="shape shape1"></div>
    <div class="shape shape2"></div>
    <div class="shape shape3"></div>

    <!-- Login card -->
    <div class="card">
        <h2>Admin Login</h2>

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

        <p style="margin-top:15px;">Back to <a href="index.php">Home</a></p>
    </div>
</body>
</html>