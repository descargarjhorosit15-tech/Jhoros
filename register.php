<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $result = createAccount($username, $password, $confirm);

    if ($result['ok']) {
        // Auto-login right after signup
        attemptLogin($username, $password);
        header('Location: dashboard.php');
        exit;
    } else {
        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account — Cipher Studio</title>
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
    <h1>Create Account</h1>
    <p class="sub">Sign up to save your own default key matrix and keep a personal history of every operation.</p>

    <div class="card">
      <?php if ($error): ?>
        <div class="flash err"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="field">
          <label>Username</label>
          <input type="text" name="username" placeholder="yourname" value="<?= htmlspecialchars($username) ?>" autocomplete="username" required>
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="••••••••" autocomplete="new-password" required>
        </div>
        <div class="field">
          <label>Confirm Password</label>
          <input type="password" name="confirm_password" placeholder="••••••••" autocomplete="new-password" required>
        </div>
        <button type="submit" class="run">Create Account →</button>
      </form>

      <div class="hint" style="margin-top:18px; text-align:center;">
        Already have an account? <a href="index.php" style="color:var(--cyan)">Log in</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
