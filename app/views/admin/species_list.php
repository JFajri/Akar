<div class="head"><h1>Spesies</h1><a class="btn" href="<?= e(url('admin/spesies/baru')) ?>">+ Tambah</a></div>
<table class="tbl"><thead><tr><th>Nama</th><th>Kelompok</th><th>Kategori</th><th>Status</th><th>Dilihat</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['name']) ?><?= $r['featured'] ? ' ★' : '' ?></td><td><?= e($r['kingdom']) ?></td><td><?= e($r['category']) ?></td>
<td><span class="badge badge--<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td><td><?= (int) $r['views'] ?></td>
<td class="act"><a href="<?= e(url('admin/spesies/' . (int) $r['id'] . '/edit')) ?>">Ubah</a>
<form method="post" action="<?= e(url('admin/spesies/' . (int) $r['id'] . '/hapus')) ?>" data-confirm="Hapus spesies ini beserta komentarnya?"><?= csrf_field() ?><button class="link danger">Hapus</button></form></td></tr>
<?php endforeach; ?></tbody></table>
