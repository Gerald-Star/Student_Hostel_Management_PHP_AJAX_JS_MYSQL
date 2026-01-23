# SEARCH LINKS

## JQUERY 



What is JQUERY - W3Schools
OFFICIAL LINK JQUERY
https://cdnjs.com/libraries/jquery


<form action="store_student.php" method="POST" enctype="" class="row g-3">

 $stmt->execute([
        clean($_POST['first_name']),
        clean($_POST['last_name']),
        $email,
        clean($_POST['phone'] ?? null),
        clean($_POST['address'] ?? null),
        clean($_POST['university'] ?? null),
        clean($_POST['study'] ?? null),
        $rent,
        clean($_POST['payment_completion']),
        clean($_POST['balance'] ?? null),
        clean($_POST['payment_date'] ?? null),
        $picturePath,
        clean($_POST['agreement_completed'])
    ]);







    catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message"=> "Database error"
        // Log $e->getMessage() internally, never expose it
    ]);


    Correct INT values for DB (0 / 1)

✔ Numeric balance guaranteed

✔ Picture always a string

✔ Matches PDO + DECIMAL + TINYINT columns


Pure PHP → Admin pages, auth, setup

AJAX CRUD → Forms, tables, dashboards




Your current project already shows:

API endpoints

JSON responses

Validation

File uploads

Modern UI


Toast notifications

Modal stays open/closed

Table refreshes automatically

Image preview.



Why placing Bootstrap Toast at the top of <body> is correct
✔ Toasts are global UI components

They are not tied to a modal, form, or page section.

Placing them:

<body>
  <!-- Toast here -->
  <!-- Modal here -->
  <!-- Page content -->
</body>



Bootstrap validation UI
Difference usage of Bootstrap’s invalid-feedback and <div class="invalid-feedback">...</div>
unless ONE of these is true:

1️⃣ The input has .is-invalid class
OR
2️⃣ The <form> has .was-validated




PHP validation does NOT replace required.
required improves UX, PHP protects your system.
Production apps use both.





Validation Philosophy (Production Standard)
Layer	Purpose	Can be bypassed?
HTML required	UX (instant feedback)	✅ Yes
JS validation	UX + control	✅ Yes
PHP validation	Security + data integrity	❌ No

PHP validation is mandatory
HTML/JS validation is for user experience

Recruiters expect all three.

❌ What happens if you rely ONLY on PHP validation?

User submits empty form

Server responds with error

Page doesn’t explain which field

Bad UX

Slower feedback

🚨 Recruiter will see this as backend-only thinking, not full-stack.

✅ What happens if you rely ONLY on required?

JS can be disabled

Requests can be forged

Invalid data reaches DB

🚨 Security issue.

✅ BEST PRACTICE (What You Should Do)

✔ Keep required
✔ Use JS checkValidity()
✔ Validate again in PHP

This is industry standard.



Bootstrap Validation UI (Professional UX)
HTML
<form id="studentForm" class="needs-validation" novalidate>

<input type="text" name="firstname" class="form-control" required>
<div class="invalid-feedback">First name is required</div>



NEXT (OPTIONAL BUT POWERFUL)

If you want, I can:

Add CSRF protection

Add edit/delete via AJAX

Add pagination + search

Help you write a README recruiters love


Production-Ready Validation Stack (What Recruiters Like)
Layer	Purpose
HTML required	Fast UX
JS checkValidity()	AJAX compatibility
PHP validation	Security



Bootstrap validation UI

Proper PHP-side validation

Reusable JS validation function


If you want, next we can add:

✏️ Edit student (modal reuse)

🗑️ Delete with confirmation

🔍 Search & filter

📄 Pagination

🔐 Admin login




STUDENT_HOSTEL_MANAGEMENT/
│
├── public/
│   └── index.php
│
├── api/
│   └── student_store.php
│
├── config/
│   └── database.php
│
├── uploads/
│   └── students/
│
└── README.md




PDO prepared statements

✅ Server-side validation (email, numeric, date)

✅ File size + MIME validation

✅ Bootstrap success/error toast

✅ Clear folder structure (enterprise-style)



PDO + Prepared Statements (MANDATORY)




Column-by-column verification (from DESCRIBE student_tenancy)

I’ll compare what you expect vs what the DB actually has.






What changed for half-width UI

Wrapped the form in a Bootstrap card to look neat.

Used row justify-content-center + col-lg-6 → makes the form about half width on large screens, full width on small screens.

Added shadow for nicer visual separation.

Buttons aligned with d-flex justify-content-between for clean layout.


Pro debugging tip

To instantly verify what DB & table PHP is using:

$stmt = $pdo->query("SELECT DATABASE()");
var_dump($stmt->fetchColumn());
exit;



<div id="responseToast"
     class="toast align-items-center border-0"
     role="alert"
     aria-live="assertive"
     aria-atomic="true">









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

            
        
        <!-----
<div class="row justify-content-center min-vh-100 align-items-center">
  <div class="col-md-5">
    <div class="card shadow p-4">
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
</div>
</div>

--->





$('#studentForm').on('submit', function(e) {
    e.preventDefault();

    const form = this;
    form.classList.add('was-validated');

    if (!form.checkValidity()) {
      return;
    }

    let formData = new FormData(form);

    $.ajax({
      url: '../api/student_tenancy.php', // ✅ FIXED
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      dataType: 'json',

      success: function(res) {

        $('#toastMessage').text(res.message);

        let toastEl = document.getElementById('responseToast');
        toastEl.className =
          'toast text-bg-' + (res.status === 'success' ? 'success' : 'danger');

        new bootstrap.Toast(toastEl).show();

        if (res.status === 'success') {
          form.reset();
          form.classList.remove('was-validated');

          // ✅ Bootstrap 5 modal close
          const modalEl = document.getElementById('formModal');
          const modal = bootstrap.Modal.getInstance(modalEl);
          modal.hide();


          //THE KEY FIX
          loadStudents();
        }
      }
    });
  });





    