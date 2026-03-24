<?php
include("database.php");

// Admin details
$email = "solomonwendimu@gmail.com";
$password = password_hash("solo123", PASSWORD_DEFAULT); // hash password
$role = "admin";

// Insert into database
$stmt = $conn->prepare("INSERT INTO users (email,password,role) VALUES (?,?,?)");
$stmt->execute([$email,$password,$role]);

echo "Admin account created!";
?>