#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * Membuat / mengatur ulang akun admin. Hanya bisa dijalankan dari terminal:
 *   php bin/create-admin.php
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

define('APP_ROOT', dirname(__DIR__));
$GLOBALS['config'] = require APP_ROOT . '/app/config.php';
if (is_file(APP_ROOT . '/app/config.local.php')) $GLOBALS['config'] = array_replace_recursive($GLOBALS['config'], require APP_ROOT . '/app/config.local.php');
require APP_ROOT . '/app/helpers.php';
require APP_ROOT . '/app/db.php';
require APP_ROOT . '/app/auth.php';

function ask(string $q, bool $hidden = false): string
{
    echo $q;
    if ($hidden && stripos(PHP_OS, 'WIN') !== 0) system('stty -echo');
    $v = trim((string) fgets(STDIN));
    if ($hidden && stripos(PHP_OS, 'WIN') !== 0) { system('stty echo'); echo PHP_EOL; }
    return $v;
}

$user = $argv[1] ?? ask('Nama pengguna (3-40, huruf/angka/_): ');
if (!preg_match('/^[A-Za-z0-9_]{3,40}$/', $user)) exit("Nama pengguna tidak valid.\n");

$pass = getenv('AKAR_ADMIN_PASS') ?: ask('Kata sandi (min 12, huruf+angka): ', true);
if (strlen($pass) < 12 || !preg_match('/[A-Za-z]/', $pass) || !preg_match('/\d/', $pass)) exit("Kata sandi terlalu lemah.\n");
if (!getenv('AKAR_ADMIN_PASS') && $pass !== ask('Ulangi kata sandi: ', true)) exit("Konfirmasi tidak cocok.\n");

$hash = make_hash($pass);
$exists = db_val('SELECT COUNT(*) FROM admins WHERE username = ?', [$user]);
if ($exists) db_exec('UPDATE admins SET password_hash = ? WHERE username = ?', [$hash, $user]);
else db_exec('INSERT INTO admins (username, password_hash) VALUES (?, ?)', [$user, $hash]);
echo $exists ? "Kata sandi '$user' diperbarui.\n" : "Admin '$user' dibuat.\n";
