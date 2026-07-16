<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }

    // Guard against a stale session pointing at a user_id that no longer
    // exists in the database (e.g. the users table was dropped/reseeded
    // after this session was created). Without this check, any DB write
    // that references user_id (like saving history) fails with a foreign
    // key constraint violation instead of just re-prompting login.
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT 1 FROM users WHERE id = ?');
    $stmt->execute([currentUserId()]);
    if (!$stmt->fetch()) {
        doLogout();
        header('Location: index.php');
        exit;
    }
}

function attemptLogin(string $username, string $password): bool {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
    $stmt->execute([trim($username)]);
    $row = $stmt->fetch();

    if ($row && password_verify($password, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $row['id'];
        $_SESSION['username'] = $row['username'];
        return true;
    }
    return false;
}

/**
 * Creates a new user account.
 * Returns ['ok' => true] on success, or ['ok' => false, 'error' => string] on failure.
 */
function createAccount(string $username, string $password, string $confirmPassword): array {
    $username = trim($username);

    if ($username === '' || $password === '') {
        return ['ok' => false, 'error' => 'Username and password are required.'];
    }
    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        return ['ok' => false, 'error' => 'Username must be 3-50 characters: letters, numbers, underscores only.'];
    }
    if (strlen($password) < 6) {
        return ['ok' => false, 'error' => 'Password must be at least 6 characters.'];
    }
    if ($password !== $confirmPassword) {
        return ['ok' => false, 'error' => 'Passwords do not match.'];
    }

    $pdo = getDB();

    $stmt = $pdo->prepare('SELECT 1 FROM users WHERE username = ?');
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'error' => 'That username is already taken.'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)')
        ->execute([$username, $hash]);

    return ['ok' => true];
}

function currentUser(): ?string {
    return $_SESSION['username'] ?? null;
}

function currentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function doLogout(): void {
    $_SESSION = [];
    session_destroy();
}

/* ---------------- history (database-backed) ---------------- */

function loadHistory(): array {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'SELECT mode, input_text AS input, output_text AS output,
                k00, k01, k10, k11, created_at AS time
         FROM cipher_history
         WHERE user_id = ?
         ORDER BY created_at DESC, id DESC
         LIMIT 50'
    );
    $stmt->execute([currentUserId()]);
    $rows = $stmt->fetchAll();
    foreach ($rows as &$r) {
        $r['key'] = [[(int)$r['k00'], (int)$r['k01']], [(int)$r['k10'], (int)$r['k11']]];
    }
    return $rows;
}

function saveHistoryEntry(string $mode, string $input, string $output, array $key): void {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO cipher_history (user_id, mode, input_text, output_text, k00, k01, k10, k11)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        currentUserId(), $mode, $input, $output,
        $key[0][0], $key[0][1], $key[1][0], $key[1][1],
    ]);

    // Keep only the 50 most recent entries per user
    $pdo->prepare(
        'DELETE FROM cipher_history
         WHERE user_id = ? AND id NOT IN (
             SELECT id FROM (
                 SELECT id FROM cipher_history
                 WHERE user_id = ?
                 ORDER BY created_at DESC, id DESC
                 LIMIT 50
             ) AS keep_ids
         )'
    )->execute([currentUserId(), currentUserId()]);
}

function clearHistory(): void {
    $pdo = getDB();
    $pdo->prepare('DELETE FROM cipher_history WHERE user_id = ?')->execute([currentUserId()]);
}

/* ---------------- config (database-backed) ---------------- */

function loadConfig(): array {
    $defaults = ['k00' => 3, 'k01' => 5, 'k10' => 2, 'k11' => 15];
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT k00, k01, k10, k11 FROM user_config WHERE user_id = ?');
    $stmt->execute([currentUserId()]);
    $row = $stmt->fetch();
    return $row ? array_map('intval', $row) : $defaults;
}

function saveConfig(array $config): void {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO user_config (user_id, k00, k01, k10, k11)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE k00 = VALUES(k00), k01 = VALUES(k01), k10 = VALUES(k10), k11 = VALUES(k11)'
    );
    $stmt->execute([currentUserId(), $config['k00'], $config['k01'], $config['k10'], $config['k11']]);
}
