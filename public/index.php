<?php
declare(strict_types=1);
session_start();
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['old']);
function e(string $key, array $old): string {
    return htmlspecialchars((string)($old[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulir Pendaftaran Website UMKM</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
    <header class="hero">
      <img class="logo" src="assets/logo.jpg" alt="Logo">
      <div>
        <p class="eyebrow">PENDAFTARAN DIGITAL</p>
        <h1>Formulir Pendaftaran Website</h1>
        <p class="hero-copy">Ceritakan tentang usaha Anda. Lengkapi informasi berikut untuk memulai pembuatan website usaha.</p>
      </div>
    </header>

    <?php if ($errors): ?>
      <div class="notice error" role="alert">
        <?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form class="form-card" method="post" action="../api/register.php">
      <div class="form-heading">
        <h2>Informasi Usaha</h2>
        <p>Kolom bertanda <span class="required">*</span> wajib diisi.</p>
      </div>

      <label>Nama pemilik usaha <span class="required">*</span>
        <input name="owner_name" type="text" autocomplete="name" required maxlength="120" value="<?= e('owner_name', $old) ?>" placeholder="Masukkan nama pemilik usaha">
      </label>

      <label>Nama usaha / brand <span class="required">*</span>
        <input name="business_name" type="text" required maxlength="150" value="<?= e('business_name', $old) ?>" placeholder="Contoh: Kedai Kopi Kita">
      </label>

      <label>Jenis usaha <span class="required">*</span>
        <input name="business_type" type="text" required maxlength="120" value="<?= e('business_type', $old) ?>" placeholder="Contoh: Kuliner, fashion, jasa">
      </label>

      <label>Nomor telepon <span class="required">*</span>
        <input name="phone" type="tel" required maxlength="30" value="<?= e('phone', $old) ?>" placeholder="Contoh: 08xxxxxxxxxx">
      </label>

      <label>Email aktif
        <input name="email" type="email" maxlength="180" value="<?= e('email', $old) ?>" placeholder="nama@email.com">
      </label>

      <fieldset>
        <legend>Apakah sudah memiliki domain? <span class="required">*</span></legend>
        <label class="choice"><input type="radio" name="has_domain" value="Ya" required <?= e('has_domain', $old) === 'Ya' ? 'checked' : '' ?>> Ya</label>
        <label class="choice"><input type="radio" name="has_domain" value="Tidak" required <?= e('has_domain', $old) === 'Tidak' ? 'checked' : '' ?>> Tidak</label>
      </fieldset>

      <button type="submit">Kirim Pendaftaran <span aria-hidden="true">→</span></button>
      <p class="privacy">Informasi yang Anda kirim digunakan untuk proses pendaftaran website usaha.</p>
    </form>
    <footer>© <?= date('Y') ?> · Formulir Pendaftaran Website UMKM</footer>
  </main>
</body>
</html>
