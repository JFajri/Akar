<?php include __DIR__ . '/_layout_open.php'; ?>
  <div class="istep">Selesai</div>
  <h1>AKAR berhasil dipasang 🌿</h1>
  <div class="flash flash--ok">
    Akun admin <strong><?= e($admin_user) ?></strong> sudah aktif. File <code>install.php</code> ini
    telah <strong>dihapus otomatis</strong> demi keamanan dan tidak bisa dibuka lagi.
  </div>
  <p class="ilead">Simpan baik-baik nama pengguna dan kata sandi admin yang tadi Anda buat — keduanya tidak disimpan di tempat lain.</p>
  <div class="iactions">
    <a class="btn btn--primary btn--wide" href="./">Buka situs</a>
    <a class="btn btn--ghost btn--wide" href="admin/login">Masuk ke panel admin</a>
  </div>
  <p class="imuted">Jika suatu saat Anda melihat file <code>install.php</code> muncul lagi di server (misalnya karena mengunggah ulang), langsung hapus manual lewat File Manager hosting Anda — jangan dibuka.</p>
<?php include __DIR__ . '/_layout_close.php'; ?>
