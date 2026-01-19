<?php
// student_tenancy.php
require '../config/database.php';
header('Content-Type: application/json');

/* ---------- HELPER ---------- */
function clean($value) {
    return trim(htmlspecialchars($value ?? ''));
}

/* ---------- REQUIRED FIELDS ---------- */
$required = [
    'first_name' => 'First name',
    'last_name' => 'Last name',
    'email' => 'Email',
    'yearly_rent' => 'Yearly rent',
    'completion_payment' => 'Completion payment',
    'agreementCompleted' => 'Agreement status'
];

foreach ($required as $field => $label) {
    if (empty($_POST[$field])) {
        echo json_encode([
            "status" => "error",
            "field"  => $field,
            "message"=> "$label is required"
        ]);
        exit;
    }
}

/* ---------- FIELD VALIDATION ---------- */
$email = clean($_POST['email']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status"=>"error","field"=>"email","message"=>"Invalid email"]);
    exit;
}

$rent = clean($_POST['yearly_rent']);
if (!is_numeric($rent)) {
    echo json_encode(["status"=>"error","field"=>"yearly_rent","message"=>"Rent must be numeric"]);
    exit;
}

if (!empty($_POST['last_payment_date']) &&
    !DateTime::createFromFormat('Y-m-d', $_POST['last_payment_date'])) {
    echo json_encode(["status"=>"error","field"=>"last_payment_date","message"=>"Invalid date format"]);
    exit;
}

/* ---------- FILE UPLOAD ---------- */
$picturePath = null;

if (!empty($_FILES['picture']['name'])) {

    $allowedTypes = ['image/jpeg','image/png'];
    $maxSize = 2 * 1024 * 1024;

    if (!in_array($_FILES['picture']['type'], $allowedTypes)) {
        echo json_encode(["status"=>"error","message"=>"Only JPG or PNG allowed"]);
        exit;
    }

    if ($_FILES['picture']['size'] > $maxSize) {
        echo json_encode(["status"=>"error","message"=>"Image too large (max 2MB)"]);
        exit;
    }

    $ext = pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('student_', true) . "." . $ext;
    $uploadDir = "../uploads/students/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    move_uploaded_file($_FILES['picture']['tmp_name'], $uploadDir . $fileName);
    $picturePath = $fileName;
}

/* ---------- DATABASE INSERT STATEMENT---------- */
try {

    $stmt = $pdo->prepare("
        INSERT INTO student_tenancy
        (first_name,last_name,email,phone,address,university_name,course_of_study,
        yearly_rent,completed_payment,outstanding_balance,payment_date,picture,agreement_completed)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->execute([
        clean($_POST['first_name']),
        clean($_POST['last_name']),
        $email,
        clean($_POST['phone'] ?? null),
        clean($_POST['address'] ?? null),
        clean($_POST['university_name'] ?? null),
        clean($_POST['course_of_study'] ?? null),
        $rent,
        clean($_POST['completion_payment']),
        clean($_POST['outstanding_balance'] ?? null),
        clean($_POST['last_payment_date'] ?? null),
        $picturePath,
        clean($_POST['agreementCompleted'])
    ]);

    echo json_encode(["status"=>"success","message"=>"Student added successfully"]);

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message"=> "Database error"
        // Log $e->getMessage() internally, never expose it
    ]);
}