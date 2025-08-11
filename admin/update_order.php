<?php
require __DIR__ . '/../inc/config.php';
if(!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true){
  header('Location: ' . BASE_URL . '/admin/login.php'); exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  if(isset($_POST['order_id']) && isset($_POST['new_status'])){
    $id = intval($_POST['order_id']);
    $status = $_POST['new_status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    // redirect back
    header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit;
  }
  // approve review
  if(isset($_POST['approve_review_id'])){
    $rid = intval($_POST['approve_review_id']);
    $pdo->prepare("UPDATE reviews SET approved = 1 WHERE id = ?")->execute([$rid]);
    header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit;
  }
}

header('Location: ' . BASE_URL . '/admin/dashboard.php');
