<?php
// api_order_status.php
require __DIR__ . '/inc/config.php';
header('Content-Type: application/json; charset=utf-8');

$token = $_GET['token'] ?? '';
if(!$token){
  echo json_encode(['success'=>false,'message'=>'No token']); exit;
}

$stmt = $pdo->prepare("SELECT o.*, f.name as food_name FROM orders o LEFT JOIN food_items f ON f.id = o.food_id WHERE o.order_token = ?");
$stmt->execute([$token]);
$o = $stmt->fetch();
if(!$o){
  echo json_encode(['success'=>false,'message'=>'Order not found']); exit;
}

echo json_encode([
  'success' => true,
  'order_id' => $o['id'],
  'status' => $o['status'],
  'pickup_time' => $o['pickup_time'],
  'food_name' => $o['food_name'],
  'created_at' => $o['created_at'],
]);
