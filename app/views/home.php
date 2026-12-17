<section class="hero" id="top">
  <canvas id="heroCanvas"></canvas>
  <div class="hero__vignette"></div>
  <div class="hero__content">
    <p class="hero__eyebrow reveal">sebuah ekosistem yang hidup</p>
    <h1 class="hero__title">
      <span class="reveal-line"><span>Setiap benih menyimpan</span></span>
      <span class="reveal-line"><span>hutan yang <em>utuh</em>.</span></span>
    </h1>
    <p class="hero__desc reveal">AKAR mengajak kamu menyusuri kanopi, semak, dan lantai hutan, mengenal tumbuhan yang menopang kehidupan dan satwa yang menjaga keseimbangannya.</p>
    <div class="hero__actions reveal">
      <a href="<?= e(url('flora')) ?>" class="btn btn--primary">Jelajahi flora</a>
      <a href="<?= e(url('fauna')) ?>" class="btn btn--ghost">Temui fauna</a>
    </div>
  </div>
  <div class="hero__scroll"><span>gulir</span><div class="hero__scroll-line"><i></i></div></div>
</section>

<main>
  <section class="stats">
    <?php foreach ($stats as $label => $n): ?>
      <div class="stat reveal"><strong data-count="<?= (int) $n ?>">0</strong><span><?= e($label) ?></span></div>
    <?php endforeach; ?>
  </section>

  <section class="section">
    <p class="section-tag reveal">Pilihan — 01</p>
    <h2 class="reveal">Spesies pilihan minggu ini</h2>
    <div class="cards">
      <?php foreach ($featured as $i => $s) partial('species_card', ['s' => $s, 'i' => $i]); ?>
    </div>
  </section>

  <section class="section split">
    <div>
      <p class="section-tag reveal">Terpopuler — 02</p>
      <h2 class="reveal">Paling banyak dikunjungi</h2>
      <ol class="rank">
        <?php foreach ($popular as $i => $p): ?>
          <li class="reveal"><a href="<?= e(url('spesies/' . $p['slug'])) ?>"><b><?= $i + 1 ?></b><span><?= e($p['name']) ?></span><small><?= e(ucfirst($p['kingdom'])) ?> · <?= number_format((int) $p['views'], 0, ',', '.') ?> dilihat</small></a></li>
        <?php endforeach; ?>
      </ol>
    </div>
    <div class="dice reveal">
      <?= art_block('paw', 0, 'dice__art') ?>
      <h3>Belum tahu mau mulai dari mana?</h3>
      <p>Biarkan hutan yang memilihkan satu penghuni untukmu.</p>
      <a class="btn btn--primary" href="<?= e(url('acak')) ?>">Kejutkan aku</a>
    </div>
  </section>

  <section class="section">
    <p class="section-tag reveal">Jurnal — 03</p>
    <h2 class="reveal">Cerita terbaru dari dalam hutan</h2>
    <div class="cards cards--3">
      <?php foreach ($articles as $i => $a): ?>
        <a class="card reveal" href="<?= e(url('jurnal/' . $a['slug'])) ?>">
          <?= art_block($a['icon'], $i + 1, 'card__art') ?>
          <div class="card__body"><span class="chip"><?= e(id_date($a['published_at'])) ?></span><h3><?= e($a['title']) ?></h3><p><?= e(str_limit($a['excerpt'], 110)) ?></p></div>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="practice" id="lapisan">
    <p class="section-tag reveal center">Struktur — 04</p>
    <h2 class="reveal center">Tiga lapisan yang membentuk satu hutan</h2>
    <div class="practice__grid">
      <article class="practice__item reveal"><div class="practice__icon"><svg viewBox="0 0 48 48" fill="none"><path d="M24 6c8 6 14 13 14 21a14 14 0 0 1-28 0c0-8 6-15 14-21Z" stroke="currentColor" stroke-width="1.4"/></svg></div><h3>Kanopi</h3><p>Lapisan tajuk tertinggi yang menangkap sinar matahari dan menjadi rumah burung serta serangga terbang.</p></article>
      <article class="practice__item reveal"><div class="practice__icon"><svg viewBox="0 0 48 48" fill="none"><path d="M10 38c8-16 20-16 28-28" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><circle cx="34" cy="12" r="3" stroke="currentColor" stroke-width="1.4"/></svg></div><h3>Semak Belukar</h3><p>Lapisan tengah yang rimbun, tempat rusa, tupai, dan kupu-kupu mencari makan serta berlindung.</p></article>
      <article class="practice__item reveal"><div class="practice__icon"><svg viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="15" stroke="currentColor" stroke-width="1.4"/><path d="M24 14v10l7 5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div><h3>Lantai Hutan</h3><p>Tanah lembap penuh jamur dan lumut, tempat akar bertukar nutrisi dan kehidupan baru dimulai.</p></article>
    </div>
  </section>

  <section class="contact" id="kabar">
    <div class="contact__inner">
      <p class="section-tag reveal">Ikuti — 05</p>
      <h2 class="reveal">Dapatkan kabar kecil dari dalam hutan</h2>
      <p class="reveal contact__desc">Tinggalkan emailmu untuk menerima cerita singkat tentang tumbuhan dan satwa yang baru kami tambahkan.</p>
      <form class="contact__form" method="post" action="<?= e(url('kontak')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="kind" value="newsletter">
        <div class="hp" aria-hidden="true"><label>Situs web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="field"><input type="text" id="name" name="name" required maxlength="80" placeholder=" "><label for="name">Nama kamu</label></div>
        <div class="field"><input type="email" id="email" name="email" required maxlength="150" placeholder=" "><label for="email">Alamat email</label></div>
        <button type="submit" class="btn btn--primary btn--wide"><span class="btn__label">Ikuti kabar hutan</span><span class="btn__check">✓ Terkirim</span></button>
      </form>
    </div>
  </section>
</main>
