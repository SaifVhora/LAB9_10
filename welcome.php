<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: loginform.php');
    exit;
}
$title = "Welcome";
include 'includes/header.php';
?>

<main>
  <div class="container-box">
    <h1 class="red-title">Welcome, new member!</h1>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
