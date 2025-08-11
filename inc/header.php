<?php
// inc/header.php
// include after inc/config.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>University Canteen</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="<?php echo BASE_URL; ?>/index.php"> Smart Canteen</a>
    <nav class="main-nav">
      <a href="<?php echo BASE_URL; ?>/menu.php">Food</a>
      <a href="<?php echo BASE_URL; ?>/blog.php">Blog</a>
      <a href="<?php echo BASE_URL; ?>/reviews.php">Reviews</a>
      <a href="<?php echo BASE_URL; ?>/order_status.php">Order Status</a>
      <a class="admin-link" href="<?php echo BASE_URL; ?>/admin/login.php">Admin</a>
    </nav>
  </div>
</header>
<main class="container">
