<?php
/**
 * Expects (optional): $pageTitle, $pageSub, $activePage, $wide
 * Must be included AFTER auth.php's requireLogin() has run.
 */
$pageTitle = $pageTitle ?? 'Cipher Studio';
$activePage = $activePage ?? '';
$wide = $wide ?? false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> — Cipher Studio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="orb orb1"></div>
<div class="orb orb2"></div>
<div class="orb orb3"></div>
<div class="noise"></div>

<div class="topbar">
  <a href="dashboard.php" class="brand"><span class="dot"></span>Cipher Studio</a>
  <div class="nav-links">
    <a href="dashboard.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
    <a href="history.php" class="<?= $activePage === 'history' ? 'active' : '' ?>">History</a>
    <a href="config.php" class="<?= $activePage === 'config' ? 'active' : '' ?>">Config</a>
  </div>
  <div class="user-chip">
    <span class="who">Signed in as <?= htmlspecialchars(currentUser() ?? '') ?></span>
    <a href="logout.php" class="logout-btn">Sign out</a>
  </div>
</div>

<div class="wrap<?= $wide ? ' wide' : '' ?>">
