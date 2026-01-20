<?php
// edit_student.php
//require __DIR__ . '/../config/database.php';
 // include your database connection


// edit_student.php
$pdo = require __DIR__ . '/../config/database.php';

if (!isset($_GET['id'])) {
    die("Student ID not provided.");
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM student_tenancy WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    die("Student not found.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="container mt-5">
    <!----->
    <div class="row justify-content-center">
      <!-- Form column: half width on large screens -->
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-lg">
          <div class="card-body">


            <!----->
            <h2>Edit Student: <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h2>
            <form action="update_student.php" method="post">
              <!-- Hidden field to hold student ID -->
              <input type="hidden" name="id" value="<?= htmlspecialchars($student['id']) ?>">

              <div class="mb-3">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name"
                  value="<?= htmlspecialchars($student['first_name']) ?>" required>
              </div>

              <div class="mb-3">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name"
                  value="<?= htmlspecialchars($student['last_name']) ?>" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                  value="<?= htmlspecialchars($student['email']) ?>" required>
              </div>

              <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone"
                  value="<?= htmlspecialchars($student['phone']) ?>">
              </div>

              <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address"
                  value="<?= htmlspecialchars($student['address']) ?>">
              </div>

              <div class="mb-3">
                <label for="university" class="form-label">University</label>
                <input type="text" class="form-control" id="university" name="university"
                  value="<?= htmlspecialchars($student['university']) ?>">
              </div>

              <div class="mb-3">
                <label for="study" class="form-label">Study</label>
                <input type="text" class="form-control" id="study" name="study"
                  value="<?= htmlspecialchars($student['study']) ?>">
              </div>

              <div class="mb-3">
                <label for="yearly_rent" class="form-label">Yearly Rent</label>
                <input type="number" class="form-control" id="yearly_rent" name="yearly_rent"
                  value="<?= htmlspecialchars($student['yearly_rent']) ?>">
              </div>

              <div class="mb-3">
                <label for="balance" class="form-label">Balance</label>
                <input type="number" class="form-control" id="balance" name="balance"
                  value="<?= htmlspecialchars($student['balance']) ?>">
              </div>

              <div class="mb-3">
                <label for="payment_date" class="form-label">Payment Date</label>
                <input type="date" class="form-control" id="payment_date" name="payment_date"
                  value="<?= htmlspecialchars($student['payment_date']) ?>">
              </div>

              <div class="mb-3">
                <label for="payment_completion" class="form-label">Payment Completed</label>
                <select class="form-select" id="payment_completion" name="payment_completion">
                  <option value="1" <?= $student['payment_completion'] == 1 ? 'selected' : '' ?>>Yes</option>
                  <option value="0" <?= $student['payment_completion'] == 0 ? 'selected' : '' ?>>No</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="agreement_completed" class="form-label">Agreement Completed</label>
                <select class="form-select" id="agreement_completed" name="agreement_completed">
                  <option value="1" <?= $student['agreement_completed'] == 1 ? 'selected' : '' ?>>Yes</option>
                  <option value="0" <?= $student['agreement_completed'] == 0 ? 'selected' : '' ?>>No</option>
                </select>
              </div>

              <button type="submit" class="btn btn-primary">Update Student</button>
              <a href="students_list.php" class="btn btn-secondary ms-2">Cancel</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
  </script>
</body>

</html>