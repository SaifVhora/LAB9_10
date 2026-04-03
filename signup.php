<?php
// signup.php — Action page for signupform.php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signupform.php');
    exit;
}

// Get and sanitize all inputs
$first_name  = htmlspecialchars(trim($_POST['first_name']));
$last_name   = htmlspecialchars(trim($_POST['last_name']));
$username    = htmlspecialchars(trim($_POST['username']));
$email       = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$password    = trim($_POST['password']);
$confirm_pw  = trim($_POST['confirm_password']);
$address     = htmlspecialchars(trim($_POST['address']));
$city        = htmlspecialchars(trim($_POST['city']));
$province    = htmlspecialchars(trim($_POST['province']));
$postal_code = htmlspecialchars(trim($_POST['postal_code']));

// Validate passwords match
if ($password !== $confirm_pw) {
    $_SESSION['error'] = "Passwords do not match.";
    header('Location: signupform.php');
    exit;
}

// Hash the password using BCRYPT (PASSWORD_DEFAULT)
$options        = ['cost' => 12];
$hashedPassword = password_hash($password, PASSWORD_DEFAULT, $options);

// Insert into database
try {
    $stmt = $pdo->prepare("INSERT INTO users 
        (first_name, last_name, username, email, password, address, city, province, postal_code)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $first_name, $last_name, $username, $email, $hashedPassword,
        $address, $city, $province, $postal_code
    ]);

    // Set session and redirect to welcome page
    $userId = $pdo->lastInsertId();
    $_SESSION['user_id']  = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['email']    = $email;

    header('Location: welcome.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Registration failed. Email or username may already exist.";
    header('Location: signupform.php');
    exit;
}
