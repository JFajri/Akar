<?php
declare(strict_types=1);

function unique_slug(string $table, string $base, int $exceptId = 0): string
{
    if (!in_array($table, ['species', 'articles'], true)) throw new InvalidArgumentException('tabel');
    $slug = $base; $n = 2;
    while (db_val("SELECT COUNT(*) FROM `$table` WHERE slug = ? AND id <> ?", [$slug, $exceptId])) $slug = $base . '-' . $n++;
    return $slug;
}

function admin_page(string $view, array $data = []): void
{
    render($view, $data + ['title' => 'Admin — AKAR', 'admin' => admin_current()], 'admin');
}

function species_input(): array
{
    $d = [
        'name' => post_str('name', 120), 'latin_name' => post_str('latin_name', 160),
        'kingdom' => post_str('kingdom', 10), 'category' => post_str('category', 60),
        'habitat' => post_str('habitat', 120), 'summary' => post_str('summary', 255),
        'body' => post_str('body', 20000, true), 'icon' => post_str('icon', 30),
        'featured' => isset($_POST['featured']) ? 1 : 0,
        'status' => post_str('status', 10) === 'draft' ? 'draft' : 'published',
    ];
    $err = [];
    if (mb_strlen($d['name']) < 2) $err[] = 'Nama minimal 2 karakter.';
    if (!in_array($d['kingdom'], ['flora', 'fauna'], true)) $err[] = 'Kerajaan tidak valid.';
    if (mb_strlen($d['category']) < 2) $err[] = 'Kategori wajib diisi.';
    if (mb_strlen($d['summary']) < 5) $err[] = 'Ringkasan wajib diisi.';
    if (mb_strlen($d['body']) < 10) $err[] = 'Isi deskripsi minimal 10 karakter.';
    if (!icon_valid($d['icon'])) $err[] = 'Pilih ikon yang tersedia.';
    return [$d, $err];
}

function article_input(): array
{
    $pub = post_str('published_at', 25);
    $ts = $pub !== '' ? strtotime(str_replace('T', ' ', $pub)) : time();
    $d = [
        'title' => post_str('title', 160), 'excerpt' => post_str('excerpt', 300),
        'body' => post_str('body', 60000, true), 'icon' => post_str('icon', 30),
        'status' => post_str('status', 10) === 'draft' ? 'draft' : 'published',
        'published_at' => date('Y-m-d H:i:s', $ts ?: time()),
    ];
    $err = [];
    if (mb_strlen($d['title']) < 3) $err[] = 'Judul minimal 3 karakter.';
    if (mb_strlen($d['excerpt']) < 5) $err[] = 'Kutipan singkat wajib diisi.';
    if (mb_strlen($d['body']) < 20) $err[] = 'Isi artikel minimal 20 karakter.';
    if (!icon_valid($d['icon'])) $err[] = 'Pilih ikon yang tersedia.';
    return [$d, $err];
}

