<?php
$nav = $nav ?? '';
$menu = ['dash' => ['admin', 'Ringkasan'], 'species' => ['admin/spesies', 'Spesies'], 'articles' => ['admin/jurnal', 'Jurnal'],
         'comments' => ['admin/komentar', 'Komentar'], 'messages' => ['admin/pesan', 'Pesan'], 'password' => ['admin/sandi', 'Kata sandi']];
?><!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title ?? 'Admin') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,450&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('admin.css')) ?>">
</head><body>
<aside class="side">
  <a class="side__brand" href="<?= e(url('admin')) ?>">AKAR <small>admin</small></a>
  <nav>
    <?php foreach ($menu as $k => [$p, $l]): ?><a href="<?= e(url($p)) ?>"<?= $nav === $k ? ' class="on"' : '' ?>><?= e($l) ?></a><?php endforeach; ?>
    <a href="<?= e(url('')) ?>" target="_blank" rel="noopener noreferrer">Lihat situs ↗</a>
  </nav>
  <form method="post" action="<?= e(url('admin/logout')) ?>" class="side__out">
    <?= csrf_field() ?>
    <span><?= e($admin['username'] ?? '') ?></span>
    <button type="submit">Keluar</button>
  </form>
</aside>
<main class="main">
  <?php foreach (flashes() as [$type, $msg]): ?><div class="flash flash--<?= e($type) ?>"><?= e($msg) ?></div><?php endforeach; ?>
  <?= $content ?>
</main>
<script src="<?= e(asset('script.js')) ?>"></script>
</body></html>
