<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/header.php';
$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>
<h2>Blog</h2>
<div class="grid">
  <?php foreach($posts as $p): ?>
  <div class="card">
    <h3><?php echo htmlspecialchars($p['title']); ?></h3>
    <p class="meta"><?php echo htmlspecialchars(substr(strip_tags($p['content']),0,120)); ?>...</p>
    <p><a class="btn small" href="<?php echo BASE_URL; ?>/post.php?id=<?php echo $p['id'];?>">Read</a></p>
  </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
