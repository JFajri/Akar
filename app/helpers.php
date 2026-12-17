<?php
declare(strict_types=1);

/* ---------- konfigurasi & lingkungan ---------- */
function config(string $key, $default = null)
{
    $v = $GLOBALS['config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($v) || !array_key_exists($part, $v)) return $default;
        $v = $v[$part];
    }
    return $v;
}

function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') return true;
    if (config('trust_proxy') && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') return true;
    return false;
}

/** Kunci rahasia acak, dibuat otomatis sekali dan disimpan di storage/app.key (chmod 600). */
function app_key(): string
{
    static $key = null;
    if ($key === null) {
        $file = APP_ROOT . '/storage/app.key';
        if (!is_file($file)) {
            file_put_contents($file, bin2hex(random_bytes(32)), LOCK_EX);
            @chmod($file, 0600);
        }
        $key = trim((string) file_get_contents($file));
    }
    return $key;
}

function client_ip(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (config('trust_proxy') && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $first = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) $ip = $first;
    }
    return $ip;
}
function hmac_key(string $raw): string { return hash_hmac('sha256', $raw, app_key()); }

/* ---------- header keamanan & sesi ---------- */
function send_security_headers(): void
{
    header_remove('X-Powered-By');
    $csp = [
        "default-src 'self'",
        "script-src 'self' https://cdnjs.cloudflare.com",
        "style-src 'self' https://fonts.googleapis.com",
        "font-src https://fonts.gstatic.com",
        "img-src 'self' data:",
        "connect-src 'self'",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ];
    if (is_https()) $csp[] = 'upgrade-insecure-requests';
    header('Content-Security-Policy: ' . implode('; ', $csp));
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=(), usb=(), interest-cohort=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('Cross-Origin-Resource-Policy: same-origin');
    if (is_https()) header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

function start_session(): void
{
    $dir = APP_ROOT . '/storage/sessions';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    session_save_path($dir);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_probability', '1');
    ini_set('session.gc_divisor', '100');
    ini_set('session.gc_maxlifetime', '28800');
    $secure = is_https();
    session_name($secure ? '__Host-akar' : 'akar_sid');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'domain' => '',
        'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();

    // ikat sesi ke User-Agent, batasi umur absolut 8 jam
    $fp = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    $expired = isset($_SESSION['_born']) && (time() - (int) $_SESSION['_born']) > 28800;
    if ((isset($_SESSION['_fp']) && !hash_equals($_SESSION['_fp'], $fp)) || $expired) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['_fp']   ??= $fp;
    $_SESSION['_born'] ??= time();
}

/* ---------- URL & respons ---------- */
function base_path(): string
{
    static $base = null;
    if ($base === null) {
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $uri  = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        // diakses lewat .htaccess root (tanpa /public di URL)
        if (str_ends_with($base, '/public') && !str_starts_with($uri, $base . '/') && $uri !== $base) {
            $base = substr($base, 0, -7);
        }
    }
    return $base;
}
function url(string $path = ''): string { return base_path() . '/' . ltrim($path, '/'); }
function asset(string $file): string
{
    $f = APP_ROOT . '/public/assets/' . $file;
    $v = is_file($f) ? filemtime($f) : 1;
    return url('assets/' . $file) . '?v=' . $v;
}
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function redirect(string $path, int $code = 303): never
{
    // hanya path internal — cegah open redirect
    header('Location: ' . url($path), true, $code);
    exit;
}
function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'; }

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function abort(int $code = 404, string $message = ''): never
{
    $titles = [400 => 'Permintaan tidak valid', 403 => 'Akses ditolak', 404 => 'Halaman tidak ditemukan',
               405 => 'Metode tidak diizinkan', 419 => 'Sesi kedaluwarsa', 429 => 'Terlalu banyak permintaan',
               500 => 'Terjadi kesalahan'];
    http_response_code($code);
    render('error', ['code' => $code, 'title' => $titles[$code] ?? 'Kesalahan', 'message' => $message, 'nav' => '']);
    exit;
}

/* ---------- tampilan ---------- */
function render(string $view, array $data = [], string $layout = 'public'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    include APP_ROOT . '/app/views/' . $view . '.php';
    $content = ob_get_clean();
    include APP_ROOT . '/app/views/layouts/' . $layout . '.php';
}

function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    include APP_ROOT . '/app/views/partials/' . $name . '.php';
}

function flash(string $type, string $msg): void { $_SESSION['_flash'][] = [$type, $msg]; }
function flashes(): array { $f = $_SESSION['_flash'] ?? []; unset($_SESSION['_flash']); return $f; }

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }

