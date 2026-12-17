<?php
declare(strict_types=1);

const PER_PAGE = 9;

function species_url(array $s): string { return url('spesies/' . $s['slug']); }

/** Tambah hitungan tayang sekali per sesi per item. */
function count_view(string $table, int $id): void
{
    $k = $table . ':' . $id;
    if (!empty($_SESSION['seen'][$k])) return;
    $_SESSION['seen'][$k] = 1;
    if ($table === 'species') db_exec('UPDATE species SET views = views + 1 WHERE id = ?', [$id]);
    else db_exec('UPDATE articles SET views = views + 1 WHERE id = ?', [$id]);
}

function comments_for(string $type, int $id): array
{
    return db_all('SELECT name, body, created_at FROM comments WHERE target_type = ? AND target_id = ? AND approved = 1 ORDER BY created_at DESC LIMIT 50', [$type, $id]);
}

function handle_comment(string $type, int $id, string $back): never
{
    if (post_str('website', 50) !== '') redirect($back);                 // honeypot: bot mengisi kolom tersembunyi
    if (time() - (int) ($_SESSION['form_t'] ?? 0) < 3) {                // terlalu cepat = bot
        flash('error', 'Terlalu cepat, coba lagi sebentar.'); redirect($back);
    }
    $name = post_str('name', 60);
    $body = post_str('body', 1000, true);
    if (mb_strlen($name) < 2 || mb_strlen($body) < 3) { flash('error', 'Nama dan komentar wajib diisi dengan benar.'); redirect($back); }
    if (!throttle_allow('comment', client_ip(), 5, 3600)) { flash('error', 'Batas komentar per jam tercapai.'); redirect($back); }
    db_exec('INSERT INTO comments (target_type, target_id, name, body, approved) VALUES (?, ?, ?, ?, 0)', [$type, $id, $name, $body]);
    flash('ok', 'Terima kasih! Komentarmu akan tampil setelah ditinjau.');
    redirect($back);
}

