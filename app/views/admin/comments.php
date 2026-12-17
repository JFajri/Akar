<h1>Komentar</h1>
<?php if (!$rows): ?><p class="muted">Belum ada komentar.</p><?php endif; ?>
<?php foreach ($rows as $r): ?>
<article class="item<?= $r['approved'] ? '' : ' item--pending' ?>">
  <header><b><?= e($r['name']) ?></b> pada <i><?= e($r['target_name']) ?></i> <small><?= e($r['created_at']) ?></small>
    <span class="badge badge--<?= $r['approved'] ? 'published' : 'draft' ?>"><?= $r['approved'] ? 'tampil' : 'menunggu' ?></span></header>
  <p><?= nl2br(e($r['body'])) ?></p>
  <div class="act">
    <?php if (!$r['approved']): ?><form method="post" action="<?= e(url('admin/komentar/' . (int) $r['id'] . '/setuju')) ?>"><?= csrf_field() ?><button class="link">Setujui</button></form><?php endif; ?>
    <form method="post" action="<?= e(url('admin/komentar/' . (int) $r['id'] . '/hapus')) ?>" data-confirm="Hapus komentar?"><?= csrf_field() ?><button class="link danger">Hapus</button></form>
  </div>
</article>
<?php endforeach; ?>
