<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/header.php';

$token = $_GET['token'] ?? '';
if(!$token){ echo "<p>No order token provided. Place an order first.</p>"; require __DIR__.'/inc/footer.php'; exit; }
?>
<h2>Order Status</h2>
<div class="card">
  <p>Order Token: <strong><?php echo htmlspecialchars($token); ?></strong></p>
  <p>Status: <span id="status_pill" class="status-pill status-Pending"><span id="status_display">Pending</span></span></p>
  <p>Pickup time: <span id="pickup_time_display">—</span></p>
</div>

<!-- hidden token for JS -->
<input type="hidden" id="order_token" data-base="<?php echo BASE_URL; ?>" value="<?php echo htmlspecialchars($token); ?>">

<p class="meta">Keep this page open to receive a browser notification when your order is marked ready.</p>

<?php require __DIR__ . '/inc/footer.php'; ?>
