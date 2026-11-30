<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pendaftaran Berhasil</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
    <header class="hero">
      <img class="logo" src="assets/logo.jpg" alt="Logo">
      <div>
        <p class="eyebrow">PENDAFTARAN DIGITAL</p>
        <h1>Terima kasih!</h1>
        <p class="hero-copy">Informasi pendaftaran usaha Anda sudah berhasil dikirim.</p>
      </div>
    </header>

    <section class="result-card" aria-labelledby="result-title">
      <div class="result-icon" aria-hidden="true">✓</div>
      <h2 id="result-title">Pendaftaran berhasil</h2>
      <p>Data Anda sudah tersimpan. Tim kami akan menghubungi Anda melalui nomor telepon atau email yang dicantumkan.</p>
      <a class="back-link" href="index.php">Kembali ke formulir</a>
    </section>

    <footer>© <?= date('Y') ?> · Formulir Pendaftaran Website UMKM</footer>
  </main>
</body>
</html>
