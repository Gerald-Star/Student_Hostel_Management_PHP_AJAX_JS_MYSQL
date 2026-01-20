<?php

/***
 * config/database.php
✔ PDO
✔ Exceptions
✔ Secure
✔ 
 */

// config/config.php<?php
$host = 'localhost';
$db   = 'hostel_residents';
$user = 'root';
$pass = 'user';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    return $pdo; // ✅ THIS IS THE KEY LINE
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

?>