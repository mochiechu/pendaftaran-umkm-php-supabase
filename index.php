<?php
declare(strict_types=1);
session_start();
$errors = $_SESSION['form_errors'] ?? [];
$field_errors = $_SESSION['field_errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['field_errors'], $_SESSION['old']);

function e(string $key, array $old): string {
    return htmlspecialchars((string)($old[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}

function field_class(array $field_errors, string $name): string {
    return isset($field_errors[$name]) ? 'field invalid' : 'field';
}

function field_error(array $field_errors, string $name, string $default): string {
    return htmlspecialchars((string)($field_errors[$name] ?? $default), ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulir Pendaftaran Website — SEH</title>
  <link rel="icon" href="public/assets/logo.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="public/style.css">
</head>
<body>
  <main class="page">
    <div class="card">
      <header class="hero">
        <img class="logo" src="public/assets/logo.jpg" alt="Logo Supporter Entrepreneur Hub">
        <p class="eyebrow">Supporter Entrepreneur Hub</p>
        <h1>Formulir Pendaftaran Website</h1>
        <p class="hero-copy">Isi data usahamu, tim kami akan menghubungi untuk langkah berikutnya.</p>
        <p class="req-note"><span class="required">*</span> Wajib diisi</p>
      </header>

      <form id="form" class="form-card" method="post" action="api/register.php" novalidate>
        <?php if ($errors): ?>
          <div class="notice error" role="alert">
            <?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div class="hp" aria-hidden="true">
          <label>Jangan diisi <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="<?= field_class($field_errors, 'owner_name') ?>">
          <label for="owner_name">Nama pemilik usaha <span class="required">*</span></label>
          <input id="owner_name" name="owner_name" type="text" autocomplete="name" required maxlength="120" value="<?= e('owner_name', $old) ?>" placeholder="Jawaban Anda">
          <small class="err"><?= field_error($field_errors, 'owner_name', 'Pertanyaan ini wajib diisi.') ?></small>
        </div>

        <div class="<?= field_class($field_errors, 'business_name') ?>">
          <label for="business_name">Nama usaha / brand <span class="required">*</span></label>
          <input id="business_name" name="business_name" type="text" required maxlength="150" value="<?= e('business_name', $old) ?>" placeholder="Jawaban Anda">
          <small class="err"><?= field_error($field_errors, 'business_name', 'Pertanyaan ini wajib diisi.') ?></small>
        </div>

        <div class="<?= field_class($field_errors, 'business_type') ?>">
          <label for="business_type">Jenis usaha <span class="required">*</span></label>
          <input id="business_type" name="business_type" type="text" required maxlength="120" value="<?= e('business_type', $old) ?>" placeholder="Jawaban Anda">
          <small class="err"><?= field_error($field_errors, 'business_type', 'Pertanyaan ini wajib diisi.') ?></small>
        </div>

        <div class="<?= field_class($field_errors, 'phone') ?>">
          <label for="phone">Nomor telepon <span class="required">*</span></label>
          <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required maxlength="20" value="<?= e('phone', $old) ?>" placeholder="Jawaban Anda">
          <small class="err"><?= field_error($field_errors, 'phone', 'Masukkan nomor telepon yang valid.') ?></small>
        </div>

        <div class="<?= field_class($field_errors, 'email') ?>">
          <label for="email">Email aktif</label>
          <input id="email" name="email" type="email" autocomplete="email" maxlength="180" value="<?= e('email', $old) ?>" placeholder="Jawaban Anda">
          <small class="err"><?= field_error($field_errors, 'email', 'Format email tidak valid.') ?></small>
        </div>

        <div class="<?= field_class($field_errors, 'has_domain') ?>">
          <span class="label">Apakah sudah memiliki domain? <span class="required">*</span></span>
          <div class="radios" role="radiogroup">
            <label class="radio"><input type="radio" name="has_domain" value="Ya" <?= e('has_domain', $old) === 'Ya' ? 'checked' : '' ?>><i></i>Ya</label>
            <label class="radio"><input type="radio" name="has_domain" value="Tidak" <?= e('has_domain', $old) === 'Tidak' ? 'checked' : '' ?>><i></i>Tidak</label>
          </div>
          <small class="err"><?= field_error($field_errors, 'has_domain', 'Pertanyaan ini wajib diisi.') ?></small>
        </div>

        <div class="<?= field_class($field_errors, 'domain_name') ?>" id="domain-name-field" <?= e('has_domain', $old) === 'Ya' ? '' : 'hidden' ?>>
          <label for="domain_name">Apa nama domain yang Anda miliki? <span class="required">*</span></label>
          <input id="domain_name" name="domain_name" type="text" maxlength="253" placeholder="Contoh: usahaku.com" value="<?= e('domain_name', $old) ?>" <?= e('has_domain', $old) === 'Ya' ? 'required' : 'disabled' ?>>
          <small class="err"><?= field_error($field_errors, 'domain_name', 'Nama domain wajib diisi jika Anda menjawab Ya.') ?></small>
        </div>

        <div class="actions">
          <button type="submit" id="btn">Kirim Pendaftaran</button>
          <a class="reset-link" href="index.php">Kosongkan formulir</a>
        </div>
        <p class="privacy">Informasi yang Anda kirim digunakan untuk proses pendaftaran website usaha.</p>
      </form>
    </div>
    <footer>© <?= date('Y') ?> · Supporter Entrepreneur Hub</footer>
  </main>
  <script src="public/assets/app.js"></script>
</body>
</html>
