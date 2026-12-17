<h1><?= $row['id'] ? 'Ubah spesies' : 'Spesies baru' ?></h1>
<?php if ($errors): ?><div class="flash flash--error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="<?= e(url('admin/spesies/simpan')) ?>" class="aform">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
  <label>Nama <input name="name" value="<?= e($row['name']) ?>" maxlength="120" required></label>
  <label>Nama latin <input name="latin_name" value="<?= e($row['latin_name']) ?>" maxlength="160"></label>
  <div class="grid2">
    <label>Kelompok <select name="kingdom"><?php foreach (['flora', 'fauna'] as $k): ?><option<?= $row['kingdom'] === $k ? ' selected' : '' ?>><?= $k ?></option><?php endforeach; ?></select></label>
    <label>Kategori <input name="category" value="<?= e($row['category']) ?>" maxlength="60" required placeholder="Pohon, Herbivora, Serangga…"></label>
  </div>
  <label>Habitat <input name="habitat" value="<?= e($row['habitat']) ?>" maxlength="120"></label>
  <label>Ringkasan (maks 255) <input name="summary" value="<?= e($row['summary']) ?>" maxlength="255" required></label>
  <label>Deskripsi <small>(pisahkan paragraf dengan baris kosong; HTML tidak diizinkan)</small> <textarea name="body" rows="9" maxlength="20000" required><?= e($row['body']) ?></textarea></label>
  <fieldset><legend>Ikon ilustrasi</legend><div class="icons">
    <?php foreach (icon_library() as $k => [$label]): ?>
      <label class="icon"><input type="radio" name="icon" value="<?= e($k) ?>"<?= $row['icon'] === $k ? ' checked' : '' ?>><span><?= icon_svg($k, 'icon__svg') ?><small><?= e($label) ?></small></span></label>
    <?php endforeach; ?></div></fieldset>
  <div class="grid2">
    <label>Status <select name="status"><?php foreach (['published' => 'Terbit', 'draft' => 'Draf'] as $v => $l): ?><option value="<?= $v ?>"<?= $row['status'] === $v ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
    <label class="check"><input type="checkbox" name="featured" value="1"<?= $row['featured'] ? ' checked' : '' ?>> Tampilkan di beranda (pilihan)</label>
  </div>
  <div class="head"><button class="btn" type="submit">Simpan</button><a href="<?= e(url('admin/spesies')) ?>">Batal</a></div>
</form>