return [

/* ---------- login / logout ---------- */
['GET', '#^/admin/login$#', function () {
    if (admin_current()) redirect('admin');
    render('admin/login', ['title' => 'Masuk — AKAR', 'nav' => ''], 'auth');
}],
['POST', '#^/admin/login$#', function () {
    $allow = config('admin_allowed_ips', []);
    if ($allow && !in_array(client_ip(), $allow, true)) abort(403);
    usleep(random_int(150000, 350000));                    // menyamarkan perbedaan waktu respons
    $err = admin_login(post_str('username', 40), (string) ($_POST['password'] ?? ''));
    if ($err) { flash('error', $err); redirect('admin/login'); }
    redirect('admin');
}],
['POST', '#^/admin/logout$#', function () { require_admin(); admin_logout(); flash('ok', 'Kamu sudah keluar.'); redirect('admin/login'); }],

/* ---------- dashboard ---------- */
['GET', '#^/admin$#', function () {
    require_admin();
    $top = db_all('SELECT name, views FROM species ORDER BY views DESC LIMIT 6');
    admin_page('admin/dashboard', [
        'nav' => 'dash',
        'c' => [
            'species'  => (int) db_val('SELECT COUNT(*) FROM species'),
            'articles' => (int) db_val('SELECT COUNT(*) FROM articles'),
            'pending'  => (int) db_val('SELECT COUNT(*) FROM comments WHERE approved = 0'),
            'unread'   => (int) db_val('SELECT COUNT(*) FROM messages WHERE is_read = 0'),
            'subs'     => (int) db_val("SELECT COUNT(*) FROM messages WHERE kind = 'newsletter'"),
            'views'    => (int) db_val('SELECT COALESCE(SUM(views),0) FROM species') + (int) db_val('SELECT COALESCE(SUM(views),0) FROM articles'),
        ],
        'top' => $top, 'maxviews' => max(1, (int) ($top[0]['views'] ?? 1)),
        'log' => db_all('SELECT l.action, l.detail, l.created_at, u.username FROM audit_log l LEFT JOIN admins u ON u.id = l.admin_id ORDER BY l.id DESC LIMIT 8'),
    ]);
}],

/* ---------- spesies ---------- */
['GET', '#^/admin/spesies$#', function () {
    require_admin();
    admin_page('admin/species_list', ['nav' => 'species', 'rows' => db_all('SELECT id, name, kingdom, category, status, featured, views, updated_at FROM species ORDER BY updated_at DESC')]);
}],
['GET', '#^/admin/spesies/baru$#', function () {
    require_admin();
    admin_page('admin/species_form', ['nav' => 'species', 'row' => ['id' => 0, 'name' => '', 'latin_name' => '', 'kingdom' => 'flora', 'category' => '', 'habitat' => '', 'summary' => '', 'body' => '', 'icon' => 'leaves', 'featured' => 0, 'status' => 'published'], 'errors' => []]);
}],
['GET', '#^/admin/spesies/(\d{1,9})/edit$#', function (string $id) {
    require_admin();
    admin_page('admin/species_form', ['nav' => 'species', 'row' => db_one('SELECT * FROM species WHERE id = ?', [(int) $id]) ?? abort(404), 'errors' => []]);
}],
['POST', '#^/admin/spesies/simpan$#', function () {
    require_admin();
    $id = (int) post_str('id', 9);
    [$d, $err] = species_input();
    if ($id && !db_val('SELECT COUNT(*) FROM species WHERE id = ?', [$id])) abort(404);
    if ($err) { http_response_code(422); admin_page('admin/species_form', ['nav' => 'species', 'row' => $d + ['id' => $id], 'errors' => $err]); return; }
    if ($id) {
        db_exec('UPDATE species SET name=?, latin_name=?, kingdom=?, category=?, habitat=?, summary=?, body=?, icon=?, featured=?, status=? WHERE id=?',
            [$d['name'], $d['latin_name'], $d['kingdom'], $d['category'], $d['habitat'], $d['summary'], $d['body'], $d['icon'], $d['featured'], $d['status'], $id]);
        audit('spesies_ubah', $d['name']);
    } else {
        db_exec('INSERT INTO species (slug, name, latin_name, kingdom, category, habitat, summary, body, icon, featured, status) VALUES (?,?,?,?,?,?,?,?,?,?,?)',
            [unique_slug('species', slugify($d['name'])), $d['name'], $d['latin_name'], $d['kingdom'], $d['category'], $d['habitat'], $d['summary'], $d['body'], $d['icon'], $d['featured'], $d['status']]);
        audit('spesies_baru', $d['name']);
    }
    flash('ok', 'Spesies disimpan.');
    redirect('admin/spesies');
}],
['POST', '#^/admin/spesies/(\d{1,9})/hapus$#', function (string $id) {
    require_admin();
    $r = db_one('SELECT name FROM species WHERE id = ?', [(int) $id]) ?? abort(404);
    db_exec('DELETE FROM species WHERE id = ?', [(int) $id]);
    db_exec("DELETE FROM comments WHERE target_type = 'species' AND target_id = ?", [(int) $id]);
    audit('spesies_hapus', $r['name']);
    flash('ok', 'Spesies dihapus.');
    redirect('admin/spesies');
}],

/* ---------- jurnal ---------- */
['GET', '#^/admin/jurnal$#', function () {
    require_admin();
    admin_page('admin/article_list', ['nav' => 'articles', 'rows' => db_all('SELECT id, title, status, published_at, views FROM articles ORDER BY published_at DESC')]);
}],
['GET', '#^/admin/jurnal/baru$#', function () {
    require_admin();
    admin_page('admin/article_form', ['nav' => 'articles', 'row' => ['id' => 0, 'title' => '', 'excerpt' => '', 'body' => '', 'icon' => 'leaves', 'status' => 'published', 'published_at' => date('Y-m-d H:i:s')], 'errors' => []]);
}],
['GET', '#^/admin/jurnal/(\d{1,9})/edit$#', function (string $id) {
    require_admin();
    admin_page('admin/article_form', ['nav' => 'articles', 'row' => db_one('SELECT * FROM articles WHERE id = ?', [(int) $id]) ?? abort(404), 'errors' => []]);
}],
['POST', '#^/admin/jurnal/simpan$#', function () {
    $admin = require_admin();
    $id = (int) post_str('id', 9);
    [$d, $err] = article_input();
    if ($id && !db_val('SELECT COUNT(*) FROM articles WHERE id = ?', [$id])) abort(404);
    if ($err) { http_response_code(422); admin_page('admin/article_form', ['nav' => 'articles', 'row' => $d + ['id' => $id], 'errors' => $err]); return; }
    if ($id) {
        db_exec('UPDATE articles SET title=?, excerpt=?, body=?, icon=?, status=?, published_at=? WHERE id=?',
            [$d['title'], $d['excerpt'], $d['body'], $d['icon'], $d['status'], $d['published_at'], $id]);
        audit('jurnal_ubah', $d['title']);
    } else {
        db_exec('INSERT INTO articles (slug, title, excerpt, body, icon, author_id, status, published_at) VALUES (?,?,?,?,?,?,?,?)',
            [unique_slug('articles', slugify($d['title'])), $d['title'], $d['excerpt'], $d['body'], $d['icon'], $admin['id'], $d['status'], $d['published_at']]);
        audit('jurnal_baru', $d['title']);
    }
    flash('ok', 'Artikel disimpan.');
    redirect('admin/jurnal');
}],
['POST', '#^/admin/jurnal/(\d{1,9})/hapus$#', function (string $id) {
    require_admin();
    $r = db_one('SELECT title FROM articles WHERE id = ?', [(int) $id]) ?? abort(404);
    db_exec('DELETE FROM articles WHERE id = ?', [(int) $id]);
    db_exec("DELETE FROM comments WHERE target_type = 'article' AND target_id = ?", [(int) $id]);
    audit('jurnal_hapus', $r['title']);
    flash('ok', 'Artikel dihapus.');
    redirect('admin/jurnal');
}],

/* ---------- komentar ---------- */
['GET', '#^/admin/komentar$#', function () {
    require_admin();
    admin_page('admin/comments', ['nav' => 'comments', 'rows' => db_all(
        "SELECT c.*, COALESCE(s.name, a.title, '(dihapus)') AS target_name FROM comments c
         LEFT JOIN species s ON c.target_type = 'species' AND s.id = c.target_id
         LEFT JOIN articles a ON c.target_type = 'article' AND a.id = c.target_id
         ORDER BY c.approved ASC, c.created_at DESC LIMIT 200")]);
}],
['POST', '#^/admin/komentar/(\d{1,9})/(setuju|hapus)$#', function (string $id, string $act) {
    require_admin();
    if ($act === 'setuju') { db_exec('UPDATE comments SET approved = 1 WHERE id = ?', [(int) $id]); audit('komentar_setuju', '#' . $id); flash('ok', 'Komentar disetujui.'); }
    else { db_exec('DELETE FROM comments WHERE id = ?', [(int) $id]); audit('komentar_hapus', '#' . $id); flash('ok', 'Komentar dihapus.'); }
    redirect('admin/komentar');
}],

/* ---------- pesan ---------- */
['GET', '#^/admin/pesan$#', function () {
    require_admin();
    admin_page('admin/messages', ['nav' => 'messages', 'rows' => db_all('SELECT * FROM messages ORDER BY is_read ASC, created_at DESC LIMIT 200')]);
}],
['POST', '#^/admin/pesan/(\d{1,9})/(baca|hapus)$#', function (string $id, string $act) {
    require_admin();
    if ($act === 'baca') db_exec('UPDATE messages SET is_read = 1 WHERE id = ?', [(int) $id]);
    else { db_exec('DELETE FROM messages WHERE id = ?', [(int) $id]); audit('pesan_hapus', '#' . $id); }
    redirect('admin/pesan');
}],

/* ---------- ganti sandi ---------- */
['GET', '#^/admin/sandi$#', function () { require_admin(); admin_page('admin/password', ['nav' => 'password']); }],
['POST', '#^/admin/sandi$#', function () {
    $admin = require_admin();
    $cur = (string) ($_POST['current'] ?? ''); $new = (string) ($_POST['new'] ?? ''); $conf = (string) ($_POST['confirm'] ?? '');
    $row = db_one('SELECT password_hash FROM admins WHERE id = ?', [$admin['id']]);
    if (!throttle_allow('pwchange', (string) $admin['id'], 5, 900)) { flash('error', 'Terlalu banyak percobaan.'); redirect('admin/sandi'); }
    if (!password_verify($cur, $row['password_hash'])) { flash('error', 'Kata sandi saat ini salah.'); redirect('admin/sandi'); }
    if ($new !== $conf) { flash('error', 'Konfirmasi tidak cocok.'); redirect('admin/sandi'); }
    if (strlen($new) < 12 || strlen($new) > 200 || !preg_match('/[A-Za-z]/', $new) || !preg_match('/\d/', $new)) {
        flash('error', 'Kata sandi minimal 12 karakter dan mengandung huruf serta angka.'); redirect('admin/sandi');
    }
    db_exec('UPDATE admins SET password_hash = ? WHERE id = ?', [make_hash($new), $admin['id']]);
    session_regenerate_id(true);
    audit('sandi_ubah', '');
    flash('ok', 'Kata sandi diperbarui.');
    redirect('admin/sandi');
}],

];
