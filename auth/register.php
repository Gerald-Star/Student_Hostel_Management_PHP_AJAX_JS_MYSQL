<?php

require_once __DIR__ . '/../init.php';          // ✅ FIRST
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../layout/header.php';


$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match";
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (email, password, role)
            VALUES (?, ?, 'admin')
        ");
        $stmt->execute([$email, $hash]);

        header('Location: login.php');
        exit;
    }
}
?>



<div class="container">
  <div class="row justify-content-center min-vh-100 align-items-center overlay">
    <div class="col-md-6">
      <div class="card shadow-sm p-4" style="z-index: 1050;">
        <h3 class="text-center mb-4">Create Account</h3>

        <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= $e ?></div>
        <?php endforeach; ?>

        <form method="post">
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>

          <button class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3">
          Already registered? <a href="login.php">Login</a>
        </p>
      </div>
    </div>
  </div>
</div>