function csrf_check(): void
{
    $sent  = $_POST['_csrf'] ?? '';
    $known = $_SESSION['_csrf'] ?? '';
    // token sesi wajib ada dan tidak kosong (mencegah "kosong == kosong")
    if ($known === '' || !is_string($sent) || $sent === '' || !hash_equals($known, $sent)) abort(419, 'Token keamanan tidak cocok. Muat ulang halaman lalu coba lagi.');
    // pertahanan berlapis: Origin harus sama dengan Host
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '' && $origin !== 'null') {
        $oh = parse_url($origin, PHP_URL_HOST) . (($p = parse_url($origin, PHP_URL_PORT)) ? ':' . $p : '');
        if (!hash_equals(strtolower($_SERVER['HTTP_HOST'] ?? ''), strtolower((string) $oh))) abort(403, 'Asal permintaan tidak valid.');
    }
}

/* ---------- input ---------- */
function clean_text($v, int $max, bool $multiline = false): string
{
    if (!is_string($v) || !mb_check_encoding($v, 'UTF-8')) return '';
    $v = str_replace("\r\n", "\n", $v);
    $v = preg_replace($multiline ? '/[^\P{C}\n\t]/u' : '/\p{C}/u', '', $v) ?? '';
    return mb_substr(trim($v), 0, $max);
}
function post_str(string $key, int $max = 255, bool $multiline = false): string { return clean_text($_POST[$key] ?? '', $max, $multiline); }
function get_str(string $key, int $max = 100): string { return clean_text($_GET[$key] ?? '', $max); }
function get_int(string $key, int $default = 1, int $min = 1, int $max = 100000): int
{
    $v = $_GET[$key] ?? null;
    if (!is_string($v) || !ctype_digit($v)) return $default;
    return max($min, min($max, (int) $v));
}
function valid_email(string $e): bool { return strlen($e) <= 150 && filter_var($e, FILTER_VALIDATE_EMAIL) !== false; }
function like_escape(string $s): string { return addcslashes($s, '%_\\'); }

function slugify(string $s): string
{
    $s = mb_strtolower(trim($s), 'UTF-8');
    $t = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) : false;
    if ($t !== false && $t !== '') $s = $t;
    $s = trim(preg_replace('/[^a-z0-9]+/', '-', $s) ?? '', '-');
    return substr($s, 0, 100) ?: 'item';
}

/* ---------- pembatasan laju ---------- */
function throttle_count(string $action, string $key, int $windowSec): int
{
    return (int) db_val('SELECT COUNT(*) FROM throttle WHERE action = ? AND key_hash = ? AND created_at > (NOW() - INTERVAL ? SECOND)',
        [$action, hmac_key($key), $windowSec]);
}
function throttle_hit(string $action, string $key): void
{
    db_exec('INSERT INTO throttle (action, key_hash) VALUES (?, ?)', [$action, hmac_key($key)]);
    if (random_int(1, 50) === 1) db_exec('DELETE FROM throttle WHERE created_at < (NOW() - INTERVAL 1 DAY)');
}
/** Kembalikan false bila sudah melewati batas; jika masih boleh, catat satu percobaan. */
function throttle_allow(string $action, string $key, int $max, int $windowSec): bool
{
    if (throttle_count($action, $key, $windowSec) >= $max) return false;
    throttle_hit($action, $key);
    return true;
}

/* ---------- audit ---------- */
function audit(string $action, string $detail = ''): void
{
    db_exec('INSERT INTO audit_log (admin_id, action, detail, ip_hash) VALUES (?, ?, ?, ?)',
        [$_SESSION['admin_id'] ?? null, mb_substr($action, 0, 40), mb_substr($detail, 0, 255), hmac_key(client_ip())]);
}

/* ---------- format ---------- */
function paragraphs(string $t): string
{
    $out = '';
    foreach (preg_split('/\n{2,}/', trim(str_replace("\r\n", "\n", $t))) ?: [] as $p) {
        $p = trim($p);
        if ($p !== '') $out .= '<p>' . nl2br(e($p), false) . '</p>';
    }
    return $out;
}
function id_date(?string $dt): string
{
    if (!$dt) return '';
    $m = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($dt);
    return date('j', $t) . ' ' . $m[(int) date('n', $t)] . ' ' . date('Y', $t);
}
function str_limit(string $s, int $n): string { return mb_strlen($s) > $n ? rtrim(mb_substr($s, 0, $n - 1)) . '…' : $s; }

function paginate(int $total, int $perPage, int $page): array
{
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min(max(1, $page), $pages);
    return ['page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage, 'per' => $perPage, 'total' => $total];
}
/** Bangun query-string dari parameter GET yang diizinkan + override. */
function qs(array $override = []): string
{
    $keep = [];
    foreach (['kategori', 'q', 'urut'] as $k) if (isset($_GET[$k]) && is_string($_GET[$k]) && $_GET[$k] !== '') $keep[$k] = $_GET[$k];
    $q = array_filter(array_merge($keep, $override), fn($v) => $v !== '' && $v !== null && $v !== 1);
    return $q ? '?' . http_build_query($q) : '';
}
