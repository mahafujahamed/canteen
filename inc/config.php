<?php
// inc/config.php
session_start();

define('BASE_URL', '/canteen'); // <-- change if your folder name differs

// DB config for XAMPP default (root, no password)
$DB_HOST = '127.0.0.1';
$DB_NAME = 'canteen_db';
$DB_USER = 'root';
$DB_PASS = '';

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (Exception $e) {
  die('Database connection failed: ' . $e->getMessage());
}

// Hardcoded admin (simple)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'secret123'); // change to what you like
