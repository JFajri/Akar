<section class="banner" id="top">
  <div class="banner__art art art--onDark" aria-hidden="true"><div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div><?= icon_svg($icon) ?><span class="art__leaf pos-tl"></span><span class="art__dot pos-tr"></span></div>
  <div class="banner__content">
    <p class="hero__eyebrow reveal">halaman <?= e($page_no) ?></p>
    <h1 class="banner__title reveal"><?= e($heading) ?></h1>
    <p class="hero__desc reveal"><?= e($lead) ?></p>
  </div>
  <div class="banner__leaves" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
</section>

<main class="section">
  <form class="filters" method="get" action="<?= e(url($kingdom)) ?>">
    <input type="search" name="q" value="<?= e($q) ?>" maxlength="60" placeholder="Cari di <?= e($kingdom) ?>…" aria-label="Cari">
    <select name="urut" data-autosubmit aria-label="Urutkan">
      <?php foreach (['' => 'Nama A–Z', 'populer' => 'Terpopuler', 'terbaru' => 'Terbaru'] as $v => $l): ?>
        <option value="<?= e($v) ?>"<?= $sort === $v ? ' selected' : '' ?>><?= e($l) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if ($cat !== ''): ?><input type="hidden" name="kategori" value="<?= e($cat) ?>"><?php endif; ?>
    <button class="btn btn--primary" type="submit">Cari</button>
  </form>

  <div class="chips">
    <a class="chip<?= $cat === '' ? ' chip--on' : '' ?>" href="<?= e(url($kingdom) . qs(['kategori' => ''])) ?>">Semua</a>
    <?php foreach ($cats as $c): ?>
      <a class="chip<?= $cat === $c ? ' chip--on' : '' ?>" href="<?= e(url($kingdom) . qs(['kategori' => $c, 'hal' => null])) ?>"><?= e($c) ?></a>
    <?php endforeach; ?>
  </div>

  <p class="muted result-count"><?= (int) $pg['total'] ?> spesies ditemukan</p>
  <?php if ($items): ?>
    <div class="cards"><?php foreach ($items as $i => $s) partial('species_card', ['s' => $s, 'i' => $i]); ?></div>
    <?php partial('pager', ['pg' => $pg, 'pager_base' => url($kingdom)]); ?>
  <?php else: ?>
    <div class="empty"><?= art_block('leaves', 0, 'empty__art') ?><p>Belum ada yang cocok dengan pencarianmu.</p></div>
  <?php endif; ?>
</main>
