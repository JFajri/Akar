<section class="banner banner--sm" id="top">
  <div class="banner__art art art--onDark" aria-hidden="true"><div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div><?= icon_svg($a['icon']) ?></div>
  <div class="banner__content">
    <p class="hero__eyebrow"><a class="crumb" href="<?= e(url('jurnal')) ?>">Jurnal</a> · <?= e(id_date($a['published_at'])) ?></p>
    <h1 class="banner__title banner__title--article"><?= e($a['title']) ?></h1>
    <p class="hero__desc">oleh <?= e($a['username'] ?? 'Tim AKAR') ?> · <?= number_format((int) $a['views'], 0, ',', '.') ?> dibaca</p>
  </div>
  <div class="banner__leaves" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
</section>
<main class="section section--narrow">
  <article class="prose"><p class="lead"><?= e($a['excerpt']) ?></p><?= paragraphs($a['body']) ?></article>
</main>
<?php if ($more): ?>
<section class="section"><h2 class="reveal">Baca juga</h2>
  <div class="cards cards--3"><?php foreach ($more as $i => $m): ?>
    <a class="card reveal" href="<?= e(url('jurnal/' . $m['slug'])) ?>"><?= art_block($m['icon'], $i, 'card__art') ?><div class="card__body"><h3><?= e($m['title']) ?></h3></div></a>
  <?php endforeach; ?></div>
</section>
<?php endif; ?>
<div class="section section--narrow"><?php partial('comments', ['comments' => $comments, 'post_to' => 'jurnal/' . $a['slug'] . '/komentar']); ?></div>
