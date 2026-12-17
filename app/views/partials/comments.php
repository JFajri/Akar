<section class="comments" id="komentar">
  <h2>Komentar <span>(<?= count($comments) ?>)</span></h2>
  <?php foreach ($comments as $c): ?>
    <article class="comment">
      <header><strong><?= e($c['name']) ?></strong><time><?= e(id_date($c['created_at'])) ?></time></header>
      <?= paragraphs($c['body']) ?>
    </article>
  <?php endforeach; ?>
  <?php if (!$comments): ?><p class="muted">Belum ada komentar. Jadilah yang pertama berbagi pengamatanmu.</p><?php endif; ?>

  <form class="form" method="post" action="<?= e(url($post_to)) ?>">
    <?= csrf_field() ?>
    <div class="hp" aria-hidden="true"><label>Situs web <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <label class="form__row">Nama <input type="text" name="name" maxlength="60" required></label>
    <label class="form__row">Komentar <textarea name="body" rows="4" maxlength="1000" required data-count></textarea></label>
    <div class="form__foot"><small class="muted" data-counter>0 / 1000</small><button class="btn btn--primary" type="submit">Kirim komentar</button></div>
    <p class="muted form__note">Komentar ditinjau dulu sebelum tampil.</p>
  </form>
</section>
