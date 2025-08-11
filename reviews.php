<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/header.php';
$stmt = $pdo->query("SELECT * FROM reviews WHERE approved = 1 ORDER BY created_at DESC");
$reviews = $stmt->fetchAll();
?>
<h2>User Reviews</h2>
<div class="grid">
  <?php foreach($reviews as $r): ?>
    <div class="card">
      <p><strong><?php echo htmlspecialchars($r['name']); ?></strong> — <span class="meta"><?php echo intval($r['rating']); ?>/5</span></p>
      <p><?php echo nl2br(htmlspecialchars($r['message'])); ?></p>
    </div>
  <?php endforeach; ?>
</div>

<h3>Leave a review</h3>
<form action="<?php echo BASE_URL;?>/submit_review.php" method="POST" class="card">
  <div class="form-row"><label>Your name</label><input name="name" required></div>
  <div class="form-row"><label>Rating</label><select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select></div>
  <div class="form-row"><label>Message</label><textarea name="message" required></textarea></div>
  <div style="text-align:right"><button class="btn" type="submit">Send</button></div>
</form>

<p class="meta">Reviews will be visible once admin approves them.</p>
<?php require __DIR__ . '/inc/footer.php'; ?>
