<?php if ($pg['pages'] > 1): $base = $pager_base; ?>
<nav class="pager" aria-label="Halaman">
  <?php if ($pg['page'] > 1): ?><a href="<?= e($base . qs(['hal' => $pg['page'] - 1])) ?>" rel="prev">← Sebelumnya</a><?php endif; ?>
  <?php for ($p = 1; $p <= $pg['pages']; $p++): ?>
    <a href="<?= e($base . qs(['hal' => $p])) ?>"<?= $p === $pg['page'] ? ' class="is-current" aria-current="page"' : '' ?>><?= $p ?></a>
  <?php endfor; ?>
  <?php if ($pg['page'] < $pg['pages']): ?><a href="<?= e($base . qs(['hal' => $pg['page'] + 1])) ?>" rel="next">Berikutnya →</a><?php endif; ?>
</nav>
<?php endif; ?>
