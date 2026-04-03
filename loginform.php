<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: labsolutions.php');
    exit;
}
$title = "Login";
include 'includes/header.php';
?>

<main>
  <div class="container-box">
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div style="display: flex; justify-content: center; padding-top: 60px;">
      <form action="login.php" method="POST">
        <div class="mb-3 row align-items-center">
          <label for="email" class="col-auto col-form-label" style="min-width:80px;">Email</label>
          <div class="col-auto">
            <input type="email" class="form-control" id="email" name="email" style="width:250px;" required />
          </div>
        </div>
        <div class="mb-3 row align-items-center">
          <label for="password" class="col-auto col-form-label" style="min-width:80px;">Password</label>
          <div class="col-auto">
            <input type="password" class="form-control" id="password" name="password" style="width:250px;" required />
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
      </form>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
