<?php
/**
 * Konfigurasi dasar. JANGAN taruh kata sandi asli di sini —
 * salin ke config.local.php (diabaikan git) atau pakai variabel lingkungan.
 */
return [
    'env'  => getenv('AKAR_ENV') ?: 'production',   // 'development' menampilkan pesan error
    'site_name' => 'AKAR',
    'db' => [
        'host' => getenv('AKAR_DB_HOST') ?: '127.0.0.1',
        'port' => getenv('AKAR_DB_PORT') ?: '3306',
        'name' => getenv('AKAR_DB_NAME') ?: 'akar',
        'user' => getenv('AKAR_DB_USER') ?: 'akar_app',
        'pass' => getenv('AKAR_DB_PASS') ?: 'GANTI_PASSWORD_INI',
    ],
    // true hanya jika berada di belakang reverse proxy tepercaya (Cloudflare/nginx)
    'trust_proxy' => false,
    // Batasi panel admin ke IP tertentu, contoh: ['127.0.0.1', '203.0.113.7']. Kosong = semua IP.
    'admin_allowed_ips' => [],
    // Daftar host yang diizinkan (cegah Host-header attack), contoh: ['example.com']. Kosong = lewati.
    'allowed_hosts' => [],
];
