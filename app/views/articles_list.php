<section class="banner banner--sm" id="top">
  <div class="banner__art art art--onDark" aria-hidden="true"><div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div><?= icon_svg('floor') ?></div>
  <div class="banner__content">
    <p class="hero__eyebrow">catatan lapangan</p>
    <h1 class="banner__title">Jurnal Hutan</h1>
    <p class="hero__desc">Cerita, pengamatan, dan pengetahuan kecil dari dalam hutan.</p>
  </div>
  <div class="banner__leaves" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
</section>
<main class="section">
  <div class="cards cards--3">
    <?php foreach ($items as $i => $a): ?>
      <a class="card reveal" href="<?= e(url('jurnal/' . $a['slug'])) ?>">
        <?= art_block($a['icon'], $i, 'card__art') ?>
        <div class="card__body"><span class="chip"><?= e(id_date($a['published_at'])) ?></span><h3><?= e($a['title']) ?></h3><p><?= e(str_limit($a['excerpt'], 120)) ?></p></div>
      </a>
    <?php endforeach; ?>
  </div>
  <?php if (!$items): ?><p class="muted">Belum ada artikel.</p><?php endif; ?>
  <?php partial('pager', ['pg' => $pg, 'pager_base' => url('jurnal')]); ?>
</main>
