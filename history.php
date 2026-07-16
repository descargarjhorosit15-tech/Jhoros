<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cipher.php';
requireLogin();

$cleared = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'clear') {
    clearHistory();
    $cleared = true;
}

$history = loadHistory();

$pageTitle = 'History';
$activePage = 'history';
$wide = true;
require __DIR__ . '/includes/header.php';
?>

<div class="eyebrow"><span class="dot"></span>Full Operation Log</div>
<h1>History</h1>
<p class="sub">Every encrypt and decrypt operation you've run, along with the key matrix used for each.</p>

<div class="card">
  <?php if ($cleared): ?>
    <div class="flash ok">History has been cleared.</div>
  <?php endif; ?>

  <div class="log-head" style="margin-bottom:16px;">
    <span><?= count($history) ?> entr<?= count($history) === 1 ? 'y' : 'ies' ?></span>
    <?php if (!empty($history)): ?>
      <form method="POST" onsubmit="return confirm('Are you sure you want to clear all history?');" style="margin:0;">
        <input type="hidden" name="action" value="clear">
        <button type="submit" class="btn-outline btn-danger" style="background:none; font-family:inherit; letter-spacing:normal;">Clear history</button>
      </form>
    <?php endif; ?>
  </div>

  <?php if (empty($history)): ?>
    <div class="log-empty">You haven't logged any operations yet. <a href="dashboard.php" style="color:var(--cyan)">Go to Dashboard</a> to get started.</div>
  <?php else: ?>
    <?php foreach ($history as $entry): ?>
      <div class="log-item">
        <span class="log-mode <?= $entry['mode'] ?>"><?= $entry['mode'] ?></span>
        <span class="in"><?= htmlspecialchars($entry['input']) ?></span>
        <span class="arrow">→</span>
        <span class="out"><?= htmlspecialchars($entry['output']) ?></span>
        <span class="ts"><?= date('M d, H:i', strtotime($entry['time'])) ?></span>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
