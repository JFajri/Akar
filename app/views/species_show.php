<section class="banner banner--sm" id="top">
  <div class="banner__art art art--onDark" aria-hidden="true"><div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div><?= icon_svg($s['icon']) ?><span class="art__leaf pos-tl"></span><span class="art__dot pos-tr"></span></div>
  <div class="banner__content">
    <p class="hero__eyebrow"><a class="crumb" href="<?= e(url($s['kingdom'])) ?>"><?= e(ucfirst($s['kingdom'])) ?></a> · <?= e($s['category']) ?></p>
    <h1 class="banner__title"><?= e($s['name']) ?></h1>
    <?php if ($s['latin_name']): ?><p class="hero__desc latin"><?= e($s['latin_name']) ?></p><?php endif; ?>
  </div>
  <div class="banner__leaves" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
</section>

<main class="detail">
  <article class="detail__text prose">
    <p class="lead"><?= e($s['summary']) ?></p>
    <?= paragraphs($s['body']) ?>
  </article>
  <aside class="detail__side">
    <?= art_block($s['icon'], 1, 'detail__art') ?>
    <dl class="facts">
      <dt>Kelompok</dt><dd><?= e(ucfirst($s['kingdom'])) ?></dd>
      <dt>Kategori</dt><dd><?= e($s['category']) ?></dd>
      <?php if ($s['habitat']): ?><dt>Habitat</dt><dd><?= e($s['habitat']) ?></dd><?php endif; ?>
      <dt>Dilihat</dt><dd><?= number_format((int) $s['views'], 0, ',', '.') ?> kali</dd>
    </dl>
  </aside>
</main>

<section class="section">
  <h2 class="reveal">Penghuni lain yang mungkin kamu suka</h2>
  <div class="cards cards--3"><?php foreach ($related as $i => $r) partial('species_card', ['s' => $r, 'i' => $i]); ?></div>
</section>

<div class="section section--narrow"><?php partial('comments', ['comments' => $comments, 'post_to' => 'spesies/' . $s['slug'] . '/komentar']); ?></div>
