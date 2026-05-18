<?php
/**
 * Database connection — uses PDO with prepared statements.
 * Edit these constants to match your local / production environment.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'u226918518_shkolla');
define('DB_USER', 'u226918518_shkolla');
define('DB_PASS', 'Shkolla124.');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'Shkolla Digjitale Gjilan');
define('SITE_URL',  ''); // e.g. http://localhost/shkolla-digjitale-gjilan — leave empty for relative paths

try {
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Lidhja me bazën e të dhënave dështoi: ' . htmlspecialchars($e->getMessage()));
}

/* ---------- Helpers ---------- */

function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function get_setting(PDO $pdo, string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
            foreach ($rows as $r) $cache[$r['setting_key']] = $r['setting_value'];
        } catch (Throwable $e) { /* table missing — silent */ }
    }
    return $cache[$key] ?? $default;
}

function url(string $path = ''): string {
    $base = rtrim(SITE_URL, '/');
    if ($base !== '') {
        return $base . '/' . ltrim($path, '/');
    }
    // SITE_URL empty -> emit relative paths so the site works in any subfolder
    return ltrim($path, '/');
}

function current_page(): string {
    return basename($_SERVER['PHP_SELF'], '.php');
}

/**
 * Verify a reCAPTCHA v3 token against Google.
 * Returns ['ok' => bool, 'score' => float, 'reason' => string|null].
 * If $secret_key is empty, verification is skipped (returns ok=true).
 */
function verify_recaptcha(string $token, string $secret_key, float $min_score = 0.5): array {
    if ($secret_key === '') {
        return ['ok' => true, 'score' => 1.0, 'reason' => 'disabled'];
    }
    if ($token === '') {
        return ['ok' => false, 'score' => 0.0, 'reason' => 'missing-token'];
    }
    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query(['secret' => $secret_key, 'response' => $token]),
        CURLOPT_TIMEOUT        => 8,
    ]);
    $body = curl_exec($ch);
    curl_close($ch);
    if (!$body) return ['ok' => false, 'score' => 0.0, 'reason' => 'network-error'];
    $r = json_decode($body, true) ?: [];
    $score = (float)($r['score'] ?? 0);
    $ok    = !empty($r['success']) && $score >= $min_score;
    return ['ok' => $ok, 'score' => $score, 'reason' => $ok ? null : ($r['error-codes'][0] ?? 'low-score')];
}
