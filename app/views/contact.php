<section class="banner banner--sm" id="top">
  <div class="banner__art art art--onDark" aria-hidden="true"><div class="art__blob art__blob--a"></div><div class="art__blob art__blob--b"></div><?= icon_svg('bluebell') ?></div>
  <div class="banner__content">
    <p class="hero__eyebrow">hubungi kami</p>
    <h1 class="banner__title">Kontak</h1>
    <p class="hero__desc">Punya temuan, koreksi, atau cerita dari hutan? Tulis di sini.</p>
  </div>
  <div class="banner__leaves" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
</section>
<main class="section section--narrow">
  <form class="form" method="post" action="<?= e(url('kontak')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="kind" value="contact">
    <div class="hp" aria-hidden="true"><label>Situs web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <label class="form__row">Nama <input type="text" name="name" maxlength="80" required></label>
    <label class="form__row">Email <input type="email" name="email" maxlength="150" required></label>
    <label class="form__row">Pesan <textarea name="message" rows="6" maxlength="2000" required data-count></textarea></label>
    <div class="form__foot"><small class="muted" data-counter>0 / 2000</small><button class="btn btn--primary" type="submit">Kirim pesan</button></div>
  </form>
</main>
