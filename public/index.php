<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

// belum dipasang? arahkan ke installer (sekali pakai, akan hapus dirinya sendiri)
if (!is_file(APP_ROOT . '/app/config.local.php') && !is_file(APP_ROOT . '/storage/installed.lock')) {
    if (is_file(APP_ROOT . '/public/install.php')) {
        header('Location: ' . base_path() . '/install.php');
        exit;
    }
    http_response_code(500);
    exit('Situs belum dipasang, dan installer.php tidak ditemukan. Konfigurasikan app/config.local.php secara manual.');
}

$routes = array_merge(require APP_ROOT . '/app/routes_public.php', require APP_ROOT . '/app/routes_admin.php');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'HEAD') $method = 'GET';

// path relatif terhadap base; batasi panjang & karakter
$uri  = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (strlen($uri) > 300 || preg_match('/[^\x21-\x7E]/', $uri)) abort(400);
$base = base_path();
$path = str_starts_with($uri, $base . '/public/') ? substr($uri, strlen($base) + 7) : (str_starts_with($uri, $base) ? substr($uri, strlen($base)) : $uri);
$path = '/' . trim($path, '/');

if ($method === 'POST') csrf_check();
elseif (!in_array($method, ['GET'], true)) abort(405);

$pathMatched = false;
foreach ($routes as [$m, $pattern, $handler]) {
    if (preg_match($pattern, $path, $mt)) {
        $pathMatched = true;
        if ($m !== $method) continue;
        array_shift($mt);
        $handler(...$mt);
        exit;
    }
}
abort($pathMatched ? 405 : 404);
