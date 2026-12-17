<a class="card reveal" href="<?= e(url('spesies/' . $s['slug'])) ?>">
  <?= art_block($s['icon'], (int) ($i ?? 0), 'card__art') ?>
  <div class="card__body">
    <span class="chip"><?= e($s['category']) ?></span>
    <h3><?= e($s['name']) ?></h3>
    <?php if (!empty($s['latin_name'])): ?><em class="card__latin"><?= e($s['latin_name']) ?></em><?php endif; ?>
    <p><?= e(str_limit($s['summary'], 95)) ?></p>
  </div>
</a>
