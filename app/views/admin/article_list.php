<div class="head"><h1>Jurnal</h1><a class="btn" href="<?= e(url('admin/jurnal/baru')) ?>">+ Tulis</a></div>
<table class="tbl"><thead><tr><th>Judul</th><th>Terbit</th><th>Status</th><th>Dibaca</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['title']) ?></td><td><?= e(id_date($r['published_at'])) ?></td><td><span class="badge badge--<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td><td><?= (int) $r['views'] ?></td>
<td class="act"><a href="<?= e(url('admin/jurnal/' . (int) $r['id'] . '/edit')) ?>">Ubah</a>
<form method="post" action="<?= e(url('admin/jurnal/' . (int) $r['id'] . '/hapus')) ?>" data-confirm="Hapus artikel ini?"><?= csrf_field() ?><button class="link danger">Hapus</button></form></td></tr>
<?php endforeach; ?></tbody></table>
