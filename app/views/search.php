<section class="banner banner--sm" id="top">
  <div class="banner__art art art--onDark" aria-hidden="true"><div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div><?= icon_svg('moss') ?></div>
  <div class="banner__content">
    <p class="hero__eyebrow">pencarian</p>
    <h1 class="banner__title"><?= $q !== '' ? '“' . e($q) . '”' : 'Cari di AKAR' ?></h1>
  </div>
</section>
<main class="section">
  <form class="filters" method="get" action="<?= e(url('cari')) ?>">
    <input type="search" name="q" value="<?= e($q) ?>" maxlength="60" placeholder="Ketik minimal 2 huruf…" aria-label="Kata kunci" autofocus>
    <button class="btn btn--primary" type="submit">Cari</button>
  </form>
  <?php if ($q !== '' && mb_strlen($q) < 2): ?><p class="muted">Ketik minimal 2 huruf.</p><?php endif; ?>
  <?php if ($species): ?><h2>Spesies</h2><div class="cards"><?php foreach ($species as $i => $s) partial('species_card', ['s' => $s, 'i' => $i]); ?></div><?php endif; ?>
  <?php if ($articles): ?><h2 class="mt">Jurnal</h2><div class="cards cards--3"><?php foreach ($articles as $i => $a): ?>
    <a class="card reveal" href="<?= e(url('jurnal/' . $a['slug'])) ?>"><?= art_block($a['icon'], $i, 'card__art') ?><div class="card__body"><h3><?= e($a['title']) ?></h3><p><?= e(str_limit($a['excerpt'], 100)) ?></p></div></a>
  <?php endforeach; ?></div><?php endif; ?>
  <?php if ($q !== '' && mb_strlen($q) >= 2 && !$species && !$articles): ?><div class="empty"><?= art_block('leaves', 0, 'empty__art') ?><p>Tidak ada hasil untuk pencarianmu.</p></div><?php endif; ?>
</main>
