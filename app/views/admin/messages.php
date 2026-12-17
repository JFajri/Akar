<h1>Pesan &amp; pelanggan</h1>
<?php if (!$rows): ?><p class="muted">Belum ada pesan.</p><?php endif; ?>
<?php foreach ($rows as $r): ?>
<article class="item<?= $r['is_read'] ? '' : ' item--pending' ?>">
  <header><b><?= e($r['name']) ?></b> &lt;<?= e($r['email']) ?>&gt; <span class="badge"><?= e($r['kind'] === 'newsletter' ? 'berlangganan' : 'kontak') ?></span> <small><?= e($r['created_at']) ?></small></header>
  <?php if ($r['message'] !== ''): ?><p><?= nl2br(e($r['message'])) ?></p><?php endif; ?>
  <div class="act">
    <?php if (!$r['is_read']): ?><form method="post" action="<?= e(url('admin/pesan/' . (int) $r['id'] . '/baca')) ?>"><?= csrf_field() ?><button class="link">Tandai dibaca</button></form><?php endif; ?>
    <form method="post" action="<?= e(url('admin/pesan/' . (int) $r['id'] . '/hapus')) ?>" data-confirm="Hapus pesan?"><?= csrf_field() ?><button class="link danger">Hapus</button></form>
  </div>
</article>
<?php endforeach; ?>
