<?php
// student_fetch.php
require '../config/database.php';
header('Content-Type: application/json');

$stmt = $pdo->query("
    SELECT id, first_name, last_name, phone, email,address,
           university, study, yearly_rent,
           balance, picture, payment_completion, payment_date,
           agreement_completed
    FROM student_tenancy
    ORDER BY id DESC
");

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));