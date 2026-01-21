<?php
// pages/update_student.php

$pdo = require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method');
}

/* ---------- BASIC VALIDATION ---------- */
if (empty($_POST['id'])) {
    die('Student ID is missing');
}

$id = (int) $_POST['id'];

/* ---------- HELPERS ---------- */
function clean($value)
{
    return trim($value ?? '');
}

function yesNoToInt($value)
{
    return $value === '1' || $value === 1 ? 1 : 0;
}

/* ---------- SANITIZE INPUT ---------- */
$first_name  = clean($_POST['first_name']);
$last_name   = clean($_POST['last_name']);
$email       = clean($_POST['email']);
$phone       = clean($_POST['phone']);
$address     = clean($_POST['address']);
$university  = clean($_POST['university']);
$study       = clean($_POST['study']);
$yearly_rent = (float) ($_POST['yearly_rent'] ?? 0);
$balance     = (float) ($_POST['balance'] ?? 0);
$payment_date = $_POST['payment_date'] ?? null;

$payment_completion  = yesNoToInt($_POST['payment_completion'] ?? 0);
$agreement_completed = yesNoToInt($_POST['agreement_completed'] ?? 0);

/* ---------- EMAIL VALIDATION ---------- */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email address');
}

/* ---------- IMAGE UPLOAD (OPTIONAL) ---------- */
$pictureName = null;

if (!empty($_FILES['picture']['name'])) {

    $allowedTypes = ['image/jpeg', 'image/png'];
    if (!in_array($_FILES['picture']['type'], $allowedTypes)) {
        die('Only JPG and PNG images are allowed');
    }

    $uploadDir = __DIR__ . '/../uploads/students/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
    $pictureName = uniqid('student_', true) . '.' . $ext;

    move_uploaded_file(
        $_FILES['picture']['tmp_name'],
        $uploadDir . $pictureName
    );
}

/* ---------- UPDATE QUERY ---------- */
$sql = "
    UPDATE student_tenancy SET
        first_name = :first_name,
        last_name = :last_name,
        email = :email,
        phone = :phone,
        address = :address,
        university = :university,
        study = :study,
        yearly_rent = :yearly_rent,
        balance = :balance,
        payment_date = :payment_date,
        payment_completion = :payment_completion,
        agreement_completed = :agreement_completed
";

/* Only update picture if a new one was uploaded */
if ($pictureName !== null) {
    $sql .= ", picture = :picture";
}

$sql .= " WHERE id = :id";

$stmt = $pdo->prepare($sql);

/* ---------- BIND PARAMETERS ---------- */
$stmt->bindValue(':first_name', $first_name);
$stmt->bindValue(':last_name', $last_name);
$stmt->bindValue(':email', $email);
$stmt->bindValue(':phone', $phone);
$stmt->bindValue(':address', $address);
$stmt->bindValue(':university', $university);
$stmt->bindValue(':study', $study);
$stmt->bindValue(':yearly_rent', $yearly_rent);
$stmt->bindValue(':balance', $balance);
$stmt->bindValue(':payment_date', $payment_date);
$stmt->bindValue(':payment_completion', $payment_completion, PDO::PARAM_INT);
$stmt->bindValue(':agreement_completed', $agreement_completed, PDO::PARAM_INT);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);

if ($pictureName !== null) {
    $stmt->bindValue(':picture', $pictureName);
}

/* ---------- EXECUTE ---------- */
$stmt->execute();

/* ---------- REDIRECT ---------- */
header('Location: ../public/index.php?updated=1');
exit;