<h1><?= $row['id'] ? 'Ubah artikel' : 'Artikel baru' ?></h1>
<?php if ($errors): ?><div class="flash flash--error"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
<form method="post" action="<?= e(url('admin/jurnal/simpan')) ?>" class="aform">
  <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
  <label>Judul <input name="title" value="<?= e($row['title']) ?>" maxlength="160" required></label>
  <label>Kutipan singkat (maks 300) <input name="excerpt" value="<?= e($row['excerpt']) ?>" maxlength="300" required></label>
  <label>Isi <small>(pisahkan paragraf dengan baris kosong; HTML tidak diizinkan)</small> <textarea name="body" rows="14" maxlength="60000" required><?= e($row['body']) ?></textarea></label>
  <fieldset><legend>Ikon ilustrasi</legend><div class="icons">
    <?php foreach (icon_library() as $k => [$label]): ?>
      <label class="icon"><input type="radio" name="icon" value="<?= e($k) ?>"<?= $row['icon'] === $k ? ' checked' : '' ?>><span><?= icon_svg($k, 'icon__svg') ?><small><?= e($label) ?></small></span></label>
    <?php endforeach; ?></div></fieldset>
  <div class="grid2">
    <label>Status <select name="status"><?php foreach (['published' => 'Terbit', 'draft' => 'Draf'] as $v => $l): ?><option value="<?= $v ?>"<?= $row['status'] === $v ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
    <label>Tanggal terbit <input type="datetime-local" name="published_at" value="<?= e(date('Y-m-d\TH:i', strtotime($row['published_at']))) ?>"></label>
  </div>
  <div class="head"><button class="btn" type="submit">Simpan</button><a href="<?= e(url('admin/jurnal')) ?>">Batal</a></div>
</form>
