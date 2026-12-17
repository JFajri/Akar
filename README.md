# AKAR — Situs Ekosistem Hutan (PHP native + MariaDB)

Situs dinamis: flora, fauna, jurnal, pencarian langsung, komentar (dimoderasi), berlangganan/kontak,
dan **panel admin** untuk mengelola semuanya. Tanpa framework, tanpa Composer.

## Kebutuhan
PHP 8.1+ (ekstensi `pdo_mysql`, `mbstring`, `iconv`), MariaDB 10.4+ / MySQL 8, Apache (mod_rewrite) atau `php -S`.
XAMPP / Laragon / Laravel Herd sudah memenuhi.

## Pasang — cara mudah (tanpa perlu paham pemrograman)
1. Buat **database MySQL/MariaDB kosong** beserta penggunanya lewat panel hosting Anda
   (di cPanel biasanya menu "MySQL Databases"). Catat nama host, nama database, nama pengguna,
   dan kata sandinya — form installer akan memintanya.
2. Unggah **semua isi** folder `akar/` ke `public_html` (atau folder domain Anda) lewat File Manager
   hosting atau FTP.
3. Buka `https://namadomainanda.com/install.php` di browser dan ikuti 3 langkahnya: pemeriksaan
   server → data database & akun admin → pasang.
4. Selesai! Halaman terakhir menampilkan tombol ke situs dan ke panel admin. File `install.php`
   **otomatis menghapus dirinya sendiri** begitu berhasil, jadi tidak bisa dijalankan atau
   ditemukan orang lain lagi. Jika suatu saat file itu muncul kembali di server (misalnya karena
   mengunggah ulang), langsung hapus manual lewat File Manager — jangan dibuka, karena ia akan
   menolak jalan dan menghapus dirinya sendiri lagi begitu terdeteksi situs sudah terpasang.

> Installer memakai database yang **sudah ada dan kosong** (bukan membuatkan database baru),
> karena kebanyakan hosting berbagi-pakai tidak mengizinkan PHP membuat database sendiri.

## Pasang — cara manual (untuk yang terbiasa command line)
1. Salin folder `akar/` ke `htdocs` (XAMPP) atau mana pun.
2. Impor database:  `mariadb -u root -p < database.sql`
3. Buat **user database khusus** (jangan pakai root!):
   ```sql
   CREATE USER 'akar_app'@'localhost' IDENTIFIED BY 'KATA_SANDI_KUAT_ANDA';
   GRANT SELECT, INSERT, UPDATE, DELETE ON akar.* TO 'akar_app'@'localhost';
   ```
4. Salin pengaturan ke `app/config.local.php` (file ini tidak ikut git):
   ```php
   <?php return ['env' => 'production', 'db' => ['pass' => 'KATA_SANDI_KUAT_ANDA']];
   ```
5. Buat akun admin lewat terminal:
   `php bin/create-admin.php` → login di `/admin/login`.
   Buat juga `storage/installed.lock` (boleh isi apa saja) supaya `install.php`/`index.php`
   tidak mengira situs belum terpasang.

Coba cepat tanpa Apache:  `php -S localhost:8000 -t public public/index.php`

## Fitur
- **Publik**: beranda dinamis (statistik hitung-naik, spesies pilihan, terpopuler, jurnal terbaru, tombol "Kejutkan aku"),
  daftar Flora/Fauna (cari, filter kategori, urutkan, paginasi), halaman detail + spesies terkait, jurnal, pencarian
  langsung (tekan `/`), komentar, kontak, berlangganan, 3D hero Three.js.
- **Admin**: dasbor, CRUD spesies & artikel (pemilih ikon ilustrasi), moderasi komentar, kotak pesan, ganti sandi, log audit.
- Ilustrasi minimalis dibuat dari pustaka ikon SVG (`app/icons.php`) — tambah ikon baru cukup satu baris.

## Lapisan keamanan yang sudah dipasang
| Ancaman | Perlindungan |
|---|---|
| SQL Injection | PDO **prepared statement asli** (`EMULATE_PREPARES=false`), whitelist untuk kolom urut/tabel, wildcard LIKE di-escape |
| XSS | Semua output di-escape (`e()`), HTML dilarang di konten (hanya paragraf), **CSP ketat tanpa inline script/style**, JS membangun DOM dengan `textContent` |
| CSRF | Token acak per sesi di setiap POST (`hash_equals`), cek header `Origin`, cookie `SameSite=Lax`, logout/hapus hanya lewat POST |
| Brute-force login | Batas 5 gagal/username & 10/IP per 15 menit, jeda acak, pesan generik, `password_verify` selalu dijalankan (anti user-enumeration & timing) |
| Pembajakan sesi | Cookie `HttpOnly`+`Secure`+`__Host-` (HTTPS), `use_strict_mode`, regenerasi ID saat login, ikat ke User-Agent, idle 30 mnt, umur maks 8 jam, folder sesi privat |
| Kata sandi | Argon2id (fallback bcrypt cost 12), auto-rehash, kebijakan ≥12 karakter huruf+angka |
| Spam bot | Honeypot, waktu isi minimal, batas laju per IP (IP disimpan sebagai HMAC, bukan asli), komentar dimoderasi |
| Clickjacking / sniffing | `X-Frame-Options`, `frame-ancestors 'none'`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, COOP/CORP, HSTS (HTTPS) |
| Kebocoran file | Semua permintaan dipetakan ke `public/`; `app/`, `storage/`, `bin/`, `database.sql` tak terjangkau web; dotfile & `.sql/.log/.key` ditolak |
| Kebocoran error | `display_errors` mati, error ke `storage/logs`, halaman 500 generik |
| Upload berbahaya | Tidak ada fitur unggah file sama sekali |
| Host header / open redirect | Daftar host opsional (`allowed_hosts`), redirect hanya ke path internal |
| Akses admin | Opsional pembatasan IP (`admin_allowed_ips`), header `no-store`, audit log semua aksi |
| Installer disalahgunakan | `install.php` menolak jalan (dan langsung menghapus dirinya) begitu `app/config.local.php` atau `storage/installed.lock` sudah ada; token CSRF + cek `Origin` di setiap langkah; batas 15 percobaan/15 menit berbasis file |

## Wajib sebelum online
1. **HTTPS** aktif (Let's Encrypt). Cookie `__Host-`, HSTS, dan `upgrade-insecure-requests` otomatis menyala.
2. Pakai user DB terbatas (langkah 3) & kata sandi admin unik. Jangan biarkan `env` = `development`.
3. Arahkan *document root* langsung ke folder `public/` bila bisa (paling aman). Jika tidak, `.htaccess` di root sudah mengalihkan.
4. Izin berkas: `storage/` hanya bisa ditulis user web server; `app/config.local.php` chmod 640.
5. Cadangkan database rutin; perbarui PHP & MariaDB.
6. Setelah pemasangan berhasil, pastikan `install.php` dan `install.css` memang sudah hilang dari folder `public/` (installer menghapusnya sendiri). Bila karena suatu sebab masih ada, hapus manual.
7. (Opsional) tambahkan atribut SRI pada tag `three.min.js` di `app/views/layouts/public.php`, atau unduh file itu ke `public/assets/` lalu ubah `script-src` di CSP.
8. Nginx: arahkan `try_files $uri /index.php?$query_string;` pada root `public/` dan tolak `/\.` serta akses ke selain `index.php`.

Catatan: pengujian otomatis lokal menutup CSRF, brute-force, SQLi, XSS tersimpan/refleksi, dan fiksasi sesi — tetap lakukan audit
tambahan bila situs menyimpan data sensitif.
