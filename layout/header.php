<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Tenancy</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/STUDENT_HOSTEL_MANAGEMENT/assets/css/app.css">

</head>

<body>

  <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top;>
    <div class=" container-fluid">
    <a class="navbar-brand" href="/STUDENT_HOSTEL_MANAGEMENT/public/index.php">
      Student Tenancy
    </a>


    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto">

        <li class="nav-item">
          <a class="nav-link" href="/STUDENT_HOSTEL_MANAGEMENT/public/index.php">Home</a>
        </li>

        <div class="position-absolute top-50 start-50 translate-middle">
          <h5 class="mb-0 text-success fw-bold">
            Student Hostel Management
          </h5>
        </div>

        <!--- Authentication with Modal------>

        <?php if (!isLoggedIn()): ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            Account
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/STUDENT_HOSTEL_MANAGEMENT/auth/register.php">Register</a></li>
            <li><a class="dropdown-item" href="/STUDENT_HOSTEL_MANAGEMENT/auth/login.php">Login</a></li>
          </ul>
        </li>
        <?php endif; ?>

      </ul>

      <?php if (isLoggedIn()): ?>
      <a href="/STUDENT_HOSTEL_MANAGEMENT/auth/logout.php" class="btn btn-outline-danger">
        Logout
      </a>
      <?php endif; ?>

    </div>
    </div>
  </nav>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Bootstrap JS (with Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>




  <?php 

 require_once __DIR__ . '/../layout/carousel.php';

 ?>