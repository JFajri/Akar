<?php
declare(strict_types=1);

/**
 * ============================================================
 *  PEMASANG AKAR — sekali pakai, menghapus dirinya sendiri
 * ============================================================
 * Dibuat untuk orang yang tidak paham pemrograman: unggah semua
 * file ke hosting, buka namadomain.com/install.php di browser,
 * dan ikuti langkah-langkahnya. Setelah selesai, file ini otomatis
 * menghapus dirinya sendiri sehingga tidak bisa dijalankan lagi.
 *
 * File ini SENGAJA tidak memuat app/db.php (agar tidak mencoba
 * konek database sebelum pengguna memasukkan kredensialnya), tapi
 * tetap memakai app/bootstrap.php untuk header keamanan, sesi,
 * CSRF, dan helper e()/asset() yang sama dengan sisa situs.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

$lockFile   = APP_ROOT . '/storage/installed.lock';
$configFile = APP_ROOT . '/app/config.local.php';
$schemaFile = APP_ROOT . '/database.sql';

/** Hapus installer ini sendiri (dan berkas pendukungnya). */
function installer_self_destruct(): void
{
    @unlink(__FILE__);
    @unlink(APP_ROOT . '/public/install.css');
    @unlink(APP_ROOT . '/storage/install_attempts');
}

/* -------- sudah pernah dipasang? jangan biarkan dijalankan lagi -------- */
if (is_file($lockFile) || is_file($configFile)) {
    installer_self_destruct(); // bersihkan installer yang tertinggal
    http_response_code(403);
    installer_render('sudah', ['title' => 'Sudah terpasang']);
    exit;
}

/* -------- helper kecil khusus installer -------- */
function installer_render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    include __DIR__ . '/../app/views/install/' . $view . '.php';
}
function installer_str(string $key, int $max = 190): string
{
    return clean_text($_POST[$key] ?? '', $max);
}
function requirement_checks(): array
{
    return [
        'Versi PHP ≥ 8.1' => PHP_VERSION_ID >= 80100,
        'Ekstensi pdo_mysql' => extension_loaded('pdo_mysql'),
        'Ekstensi mbstring'  => extension_loaded('mbstring'),
        'Ekstensi session'   => extension_loaded('session'),
        'Ekstensi hash'      => extension_loaded('hash'),
        'Folder app/ bisa ditulis'     => is_writable(APP_ROOT . '/app'),
        'Folder storage/ bisa ditulis' => is_writable(APP_ROOT . '/storage'),
        'database.sql ditemukan' => is_file(APP_ROOT . '/database.sql'),
    ];
}

$step = post_str('step', 20) ?: 'cek';
$errors = [];

if (is_post()) csrf_check();

/* ======================= LANGKAH 1: PERSYARATAN ======================= */
if ($step === 'cek' && !is_post()) {
    installer_render('cek', ['checks' => requirement_checks()]);
    exit;
}

/* ======================= LANGKAH 2: FORMULIR ======================= */
if ($step === 'form') {
    installer_render('form', ['errors' => [], 'old' => []]);
    exit;
}

