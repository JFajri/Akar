<?php $allOk = !in_array(false, $checks, true); ?>
<?php include __DIR__ . '/_layout_open.php'; ?>
  <div class="istep">Langkah 1 dari 3 — Periksa Server</div>
  <h1>Memeriksa kesiapan server</h1>
  <p class="ilead">Kami memastikan dulu server hosting Anda mendukung AKAR sebelum melangkah lebih jauh.</p>

  <ul class="ichecks">
    <?php foreach ($checks as $label => $ok): ?>
      <li class="<?= $ok ? 'ok' : 'bad' ?>">
        <span class="idot" aria-hidden="true"><?= $ok ? '✓' : '✕' ?></span>
        <?= e($label) ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php if ($allOk): ?>
    <form method="post" action="install.php">
      <?= csrf_field() ?>
      <input type="hidden" name="step" value="form">
      <button class="btn btn--primary btn--wide" type="submit">Lanjutkan →</button>
    </form>
  <?php else: ?>
    <div class="flash flash--error">Beberapa syarat belum terpenuhi. Perbaiki dulu bagian yang bertanda ✕ (biasanya hubungi penyedia hosting Anda untuk mengaktifkan ekstensi PHP atau mengubah izin folder), lalu muat ulang halaman ini.</div>
    <a class="btn btn--ghost btn--wide" href="install.php">Muat ulang halaman</a>
  <?php endif; ?>
<?php include __DIR__ . '/_layout_close.php'; ?>
