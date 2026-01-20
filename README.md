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