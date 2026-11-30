<?php
declare(strict_types=1);

define('HP_APP_NAME', 'HOMEPRO®');
define('HP_TAGLINE', 'US Home Services, Asset Insurance & Luxury Real Estate');
define('HP_SUPPORT_PHONE', '(855) 742-9800');
define('HP_SUPPORT_EMAIL', 'concierge@adservpro.com');

define('DB_HOST', getenv('HP_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('HP_DB_PORT') ?: '3306');
define('DB_NAME', getenv('HP_DB_NAME') ?: 'homepro_us_db');
define('DB_USER', getenv('HP_DB_USER') ?: 'root');
define('DB_PASS', getenv('HP_DB_PASS') ?: '');

define('HP_SMTP_HOST', getenv('HP_SMTP_HOST') ?: 'smtp.gmail.com');
define('HP_SMTP_PORT', (int)(getenv('HP_SMTP_PORT') ?: 587));
define('HP_SMTP_USER', getenv('HP_SMTP_USER') ?: '');
define('HP_SMTP_PASS', getenv('HP_SMTP_PASS') ?: '');

if (!defined('BASE_URL')) {
    $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $baseDir = str_replace('\\', '/', dirname($scriptName));
    if ($baseDir === '/' || $baseDir === '.' || $baseDir === '\\') {
        $baseDir = '';
    }
    if (str_ends_with($baseDir, '/index.php')) {
        $baseDir = substr($baseDir, 0, -10);
    }
    define('BASE_URL', rtrim($baseDir, '/'));
}
