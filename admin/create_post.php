<?php
require __DIR__ . '/../inc/config.php';
if(!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true){
  header('Location: ' . BASE_URL . '/admin/login.php'); exit;
}
$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $title = trim($_POST['title'] ?? '');
  $content = trim($_POST['content'] ?? '');
  $slug = preg_replace('/[^a-z0-9\-]+/','-',strtolower(trim($_POST['slug'] ?? '')));
  if(!$slug) $slug = uniqid('p');
  if($title && $content){
    $stmt = $pdo->prepare("INSERT INTO posts (title,slug,content) VALUES (?,?,?)");
    $stmt->execute([$title,$slug,$content]);
    $msg = 'Post created';
  } else $msg = 'Missing fields';
}
require __DIR__ . '/../inc/header.php';
?>
<h2>Create Post</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="POST" class="card" style="max-width:700px">
  <div class="form-row"><label>Title</label><input name="title" required></div>
  <div class="form-row"><label>Slug (optional)</label><input name="slug"></div>
  <div class="form-row"><label>Content</label><textarea name="content" rows="8" required></textarea></div>
  <div style="text-align:right"><button class="btn" type="submit">Create</button></div>
</form>
<?php require __DIR__ . '/../inc/footer.php'; ?>
