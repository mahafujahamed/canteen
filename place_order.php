<?php
// place_order.php
require __DIR__ . '/inc/config.php';
header('Content-Type: application/json; charset=utf-8');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
  echo json_encode(['success'=>false,'message'=>'Invalid method']); exit;
}

$customer = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$food_id = intval($_POST['food_id'] ?? 0);
$quantity = max(1, intval($_POST['quantity'] ?? 1));
$pickup_time = $_POST['pickup_time'] ?? '';

if(!$customer || !$phone || !$food_id || !$pickup_time){
  echo json_encode(['success'=>false,'message'=>'Missing fields']); exit;
}

// basic datetime validation
$dt = date('Y-m-d H:i:s', strtotime($pickup_time));
$order_token = bin2hex(random_bytes(6));

$stmt = $pdo->prepare("INSERT INTO orders (customer_name,phone,email,food_id,quantity,pickup_time,order_token,status) VALUES (?,?,?,?,?,?,?,?)");
try{
  $stmt->execute([$customer,$phone,$email,$food_id,$quantity,$dt,$order_token,'Pending']);
  echo json_encode(['success'=>true,'token'=>$order_token]);
} catch(Exception $e){
  echo json_encode(['success'=>false,'message'=>'DB error: '.$e->getMessage()]);
}
