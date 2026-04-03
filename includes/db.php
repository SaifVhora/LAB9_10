<?php
// includes/db.php
// Database connection — update credentials as needed
$host     = 'localhost';
$dbname   = 'lab9_10_db';
$username = 'root';
$password = '';

try {
$pdo = new PDO("mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4", $username, $password);    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
