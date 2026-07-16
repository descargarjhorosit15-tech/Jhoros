<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (attemptLogin($username, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Incorrect username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log in — Cipher Studio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="orb orb1"></div>
<div class="orb orb2"></div>
<div class="orb orb3"></div>
<div class="noise"></div>

<div class="login-shell">
  <div class="login-card">
    <div class="eyebrow"><span class="dot"></span>Hill Cipher · 2×2 Matrix Encryption</div>
    <h1>Cipher Studio</h1>
    <p class="sub">Sign in to use the cipher tool, view your history, and configure the default key.</p>

    <div class="card">
      <?php if ($error): ?>
        <div class="flash err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="field">
          <label>Username</label>
          <input type="text" name="username" placeholder="admin" autocomplete="username" required>
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
        </div>
        <button type="submit" class="run">Log in →</button>
      </form>

      <div class="hint" style="margin-top:18px; text-align:center;">
        Don't have an account? <a href="register.php" style="color:var(--cyan)">Create one</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
