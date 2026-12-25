<?php
session_start();
require __DIR__ . '/../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'], $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: index.php');
        exit;
    }
    $error = 'Invalid username or password';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Visit Aikbukak</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <span class="brand-mark">Visit <span>Aikbukak</span></span>
    <h3>Admin Panel</h3>
    <p class="sub">Sign in to manage your tours and bookings.</p>
    <?php if ($error): ?>
      <div class="alert-ok" style="background:#fbe8e8;border-color:#f0b7b7;color:#8e2c2c;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Username</label>
      <input name="username" class="form-control mb-3" required autofocus>
      <label>Password</label>
      <input type="password" name="password" class="form-control mb-4" required>
      <button class="btn-aik w-100" style="width:100%;padding:0.75rem;">Sign In</button>
    </form>
  </div>
</div>
</body>
</html>