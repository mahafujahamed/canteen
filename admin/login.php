<?php
require __DIR__ . '/../inc/config.php';

if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    // Hardcoded credentials
    if ($u === 'mahafuj' && $p === 'mahafuj123') {
        session_regenerate_id(true);
        $_SESSION['admin_logged'] = true;
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    } else {
        $msg = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
<div class="container" style="max-width:420px;margin-top:40px">
    <div class="card">
        <h2>Admin Login</h2>
        <?php if ($msg) echo '<p style="color:red">' . $msg . '</p>'; ?>
        <form method="POST">
            <div class="form-row">
                <label>Username</label>
                <input name="username" required>
            </div>
            <div class="form-row">
                <label>Password</label>
                <input name="password" type="password" required>
            </div>
            <div style="text-align:right">
                <button class="btn" type="submit">Login</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
