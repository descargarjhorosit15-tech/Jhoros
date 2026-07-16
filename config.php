<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cipher.php';
requireLogin();

$config = loadConfig();
$saved = false;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $k00 = (int)($_POST['k00'] ?? 0);
    $k01 = (int)($_POST['k01'] ?? 0);
    $k10 = (int)($_POST['k10'] ?? 0);
    $k11 = (int)($_POST['k11'] ?? 0);
    $key = [[$k00, $k01], [$k10, $k11]];
    $det = determinant2x2($key);
    $detMod = (($det % 26) + 26) % 26;

    if (modInverse($detMod, 26) === null) {
        $error = "Can't save: this key matrix is not invertible.";
    } else {
        saveConfig(['k00' => $k00, 'k01' => $k01, 'k10' => $k10, 'k11' => $k11]);
        $config = loadConfig();
        $saved = true;
    }
}

$det = $config['k00'] * $config['k11'] - $config['k01'] * $config['k10'];
$detMod = (($det % 26) + 26) % 26;
$detOk = modInverse($detMod, 26) !== null;

$pageTitle = 'Config';
$activePage = 'config';
require __DIR__ . '/includes/header.php';
?>

<div class="eyebrow"><span class="dot"></span>Settings</div>
<h1>Config</h1>
<p class="sub">Set the default key matrix that will automatically load on the Dashboard every time you open it.</p>

<div class="card">
  <?php if ($saved): ?>
    <div class="flash ok">The new default key matrix has been saved.</div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="flash err"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="field">
      <label>Default Key Matrix</label>
      <div class="matrix-wrap">
        <div class="bracket l"></div>
        <div class="matrix-grid">
          <input type="text" inputmode="numeric" name="k00" value="<?= $config['k00'] ?>" maxlength="3">
          <input type="text" inputmode="numeric" name="k01" value="<?= $config['k01'] ?>" maxlength="3">
          <input type="text" inputmode="numeric" name="k10" value="<?= $config['k10'] ?>" maxlength="3">
          <input type="text" inputmode="numeric" name="k11" value="<?= $config['k11'] ?>" maxlength="3">
        </div>
        <div class="bracket r"></div>
      </div>
      <div class="hint <?= $detOk ? '' : 'warn' ?>">
        det(K) = <?= $det ?> → <?= $detMod ?> mod 26, <?= $detOk ? 'coprime with 26 ✓' : 'NOT coprime with 26 ✗' ?>
      </div>
    </div>

    <button type="submit" class="run">Save Config →</button>
  </form>

  <div class="log" style="margin-top:24px;">
    <div class="log-head"><span>Account</span></div>
    <p style="font-size:13px; color:var(--text-soft); margin:0;">
      Signed in as <b style="color:var(--text)"><?= htmlspecialchars(currentUser()) ?></b>.
      User accounts are stored in the <code style="color:var(--cyan)">users</code> table of the
      <code style="color:var(--cyan)">hillcipher</code> MySQL database. New accounts can be created from the
      <a href="register.php" style="color:var(--cyan)">sign-up page</a>.
    </p>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
