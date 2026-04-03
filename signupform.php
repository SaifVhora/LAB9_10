<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: labsolutions.php');
    exit;
}

$title = "Sign Up";
include 'includes/header.php';
?>

<main>
  <div class="container-box">
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div style="display:flex; justify-content:center;">
      <form action="signup.php" method="POST" style="width:500px;">
        <h2 class="red-title mb-4">Sign Up</h2>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">First Name</label>
            <input type="text" class="form-control" name="first_name" required />
          </div>
          <div class="col">
            <label class="form-label">Last Name</label>
            <input type="text" class="form-control" name="last_name" required />
          </div>
        </div>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required />
          </div>
          <div class="col">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" name="email" required />
          </div>
        </div>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required />
          </div>
          <div class="col">
            <label class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required />
            <div id="password-match"></div>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Address</label>
          <input type="text" class="form-control" name="address" />
        </div>

        <div class="row mb-3">
          <div class="col">
            <label class="form-label">City</label>
            <input type="text" class="form-control" name="city" />
          </div>
          <div class="col">
            <label class="form-label">Province</label>
            <input type="text" class="form-control" name="province" />
          </div>
          <div class="col">
            <label class="form-label">Postal Code</label>
            <input type="text" class="form-control" name="postal_code" />
          </div>
        </div>

        <button type="submit" id="submit-btn" class="btn btn-success w-100">Create Account</button>
        <p class="text-center mt-3">Already have an account? <a href="loginform.php">Login</a></p>
      </form>
    </div>
  </div>
</main>

<script src="js/passwordcheck.js"></script>
<?php include 'includes/footer.php'; ?>
