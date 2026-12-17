<main class="auth__box">
  <h1>AKAR <small>admin</small></h1>
  <?php foreach (flashes() as [$type, $msg]): ?><div class="flash flash--<?= e($type) ?>"><?= e($msg) ?></div><?php endforeach; ?>
  <form method="post" action="<?= e(url('admin/login')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <label>Nama pengguna <input type="text" name="username" maxlength="40" required autofocus autocomplete="username"></label>
    <label>Kata sandi <input type="password" name="password" maxlength="200" required autocomplete="current-password"></label>
    <button type="submit">Masuk</button>
  </form>
  <a class="auth__back" href="<?= e(url('')) ?>">← kembali ke situs</a>
</main>
