<h1>Ringkasan</h1>
<div class="tiles">
  <div class="tile"><b><?= $c['species'] ?></b><span>Spesies</span></div>
  <div class="tile"><b><?= $c['articles'] ?></b><span>Artikel</span></div>
  <div class="tile<?= $c['pending'] ? ' tile--alert' : '' ?>"><b><?= $c['pending'] ?></b><span>Komentar menunggu</span></div>
  <div class="tile<?= $c['unread'] ? ' tile--alert' : '' ?>"><b><?= $c['unread'] ?></b><span>Pesan belum dibaca</span></div>
  <div class="tile"><b><?= $c['subs'] ?></b><span>Pelanggan kabar</span></div>
  <div class="tile"><b><?= number_format($c['views'], 0, ',', '.') ?></b><span>Total tayang</span></div>
</div>
<div class="two">
  <section class="panel"><h2>Spesies terpopuler</h2>
    <?php foreach ($top as $t): ?><div class="bar"><span><?= e($t['name']) ?></span><meter min="0" max="<?= (int) $maxviews ?>" value="<?= (int) $t['views'] ?>"></meter><em><?= (int) $t['views'] ?></em></div><?php endforeach; ?>
  </section>
  <section class="panel"><h2>Aktivitas terakhir</h2>
    <ul class="log"><?php foreach ($log as $l): ?><li><b><?= e($l['action']) ?></b> <?= e($l['detail']) ?><small><?= e($l['username'] ?? 'sistem') ?> · <?= e($l['created_at']) ?></small></li><?php endforeach; ?></ul>
  </section>
</div>
