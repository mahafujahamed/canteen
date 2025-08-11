<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/header.php';

// fetch 3 featured foods
$stmt = $pdo->query("SELECT * FROM food_items ORDER BY created_at DESC LIMIT 3");
$featured = $stmt->fetchAll();
?>
<section class="hero card">
  <div>
    <h1>Fresh food, ready when you are</h1>
    <p class="meta">Choose your time for pickup and get notified when your food is ready.</p>
    <p><a class="btn" href="<?php echo BASE_URL; ?>/menu.php">Order Now</a></p>
  </div>
  <div>
    <img src="<?php echo BASE_URL; ?>/assets/images/hero.jpg" style="max-width:320px;border-radius:10px" alt="hero">
  </div>
</section>

<h2 style="margin-top:20px">Featured</h2>
<div class="grid">
  <?php foreach($featured as $f): ?>
    <div class="card">
      <img class="food-image" src="<?php echo htmlspecialchars($f['image']); ?>" alt="">
      <h3><?php echo htmlspecialchars($f['name']); ?></h3>
      <p class="meta"><?php echo htmlspecialchars($f['description']); ?></p>
      <p class="price">$<?php echo number_format($f['price'],2); ?></p>
      <p><button class="btn order-btn" data-food-id="<?php echo $f['id'];?>" data-food-name="<?php echo htmlspecialchars($f['name']);?>" data-food-price="<?php echo $f['price'];?>">Order</button></p>
    </div>
  <?php endforeach; ?>
</div>

<!-- include order modal -->
<div id="orderModal" class="order-modal">
  <div class="box">
    <button id="orderModalClose" class="btn small" style="float:right">Close</button>
    <h3>Order: <span id="food_name"></span></h3>
    <p class="meta">Price: $<span id="price_preview"></span></p>
    <form id="orderForm" action="<?php echo BASE_URL; ?>/place_order.php" data-base="<?php echo BASE_URL; ?>" method="POST">
      <input type="hidden" name="food_id" id="food_id">
      <div class="form-row"><label>Your name</label><input name="customer_name" id="customer_name" required></div>
      <div class="form-row"><label>Phone</label><input name="phone" required></div>
      <div class="form-row"><label>Email</label><input name="email" type="email"></div>
      <div class="form-row"><label>Quantity</label><input name="quantity" id="qty" type="number" min="1" value="1"></div>
      <div class="form-row"><label>Pickup time</label><input name="pickup_time" type="datetime-local" required></div>
      <div style="text-align:right"><button class="btn" type="submit">Place Order</button></div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
