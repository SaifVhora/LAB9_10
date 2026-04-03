<?php
session_start();
$title = "Lab Solutions";
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    echo '<main><div class="container-box">
        <div class="alert alert-warning">You must be logged in to view this page.
        <a href="loginform.php">Login here</a>.</div>
    </div></main>';
    include 'includes/footer.php';
    exit;
}
?>

<main>
  <div class="container-box">
    <h1 class="red-title">Lab Solutions</h1>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
