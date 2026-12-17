<!DOCTYPE html>
<html lang="id"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title ?? 'Masuk') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,450&family=Inter:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('admin.css')) ?>">
</head><body class="auth">
<?= $content ?>
<script src="<?= e(asset('script.js')) ?>"></script>
</body></html>
