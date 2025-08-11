<?php
require __DIR__ . '/../inc/config.php';
if(!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true){
  header('Location: ' . BASE_URL . '/admin/login.php'); exit;
}
require __DIR__ . '/../inc/header.php';

// fetch orders
$stmt = $pdo->query("SELECT o.*, f.name as food_name FROM orders o LEFT JOIN food_items f ON f.id = o.food_id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>
<h2>Admin Dashboard</h2>

<p><a class="btn" href="<?php echo BASE_URL; ?>/admin/create_post.php">Create Blog Post</a>
<a class="btn" style="background:#6b7280" href="<?php echo BASE_URL; ?>/admin/logout.php">Logout</a></p>

<h3>Orders</h3>
<div class="grid">
<?php foreach($orders as $o): ?>
  <div class="card">
    <p><strong><?php echo htmlspecialchars($o['customer_name']); ?></strong> — <?php echo htmlspecialchars($o['food_name']); ?> x<?php echo $o['quantity']; ?></p>
    <p>Pickup: <?php echo $o['pickup_time']; ?></p>
    <p>Status: <span class="status-pill status-<?php echo $o['status']; ?>"><?php echo $o['status']; ?></span></p>
    <form method="POST" action="<?php echo BASE_URL; ?>/admin/update_order.php">
      <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
      <select name="new_status">
        <option <?php if($o['status']=='Pending') echo 'selected'; ?>>Pending</option>
        <option <?php if($o['status']=='Preparing') echo 'selected'; ?>>Preparing</option>
        <option <?php if($o['status']=='Ready') echo 'selected'; ?>>Ready</option>
        <option <?php if($o['status']=='Completed') echo 'selected'; ?>>Completed</option>
        <option <?php if($o['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
      </select>
      <div style="margin-top:8px;text-align:right"><button class="btn small" type="submit">Update</button></div>
    </form>
  </div>
<?php endforeach; ?>
</div>

<h3 style="margin-top:20px">Pending Reviews</h3>
<?php
$r = $pdo->query("SELECT * FROM reviews WHERE approved = 0 ORDER BY created_at DESC")->fetchAll();
foreach($r as $rev): ?>
  <div class="card">
    <p><strong><?php echo htmlspecialchars($rev['name']); ?></strong> — <?php echo intval($rev['rating']); ?>/5</p>
    <p><?php echo nl2br(htmlspecialchars($rev['message'])); ?></p>
    <form method="POST" action="<?php echo BASE_URL; ?>/admin/update_order.php" style="display:inline-block">
      <!-- we will reuse update_order endpoint to approve reviews if using admin actions server-side -->
      <input type="hidden" name="approve_review_id" value="<?php echo $rev['id']; ?>">
      <button class="btn small" type="submit">Approve</button>
    </form>
  </div>
<?php endforeach; ?>

<?php require __DIR__ . '/../inc/footer.php'; ?>
