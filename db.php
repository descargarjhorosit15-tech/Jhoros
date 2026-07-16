<?php
/**
 * Database connection settings.
 * Update these to match your hosting or localhost setup
 * (e.g. XAMPP/WAMP default is 'root' with no password).
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'hillcipher');
define('DB_USER', 'root');
define('DB_PASS', '');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die(
                'Could not connect to the database. Check the settings in includes/db.php ' .
                'and make sure the MySQL server is running. (' . htmlspecialchars($e->getMessage()) . ')'
            );
        }
    }
    return $pdo;
}
