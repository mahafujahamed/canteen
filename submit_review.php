<?php
require __DIR__ . '/inc/config.php';
$name = trim($_POST['name'] ?? '');
$rating = intval($_POST['rating'] ?? 5);
$message = trim($_POST['message'] ?? '');
if(!$name || !$message){ header('Location: ' . BASE_URL . '/reviews.php'); exit; }
$stmt = $pdo->prepare("INSERT INTO reviews (name,rating,message,approved) VALUES (?,?,?,0)");
$stmt->execute([$name,$rating,$message]);
header('Location: ' . BASE_URL . '/reviews.php');