return [

/* ---------- beranda ---------- */
['GET', '#^/$#', function () {
    $stats = [
        'Spesies'  => (int) db_val("SELECT COUNT(*) FROM species WHERE status = 'published'"),
        'Flora'    => (int) db_val("SELECT COUNT(*) FROM species WHERE status = 'published' AND kingdom = 'flora'"),
        'Fauna'    => (int) db_val("SELECT COUNT(*) FROM species WHERE status = 'published' AND kingdom = 'fauna'"),
        'Jurnal'   => (int) db_val("SELECT COUNT(*) FROM articles WHERE status = 'published'"),
    ];
    render('home', [
        'title' => 'AKAR — Ekosistem Hutan', 'nav' => 'home', 'hero' => true,
        'stats' => $stats,
        'featured' => db_all("SELECT * FROM species WHERE status = 'published' AND featured = 1 ORDER BY views DESC LIMIT 6"),
        'popular'  => db_all("SELECT slug, name, kingdom, views FROM species WHERE status = 'published' ORDER BY views DESC LIMIT 5"),
        'articles' => db_all("SELECT slug, title, excerpt, icon, published_at FROM articles WHERE status = 'published' AND published_at <= NOW() ORDER BY published_at DESC LIMIT 3"),
    ]);
}],

/* ---------- daftar flora / fauna ---------- */
['GET', '#^/(flora|fauna)$#', function (string $kingdom) {
    $cat  = get_str('kategori', 60);
    $q    = get_str('q', 60);
    $sort = get_str('urut', 10);
    $order = ['populer' => 'views DESC', 'nama' => 'name ASC', 'terbaru' => 'created_at DESC'][$sort] ?? 'name ASC';

    $where = ["status = 'published'", 'kingdom = ?']; $p = [$kingdom];
    if ($cat !== '') { $where[] = 'category = ?'; $p[] = $cat; }
    if ($q !== '')   { $where[] = '(name LIKE ? OR latin_name LIKE ? OR summary LIKE ?)'; $l = '%' . like_escape($q) . '%'; array_push($p, $l, $l, $l); }
    $w = implode(' AND ', $where);

    $pg = paginate((int) db_val("SELECT COUNT(*) FROM species WHERE $w", $p), PER_PAGE, get_int('hal'));
    $items = db_all("SELECT * FROM species WHERE $w ORDER BY $order LIMIT ? OFFSET ?", array_merge($p, [$pg['per'], $pg['offset']]));
    $cats = array_column(db_all("SELECT DISTINCT category FROM species WHERE status = 'published' AND kingdom = ? ORDER BY category", [$kingdom]), 'category');

    render('species_list', [
        'title' => ($kingdom === 'flora' ? 'Flora' : 'Fauna') . ' — AKAR', 'nav' => $kingdom,
        'kingdom' => $kingdom, 'items' => $items, 'cats' => $cats, 'cat' => $cat, 'q' => $q, 'sort' => $sort, 'pg' => $pg,
        'heading' => $kingdom === 'flora' ? 'Flora Hutan' : 'Fauna Hutan',
        'lead' => $kingdom === 'flora'
            ? 'Tumbuhan tidak hanya berdiri diam, mereka menyaring udara, menahan tanah, dan menjadi rumah bagi ribuan makhluk lain.'
            : 'Dari langkah rusa yang hati-hati hingga dengung lebah yang sibuk, inilah para penjaga keseimbangan hutan.',
        'icon' => $kingdom === 'flora' ? 'leaves' : 'paw',
        'page_no' => $kingdom === 'flora' ? '02' : '03',
    ]);
}],

/* ---------- detail spesies ---------- */
['GET', '#^/spesies/([a-z0-9-]{1,120})$#', function (string $slug) {
    $s = db_one("SELECT * FROM species WHERE slug = ? AND status = 'published'", [$slug]) ?? abort(404);
    count_view('species', (int) $s['id']);
    $_SESSION['form_t'] = time();
    render('species_show', [
        'title' => $s['name'] . ' — AKAR', 'desc' => $s['summary'], 'nav' => $s['kingdom'], 's' => $s,
        'related' => db_all("SELECT * FROM species WHERE status = 'published' AND kingdom = ? AND id <> ? ORDER BY (category = ?) DESC, RAND() LIMIT 3", [$s['kingdom'], $s['id'], $s['category']]),
        'comments' => comments_for('species', (int) $s['id']),
    ]);
}],
['POST', '#^/spesies/([a-z0-9-]{1,120})/komentar$#', function (string $slug) {
    $s = db_one("SELECT id FROM species WHERE slug = ? AND status = 'published'", [$slug]) ?? abort(404);
    handle_comment('species', (int) $s['id'], 'spesies/' . $slug . '#komentar');
}],

/* ---------- jurnal ---------- */
['GET', '#^/jurnal$#', function () {
    $pg = paginate((int) db_val("SELECT COUNT(*) FROM articles WHERE status = 'published' AND published_at <= NOW()"), 6, get_int('hal'));
    render('articles_list', [
        'title' => 'Jurnal — AKAR', 'nav' => 'jurnal', 'pg' => $pg,
        'items' => db_all("SELECT slug, title, excerpt, icon, published_at, views FROM articles WHERE status = 'published' AND published_at <= NOW() ORDER BY published_at DESC LIMIT ? OFFSET ?", [$pg['per'], $pg['offset']]),
    ]);
}],
['GET', '#^/jurnal/([a-z0-9-]{1,140})$#', function (string $slug) {
    $a = db_one("SELECT a.*, u.username FROM articles a LEFT JOIN admins u ON u.id = a.author_id WHERE a.slug = ? AND a.status = 'published' AND a.published_at <= NOW()", [$slug]) ?? abort(404);
    count_view('articles', (int) $a['id']);
    $_SESSION['form_t'] = time();
    render('article_show', [
        'title' => $a['title'] . ' — AKAR', 'desc' => $a['excerpt'], 'nav' => 'jurnal', 'a' => $a,
        'more' => db_all("SELECT slug, title, icon FROM articles WHERE status = 'published' AND id <> ? AND published_at <= NOW() ORDER BY published_at DESC LIMIT 3", [$a['id']]),
        'comments' => comments_for('article', (int) $a['id']),
    ]);
}],
['POST', '#^/jurnal/([a-z0-9-]{1,140})/komentar$#', function (string $slug) {
    $a = db_one("SELECT id FROM articles WHERE slug = ? AND status = 'published'", [$slug]) ?? abort(404);
    handle_comment('article', (int) $a['id'], 'jurnal/' . $slug . '#komentar');
}],

/* ---------- pencarian ---------- */
['GET', '#^/cari$#', function () {
    $q = get_str('q', 60);
    $sp = $ar = [];
    if (mb_strlen($q) >= 2) {
        $l = '%' . like_escape($q) . '%';
        $sp = db_all("SELECT * FROM species WHERE status = 'published' AND (name LIKE ? OR latin_name LIKE ? OR summary LIKE ? OR category LIKE ?) ORDER BY views DESC LIMIT 24", [$l, $l, $l, $l]);
        $ar = db_all("SELECT slug, title, excerpt, icon, published_at FROM articles WHERE status = 'published' AND published_at <= NOW() AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ?) ORDER BY published_at DESC LIMIT 12", [$l, $l, $l]);
    }
    render('search', ['title' => 'Cari — AKAR', 'nav' => '', 'q' => $q, 'species' => $sp, 'articles' => $ar]);
}],
['GET', '#^/api/cari$#', function () {
    $q = get_str('q', 60);
    if (mb_strlen($q) < 2) json_out(['results' => []]);
    if (!throttle_allow('api_search', client_ip(), 60, 60)) json_out(['results' => []], 429);
    $l = '%' . like_escape($q) . '%';
    $out = [];
    foreach (db_all("SELECT slug, name, latin_name, kingdom, icon FROM species WHERE status = 'published' AND (name LIKE ? OR latin_name LIKE ?) ORDER BY views DESC LIMIT 5", [$l, $l]) as $r)
        $out[] = ['title' => $r['name'], 'sub' => $r['latin_name'] ?: ucfirst($r['kingdom']), 'url' => url('spesies/' . $r['slug'])];
    foreach (db_all("SELECT slug, title FROM articles WHERE status = 'published' AND published_at <= NOW() AND title LIKE ? LIMIT 3", [$l]) as $r)
        $out[] = ['title' => $r['title'], 'sub' => 'Jurnal', 'url' => url('jurnal/' . $r['slug'])];
    json_out(['results' => $out]);
}],

['GET', '#^/acak$#', function () {
    $s = db_one("SELECT slug FROM species WHERE status = 'published' ORDER BY RAND() LIMIT 1") ?? abort(404);
    redirect('spesies/' . $s['slug'], 302);
}],

/* ---------- kontak & berlangganan ---------- */
['GET', '#^/kontak$#', function () {
    $_SESSION['form_t'] = time();
    render('contact', ['title' => 'Kontak — AKAR', 'nav' => 'kontak']);
}],
['POST', '#^/kontak$#', function () {
    $kind = post_str('kind', 12) === 'newsletter' ? 'newsletter' : 'contact';
    $back = $kind === 'newsletter' ? '#kabar' : 'kontak';
    if (post_str('website', 50) !== '') redirect($kind === 'newsletter' ? '' : 'kontak');
    $name = post_str('name', 80); $email = mb_strtolower(post_str('email', 150));
    $msg  = $kind === 'contact' ? post_str('message', 2000, true) : '';
    $ok = mb_strlen($name) >= 2 && valid_email($email) && ($kind === 'newsletter' || mb_strlen($msg) >= 5);
    if (!$ok) { flash('error', 'Periksa kembali isian formulir.'); redirect($kind === 'newsletter' ? '' : 'kontak'); }
    if (!throttle_allow('message', client_ip(), 5, 3600)) { flash('error', 'Terlalu banyak kiriman. Coba lagi nanti.'); redirect($kind === 'newsletter' ? '' : 'kontak'); }
    if ($kind === 'newsletter' && db_val("SELECT COUNT(*) FROM messages WHERE kind = 'newsletter' AND email = ?", [$email])) {
        flash('ok', 'Email ini sudah terdaftar. Terima kasih!'); redirect('');
    }
    db_exec('INSERT INTO messages (kind, name, email, message) VALUES (?, ?, ?, ?)', [$kind, $name, $email, $msg]);
    flash('ok', $kind === 'newsletter' ? 'Terima kasih sudah bergabung dengan kabar hutan!' : 'Pesanmu terkirim. Terima kasih!');
    redirect($kind === 'newsletter' ? '' : 'kontak');
}],

];
