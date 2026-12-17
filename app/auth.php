<?php
declare(strict_types=1);

function password_algo() { return defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT; }
function password_opts(): array { return defined('PASSWORD_ARGON2ID') ? [] : ['cost' => 12]; }
function make_hash(string $plain): string { return password_hash($plain, password_algo(), password_opts()); }

function admin_current(): ?array
{
    static $cache = false;
    if ($cache !== false) return $cache;
    $id = $_SESSION['admin_id'] ?? null;
    $cache = is_int($id) ? db_one('SELECT id, username FROM admins WHERE id = ?', [$id]) : null;
    return $cache;
}

function require_admin(): array
{
    // batas IP (opsional)
    $allow = config('admin_allowed_ips', []);
    if ($allow && !in_array(client_ip(), $allow, true)) abort(403);

    $admin = admin_current();
    $idle = time() - (int) ($_SESSION['admin_seen'] ?? 0);
    if (!$admin || $idle > 1800) {          // 30 menit tanpa aktivitas
        if ($admin) admin_logout(false);
        flash('error', 'Silakan masuk terlebih dahulu.');
        redirect('admin/login');
    }
    $_SESSION['admin_seen'] = time();
    header('Cache-Control: no-store');
    return $admin;
}

/** Kembalikan pesan error, atau null bila sukses. Pesan sengaja generik (anti enumerasi user). */
function admin_login(string $username, string $password): ?string
{
    $ip = client_ip();
    if (throttle_count('login_ip', $ip, 900) >= 10 || throttle_count('login_user', strtolower($username), 900) >= 5) {
        return 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.';
    }
    $row = db_one('SELECT id, password_hash FROM admins WHERE username = ?', [$username]);
    // selalu jalankan verify agar waktu respons seragam
    $dummy = '$2y$12$fWOTS/mB2Hdd3vnpESy4YuX8px.q7N1Oi2hIoy.kZ3uRWk3mWDUza';
    $ok = password_verify($password, $row['password_hash'] ?? $dummy) && $row !== null;

    if (!$ok) {
        throttle_hit('login_ip', $ip);
        throttle_hit('login_user', strtolower($username));
        audit('login_gagal', 'user=' . mb_substr($username, 0, 40));
        return 'Nama pengguna atau kata sandi salah.';
    }
    session_regenerate_id(true);           // cegah session fixation
    $_SESSION['admin_id'] = (int) $row['id'];
    $_SESSION['admin_seen'] = time();
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    if (password_needs_rehash($row['password_hash'], password_algo(), password_opts())) {
        db_exec('UPDATE admins SET password_hash = ? WHERE id = ?', [make_hash($password), $row['id']]);
    }
    db_exec('UPDATE admins SET last_login = NOW() WHERE id = ?', [$row['id']]);
    audit('login', '');
    return null;
}

function admin_logout(bool $log = true): void
{
    if ($log) audit('logout', '');
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'], 'domain' => $p['domain'],
                  'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
    }
    session_destroy();
    session_start();
    session_regenerate_id(true);
}
