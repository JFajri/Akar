<section class="banner">
  <div class="banner__art art art--onDark" aria-hidden="true"><div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div><?= icon_svg('leaves') ?></div>
  <div class="banner__content">
    <p class="hero__eyebrow">kode <?= (int) $code ?></p>
    <h1 class="banner__title"><?= e($title) ?></h1>
    <p class="hero__desc"><?= e($message ?: 'Sepertinya jalur ini belum pernah dilalui siapa pun.') ?></p>
    <p class="hero__actions"><a class="btn btn--primary" href="<?= e(url('')) ?>">Kembali ke beranda</a></p>
  </div>
</section>
