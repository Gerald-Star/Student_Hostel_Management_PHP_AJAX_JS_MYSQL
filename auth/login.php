<?php
// auth/login.php
require_once '../config/database.php';

require_once __DIR__ . '/../init.php';            // ✅ FIRST
//require_once __DIR__ . '/../layout/header.php';  // ✅ THEN HTML



$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        header('Location: /STUDENT_HOSTEL_MANAGEMENT/public/index.php');
        exit;
    } else {
        $error = "Invalid login credentials";
    }
}
?>

<!-- ONLY HTML AFTER LOGIC -->
<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="overlay d-flex justify-content-center align-items-center">
  <div class="card shadow p-4" style="min-width: 450px; max-width: 500px; z-index: 1000;">
    <h3 class="text-center mb-4">Login</h3>

    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
      <button class="btn btn-success w-100">Login</button>
    </form>
  </div>
</div>