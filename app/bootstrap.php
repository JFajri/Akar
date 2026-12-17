<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

foreach (['mbstring', 'pdo_mysql', 'session', 'hash'] as $ext) {
    if (!extension_loaded($ext)) { http_response_code(500); exit("Ekstensi PHP '$ext' belum aktif."); }
}
if (PHP_VERSION_ID < 80100) { http_response_code(500); exit('AKAR membutuhkan PHP 8.1 atau lebih baru.'); }

$GLOBALS['config'] = require __DIR__ . '/config.php';
if (is_file(__DIR__ . '/config.local.php')) {
    $GLOBALS['config'] = array_replace_recursive($GLOBALS['config'], require __DIR__ . '/config.local.php');
}

require __DIR__ . '/helpers.php';
require __DIR__ . '/db.php';
require __DIR__ . '/icons.php';
require __DIR__ . '/auth.php';

/* ---- error handling: jangan bocorkan detail ke pengunjung ---- */
$debug = config('env') === 'development';
error_reporting(E_ALL);
ini_set('display_errors', $debug ? '1' : '0');
ini_set('log_errors', '1');
@mkdir(APP_ROOT . '/storage/logs', 0750, true);
ini_set('error_log', APP_ROOT . '/storage/logs/php-error.log');
mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Jakarta');

set_error_handler(function (int $no, string $str, string $file, int $line) {
    if (!(error_reporting() & $no)) return false;
    throw new ErrorException($str, 0, $no, $file, $line);
});
set_exception_handler(function (Throwable $e) use ($debug) {
    error_log(get_class($e) . ': ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) http_response_code(500);
    while (ob_get_level() > 0) ob_end_clean();
    try {
        render('error', ['code' => 500, 'title' => 'Terjadi kesalahan', 'nav' => '',
                         'message' => $debug ? $e->getMessage() : 'Kami sedang memperbaikinya. Silakan coba lagi nanti.']);
    } catch (Throwable) {
        echo 'Terjadi kesalahan.';
    }
});

/* ---- host header allowlist ---- */
$hosts = config('allowed_hosts', []);
if ($hosts) {
    $h = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    if (!in_array($h, array_map('strtolower', $hosts), true)) { http_response_code(400); exit('Bad host'); }
}

send_security_headers();
start_session();
