<?php
/**
 * ============================================================
 *  VULNERABLE TEST APPLICATION - FOR AUTHORIZED SECURITY TESTING ONLY
 * ============================================================
 *  config.php
 *
 *  MISCONFIGURATION #1: verbose errors turned ON (should be OFF in prod)
 *  MISCONFIGURATION #2: "secret" credentials hardcoded here, and this
 *                        file is kept inside the public web root so it
 *                        can accidentally be served as plaintext if the
 *                        server ever mis-handles .php files (e.g. during
 *                        a misconfigured migration, or if someone renames
 *                        it to config.php.bak / config.php~ by mistake).
 * ============================================================
 */

// --- MISCONFIGURATION: verbose error reporting enabled ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- MISCONFIGURATION: fake "secret" left in a web-root file ---
define('APP_SECRET_KEY', 'SuperSecretKey_ChangeMe_12345');
define('DB_BACKUP_NOTE', 'Lihat backup.sql di web root - jangan lupa dihapus sebelum production!');

define('DB_PATH', __DIR__ . '/data/app.sqlite');

function get_db() {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('sqlite:' . DB_PATH);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    return $pdo;
}

session_start();
