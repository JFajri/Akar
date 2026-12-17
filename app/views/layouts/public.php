<?php
$nav = $nav ?? '';
$links = ['home' => ['', 'Beranda'], 'flora' => ['flora', 'Flora'], 'fauna' => ['fauna', 'Fauna'], 'jurnal' => ['jurnal', 'Jurnal'], 'kontak' => ['kontak', 'Kontak']];
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($title ?? 'AKAR — Ekosistem Hutan') ?></title>
<meta name="description" content="<?= e($desc ?? 'AKAR: menjelajahi tumbuhan, hewan, dan serangga penghuni hutan.') ?>">
<meta name="robots" content="index,follow">
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌿</text></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,450;0,9..144,600;1,9..144,450&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('style.css')) ?>">
</head>
<body data-base="<?= e(base_path()) ?>" data-page="<?= e($nav) ?>">
<div class="grain"></div>
<div class="cursor-dot" id="cursorDot"></div>

<header class="nav" id="nav">
  <a href="<?= e(url('')) ?>" class="nav__brand">
    <span class="nav__mark" aria-hidden="true"><svg viewBox="0 0 40 40" fill="none"><path d="M20 4C20 4 8 12 8 24C8 31 13 36 20 36C27 36 32 31 32 24C32 12 20 4 20 4Z" stroke="currentColor" stroke-width="1.6"/><path d="M20 12V36" stroke="currentColor" stroke-width="1.6"/></svg></span>
    AKAR
  </a>
  <nav class="nav__links" id="navLinks">
    <?php $n = 0; foreach ($links as $key => [$path, $label]): $n++; ?>
      <a href="<?= e(url($path)) ?>"<?= $nav === $key ? ' class="is-active"' : '' ?>><span>0<?= $n ?></span><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="nav__tools">
    <button class="nav__search" id="searchOpen" type="button" aria-label="Cari">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/></svg>
    </button>
    <button class="nav__toggle" id="navToggle" type="button" aria-label="Buka menu"><span></span><span></span><span></span></button>
  </div>
</header>

<div class="search" id="search" hidden>
  <div class="search__panel">
    <form action="<?= e(url('cari')) ?>" method="get" role="search">
      <input type="search" name="q" id="searchInput" maxlength="60" placeholder="Cari rubah, pakis, jamur…" autocomplete="off" aria-label="Kata kunci">
    </form>
    <ul class="search__results" id="searchResults"></ul>
    <button type="button" class="search__close" id="searchClose">Tutup (Esc)</button>
  </div>
</div>

<?php if ($fl = flashes()): ?>
<div class="flashes" role="status">
  <?php foreach ($fl as [$type, $msg]): ?><div class="flash flash--<?= e($type) ?>"><?= e($msg) ?></div><?php endforeach; ?>
</div>
<?php endif; ?>

<?= $content ?>

<footer class="footer">
  <span>© <?= date('Y') ?> AKAR. Menjaga akar, merawat hutan.</span>
  <span class="footer__links">
    <a href="<?= e(url('acak')) ?>">Spesies acak</a>
    <a href="<?= e(url('jurnal')) ?>">Jurnal</a>
    <a href="#top" class="footer__top">kembali ke atas ↑</a>
  </span>
</footer>

<?php if (!empty($hero)): ?><script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script><?php endif; ?>
<script src="<?= e(asset('script.js')) ?>"></script>
</body>
</html>
