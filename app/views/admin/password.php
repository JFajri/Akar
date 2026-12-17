<h1>Ganti kata sandi</h1>
<form method="post" action="<?= e(url('admin/sandi')) ?>" class="aform aform--sm" autocomplete="off">
  <?= csrf_field() ?>
  <label>Kata sandi saat ini <input type="password" name="current" required autocomplete="current-password"></label>
  <label>Kata sandi baru <small>(min. 12 karakter, huruf &amp; angka)</small> <input type="password" name="new" minlength="12" maxlength="200" required autocomplete="new-password"></label>
  <label>Ulangi kata sandi baru <input type="password" name="confirm" minlength="12" maxlength="200" required autocomplete="new-password"></label>
  <div class="head"><button class="btn" type="submit">Perbarui</button></div>
</form>