/* ======================= LANGKAH 3: PASANG ======================= */
if ($step === 'pasang') {

    // pembatas laju sederhana berbasis file (DB belum tentu tersambung di titik ini)
    $rl = APP_ROOT . '/storage/install_attempts';
    $attempts = is_file($rl) ? (array) json_decode((string) file_get_contents($rl), true) : [];
    $attempts = array_values(array_filter($attempts, fn($t) => $t > time() - 900));
    if (count($attempts) >= 15) {
        installer_render('form', ['errors' => ['Terlalu banyak percobaan. Tunggu 15 menit lalu coba lagi.'], 'old' => []]);
        exit;
    }
    $attempts[] = time();
    @file_put_contents($rl, json_encode($attempts), LOCK_EX);

    $old = [
        'db_host' => installer_str('db_host', 190) ?: 'localhost',
        'db_port' => installer_str('db_port', 6) ?: '3306',
        'db_name' => installer_str('db_name', 64),
        'db_user' => installer_str('db_user', 64),
        'site_name' => installer_str('site_name', 60) ?: 'AKAR',
        'admin_user' => installer_str('admin_user', 40),
    ];
    $dbPass   = (string) ($_POST['db_pass'] ?? '');
    $adminPass = (string) ($_POST['admin_pass'] ?? '');
    $adminPassConfirm = (string) ($_POST['admin_pass_confirm'] ?? '');

    // ---- validasi input ----
    if (!preg_match('/^[A-Za-z0-9_.\-]{1,190}$/', $old['db_host'])) $errors[] = 'Host database tidak valid.';
    if (!ctype_digit($old['db_port']) || (int) $old['db_port'] < 1 || (int) $old['db_port'] > 65535) $errors[] = 'Port database tidak valid.';
    if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $old['db_name'])) $errors[] = 'Nama database hanya boleh huruf, angka, dan garis bawah.';
    if (!preg_match('/^[A-Za-z0-9_.\-]{1,64}$/', $old['db_user'])) $errors[] = 'Nama pengguna database tidak valid.';
    if ($dbPass === '') $errors[] = 'Kata sandi database wajib diisi.';
    if (!preg_match('/^[A-Za-z0-9_]{3,40}$/', $old['admin_user'])) $errors[] = 'Nama pengguna admin: 3-40 karakter huruf/angka/garis bawah.';
    if (strlen($adminPass) < 12 || !preg_match('/[A-Za-z]/', $adminPass) || !preg_match('/\d/', $adminPass)) {
        $errors[] = 'Kata sandi admin minimal 12 karakter dan mengandung huruf serta angka.';
    }
    if ($adminPass !== $adminPassConfirm) $errors[] = 'Konfirmasi kata sandi admin tidak cocok.';
    if (!is_writable(APP_ROOT . '/app') || !is_writable(APP_ROOT . '/storage')) $errors[] = 'Folder app/ atau storage/ tidak bisa ditulis. Perbaiki izin folder lalu coba lagi.';
    if (!is_file($schemaFile)) $errors[] = 'database.sql tidak ditemukan di dalam folder ini.';

    // ---- coba sambung ke database yang SUDAH dibuat lewat panel hosting ----
    $pdo = null;
    if (!$errors) {
        try {
            $dsn = "mysql:host={$old['db_host']};port={$old['db_port']};dbname={$old['db_name']};charset=utf8mb4";
            $pdo = new PDO($dsn, $old['db_user'], $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
            ]);
        } catch (PDOException $e) {
            $errors[] = 'Tidak bisa terhubung ke database. Periksa kembali host, nama database, pengguna, dan kata sandi. (' .
                (config('env') === 'development' ? $e->getMessage() : 'detail disembunyikan') . ')';
        }
    }

    // ---- jalankan skema (idempoten: CREATE TABLE IF NOT EXISTS) ----
    if (!$errors && $pdo) {
        try {
            $sql = (string) file_get_contents($schemaFile);
            // hilangkan baris CREATE DATABASE / USE bawaan file — kita memakai DB yang sudah dipilih pengguna
            $sql = preg_replace('/^\s*CREATE DATABASE.*?;\s*$/mi', '', $sql) ?? $sql;
            $sql = preg_replace('/^\s*USE\s+\S+;\s*$/mi', '', $sql) ?? $sql;
            $pdo->exec($sql);
        } catch (PDOException $e) {
            $errors[] = 'Gagal membuat struktur tabel: ' . (config('env') === 'development' ? $e->getMessage() : 'periksa hak akses pengguna database (perlu CREATE, INSERT, UPDATE, DELETE, ALTER).');
        }
    }

    // ---- buat/atur akun admin ----
    if (!$errors && $pdo) {
        try {
            $hash = make_hash($adminPass);
            $exists = $pdo->prepare('SELECT id FROM admins WHERE username = ?');
            $exists->execute([$old['admin_user']]);
            if ($exists->fetch()) {
                $u = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE username = ?');
                $u->execute([$hash, $old['admin_user']]);
            } else {
                $i = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
                $i->execute([$old['admin_user'], $hash]);
            }
        } catch (PDOException $e) {
            $errors[] = 'Gagal membuat akun admin: ' . (config('env') === 'development' ? $e->getMessage() : 'coba lagi.');
        }
    }

    // ---- tulis app/config.local.php ----
    if (!$errors) {
        $tpl = "<?php\n"
            . "// Dibuat otomatis oleh installer pada " . date('Y-m-d H:i:s') . ". Jangan unggah file ini ke tempat publik.\n"
            . "return [\n"
            . "    'env' => 'production',\n"
            . "    'site_name' => " . var_export($old['site_name'], true) . ",\n"
            . "    'db' => [\n"
            . "        'host' => " . var_export($old['db_host'], true) . ",\n"
            . "        'port' => " . var_export($old['db_port'], true) . ",\n"
            . "        'name' => " . var_export($old['db_name'], true) . ",\n"
            . "        'user' => " . var_export($old['db_user'], true) . ",\n"
            . "        'pass' => " . var_export($dbPass, true) . ",\n"
            . "    ],\n"
            . "];\n";
        if (@file_put_contents($configFile, $tpl, LOCK_EX) === false) {
            $errors[] = 'Gagal menulis app/config.local.php. Periksa izin folder app/.';
        } else {
            @chmod($configFile, 0640);
        }
    }

    // ---- kunci installer supaya tidak bisa dipasang ulang ----
    if (!$errors) {
        @file_put_contents($lockFile, date('c') . ' ' . bin2hex(random_bytes(8)), LOCK_EX);
        @chmod($lockFile, 0640);
        // segarkan konfigurasi di memori agar db()/audit() memakai kredensial yang baru saja ditulis
        $GLOBALS['config']['db'] = ['host' => $old['db_host'], 'port' => $old['db_port'], 'name' => $old['db_name'], 'user' => $old['db_user'], 'pass' => $dbPass];
        try { audit('instalasi_selesai', $old['site_name']); } catch (Throwable) { /* tidak kritis */ }
    }

    if ($errors) {
        installer_render('form', ['errors' => $errors, 'old' => $old]);
        exit;
    }

    // ---- sukses: tampilkan halaman akhir, lalu hapus diri sendiri ----
    $adminUser = $old['admin_user'];
    register_shutdown_function('installer_self_destruct');
    installer_render('selesai', ['admin_user' => $adminUser]);
    exit;
}

abort(400, 'Langkah pemasangan tidak dikenali.');
