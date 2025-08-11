<?php
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/header.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p){ echo "<p>Post not found.</p>"; require __DIR__.'/inc/footer.php'; exit; }
?>
<article class="card">
  <h2><?php echo htmlspecialchars($p['title']); ?></h2>
  <p class="meta">Published <?php echo htmlspecialchars($p['created_at']); ?></p>
  <div><?php echo nl2br(htmlspecialchars($p['content'])); ?></div>
</article>
<?php require __DIR__ . '/inc/footer.php'; ?>
