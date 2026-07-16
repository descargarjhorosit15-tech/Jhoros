<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/cipher.php';
requireLogin();

$config = loadConfig();
$mode = 'encrypt';
$textInput = 'HELLO';
$k00 = $config['k00']; $k01 = $config['k01']; $k10 = $config['k10']; $k11 = $config['k11'];
$result = null; $error = null; $working = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode = ($_POST['mode'] ?? 'encrypt') === 'decrypt' ? 'decrypt' : 'encrypt';
    $textInput = $_POST['text'] ?? '';
    $k00 = (int)($_POST['k00'] ?? 0);
    $k01 = (int)($_POST['k01'] ?? 0);
    $k10 = (int)($_POST['k10'] ?? 0);
    $k11 = (int)($_POST['k11'] ?? 0);
    $key = [[$k00, $k01], [$k10, $k11]];

    $det = determinant2x2($key);
    $detMod = (($det % 26) + 26) % 26;

    if (modInverse($detMod, 26) === null) {
        $error = "This key matrix is not invertible. Please change the numbers.";
    } elseif (trim(preg_replace('/[^A-Za-z]/', '', $textInput)) === '') {
        $error = "Enter some text with letters.";
    } else {
        $prepared = prepareText($textInput);
        if ($mode === 'encrypt') {
            $result = hillEncrypt($textInput, $key);
            $working = "[K] × [P] mod 26 = [C]";
        } else {
            $result = hillDecrypt($textInput, $key);
            $working = "[K]⁻¹× [C] mod 26 = [P]";
        }
        saveHistoryEntry($mode, $prepared, $result, $key);
    }
}

$det = $k00 * $k11 - $k01 * $k10;
$detMod = (($det % 26) + 26) % 26;
$detOk = modInverse($detMod, 26) !== null;

$recentHistory = array_slice(loadHistory(), 0, 5);

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>

<div class="eyebrow"><span class="dot"></span>Hill Cipher · 2×2 Matrix Encryption</div>
<h1>Cipher Studio</h1>
<p class="sub">Transform text using linear algebra. All the computation is done server-side in PHP.</p>

<div class="card">
  <form method="POST">
    <div class="mode-switch <?= $mode === 'decrypt' ? 'decrypt' : '' ?>">
      <button type="submit" name="mode" value="encrypt" class="mode-btn <?= $mode === 'encrypt' ? 'active' : '' ?>">Encrypt</button>
      <button type="submit" name="mode" value="decrypt" class="mode-btn <?= $mode === 'decrypt' ? 'active' : '' ?>">Decrypt</button>
    </div>

    <div class="field">
      <label><?= $mode === 'encrypt' ? 'Text' : 'Ciphertext' ?></label>
      <input type="text" name="text" placeholder="HELLO" value="<?= htmlspecialchars($textInput) ?>" autocomplete="off" spellcheck="false">
    </div>

    <div class="field">
      <label>Key Matrix</label>
      <div class="matrix-wrap">
        <div class="bracket l"></div>
        <div class="matrix-grid">
          <input type="text" inputmode="numeric" name="k00" value="<?= $k00 ?>" maxlength="3">
          <input type="text" inputmode="numeric" name="k01" value="<?= $k01 ?>" maxlength="3">
          <input type="text" inputmode="numeric" name="k10" value="<?= $k10 ?>" maxlength="3">
          <input type="text" inputmode="numeric" name="k11" value="<?= $k11 ?>" maxlength="3">
        </div>
        <div class="bracket r"></div>
      </div>
      <div class="hint <?= $detOk ? '' : 'warn' ?>">
        det(K) = <?= $det ?> → <?= $detMod ?> mod 26, <?= $detOk ? 'coprime with 26 ✓' : 'NOT coprime with 26 ✗' ?>
      </div>
    </div>

    <button type="submit" name="mode" value="<?= $mode ?>" class="run">Run Cipher →</button>
  </form>

  <?php if ($working): ?>
    <div class="working"><?= $working ?></div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="result-panel error">
      <div class="result-head"><span>Result</span></div>
      <div class="result-text"><?= htmlspecialchars($error) ?></div>
    </div>
  <?php elseif ($result !== null): ?>
    <div class="result-panel">
      <div class="result-head">
        <span>Result</span>
        <button type="button" class="copy-btn" onclick="copyResult()">Copy</button>
      </div>
      <div class="result-text" id="resultText"><?= htmlspecialchars($result) ?></div>
    </div>
  <?php endif; ?>

  <div class="log">
    <div class="log-head">
      <span>Recent operations</span>
      <a href="history.php">View all →</a>
    </div>
    <div>
      <?php if (empty($recentHistory)): ?>
        <div class="log-empty">No operations yet. Try running one above.</div>
      <?php else: ?>
        <?php foreach ($recentHistory as $entry): ?>
          <div class="log-item">
            <span class="log-mode <?= $entry['mode'] ?>"><?= $entry['mode'] ?></span>
            <span class="in"><?= htmlspecialchars($entry['input']) ?></span>
            <span class="arrow">→</span>
            <span class="out"><?= htmlspecialchars($entry['output']) ?></span>
            <span class="ts"><?= date('H:i', strtotime($entry['time'])) ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
  function copyResult(){
    const el = document.getElementById('resultText');
    if(!el) return;
    navigator.clipboard.writeText(el.textContent).then(()=>{
      const btn = document.querySelector('.copy-btn');
      const old = btn.textContent;
      btn.textContent = 'Copied ✓';
      setTimeout(()=> btn.textContent = old, 1200);
    });
  }
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
