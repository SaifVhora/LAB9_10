<?php
// login.php — Action page for loginform.php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loginform.php');
    exit;
}

// Get and sanitize input
$email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$password = trim($_POST['password']);

// Remove special characters
$email    = htmlspecialchars($email);
$password = htmlspecialchars($password);

// Retrieve user from database
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    // Set session variables
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email']    = $user['email'];

    header('Location: welcome.php');
    exit;
} else {
    $_SESSION['error'] = "Invalid email or password.";
    header('Location: loginform.php');
    exit;
}
