<?php include __DIR__ . '/_layout_open.php'; ?>
  <div class="istep">Langkah 2 dari 3 — Database &amp; Akun Admin</div>
  <h1>Hubungkan database &amp; buat akun admin</h1>
  <p class="ilead">Sebelum ini, buat <strong>database MySQL/MariaDB kosong</strong> beserta penggunanya lewat panel hosting Anda (biasanya menu "MySQL Databases" di cPanel). Salin nama host, nama database, nama pengguna, dan kata sandinya ke bawah ini.</p>

  <?php if ($errors): ?>
    <div class="flash flash--error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div>
  <?php endif; ?>

  <form method="post" action="install.php" class="iform" autocomplete="off">
    <?= csrf_field() ?>
    <input type="hidden" name="step" value="pasang">

    <fieldset>
      <legend>Database</legend>
      <label>Host database <input name="db_host" value="<?= e($old['db_host'] ?? 'localhost') ?>" placeholder="localhost" required></label>
      <div class="igrid">
        <label>Port <input name="db_port" value="<?= e($old['db_port'] ?? '3306') ?>" placeholder="3306" required></label>
        <label>Nama database <input name="db_name" value="<?= e($old['db_name'] ?? '') ?>" placeholder="akar" required></label>
      </div>
      <div class="igrid">
        <label>Nama pengguna database <input name="db_user" value="<?= e($old['db_user'] ?? '') ?>" required></label>
        <label>Kata sandi database <input type="password" name="db_pass" required></label>
      </div>
    </fieldset>

    <fieldset>
      <legend>Situs &amp; akun admin</legend>
      <label>Nama situs <input name="site_name" value="<?= e($old['site_name'] ?? 'AKAR') ?>" maxlength="60"></label>
      <div class="igrid">
        <label>Nama pengguna admin <input name="admin_user" value="<?= e($old['admin_user'] ?? '') ?>" placeholder="admin" required></label>
        <label>Kata sandi admin <small>(min. 12 karakter, huruf &amp; angka)</small> <input type="password" name="admin_pass" minlength="12" required></label>
      </div>
      <label>Ulangi kata sandi admin <input type="password" name="admin_pass_confirm" minlength="12" required></label>
    </fieldset>

    <button class="btn btn--primary btn--wide" type="submit">Pasang sekarang</button>
    <p class="imuted">Proses ini akan membuat tabel-tabel yang dibutuhkan di database Anda dan membuat akun admin pertama. File installer ini akan terhapus otomatis setelah berhasil.</p>
  </form>
<?php include __DIR__ . '/_layout_close.php'; ?>
