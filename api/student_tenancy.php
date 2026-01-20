<?php
// student_tenancy.php
require '../config/database.php';
header('Content-Type: application/json');

/* ---------- HELPER ---------- */
function clean($value) {
    return trim(htmlspecialchars($value ?? ''));
}

function yesNoToInt($value) {
    return $value === 'Yes' ? 1 : 0;
}




/*****-------New Recommended--- */

/* ---------- NORMALIZE INPUT ---------- */

$payment_completion  = isset($_POST['payment_completion']) && $_POST['payment_completion'] === 'Yes' ? 1 : 0;
$agreement_completed = isset($_POST['agreement_completed']) && $_POST['agreement_completed'] === 'Yes' ? 1 : 0;

// Ensure numeric for DECIMAL columns
$balance = is_numeric($_POST['balance'] ?? null) ? (float) $_POST['balance'] : 0.00;

// Ensure picture is a string
$picturePath = $picturePath ?? '';




/* ---------- REQUIRED FIELDS ---------- */
$required = [
    'first_name'           => 'First name',
    'last_name'            => 'Last name',
    'email'                => 'Email',
    'phone'                => 'Phone',
    'address'              => 'Address',
    'university'           => 'University',
    'study'                => 'Study',
    'yearly_rent'          => 'Yearly rent',

];

// Validation loop
foreach ($required as $field => $label) {
    if (!isset($_POST[$field]) || $_POST[$field] === '') {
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



/**---------PAYMENT_DATE VALIDATION--------- */


$payment_date = $_POST['payment_date'] ?? '';

if (!DateTime::createFromFormat('Y-m-d', $payment_date)) {
    echo json_encode([
        "status" => "error",
        "field" => "payment_date",
        "message" => "Invalid payment date"
    ]);
    exit;
}




/* ---------- DATABASE INSERT STATEMENT---------- */
$picturePath = $picturePath ?? '';


/*********UPDATE LOGIC */

/********* UPDATE / INSERT LOGIC *********/

try {

    $id = $_POST['id'] ?? null;

    if ($id) {
        // UPDATE
        $stmt = $pdo->prepare("
            UPDATE student_tenancy SET
                first_name = ?,
                last_name = ?,
                email = ?,
                phone = ?,
                address = ?,
                university = ?,
                study = ?,
                yearly_rent = ?,
                payment_completion = ?,
                balance = ?,
                payment_date = ?,
                picture = COALESCE(?, picture),
                agreement_completed = ?
            WHERE id = ?
        ");

        $stmt->execute([
            clean($_POST['first_name']),
            clean($_POST['last_name']),
            $email,
            clean($_POST['phone']),
            clean($_POST['address']),
            clean($_POST['university']),
            clean($_POST['study']),
            $rent,
            $payment_completion,
            $balance,
            $payment_date,
            $picturePath,
            $agreement_completed,
            $id
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "Student updated successfully"
        ]);

    } else {
        // INSERT (existing code)

        $stmt = $pdo->prepare("
            INSERT INTO student_tenancy
            (first_name,last_name,email,phone,address,university,study,
             yearly_rent,payment_completion,balance,payment_date,picture,agreement_completed)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            clean($_POST['first_name']),
            clean($_POST['last_name']),
            $email,
            clean($_POST['phone']),
            clean($_POST['address']),
            clean($_POST['university']),
            clean($_POST['study']),
            $rent,
            $payment_completion,
            $balance,
            $payment_date,
            $picturePath,
            $agreement_completed
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "Student added successfully"
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage() // OK for debugging; hide later
    ]);
}

            
        


    