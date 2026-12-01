<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pendaftaran Berhasil — SEH</title>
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
        <h1>Terima kasih!</h1>
        <p class="hero-copy">Informasi pendaftaran usaha Anda sudah berhasil dikirim.</p>
      </header>

      <section class="result-card" aria-labelledby="result-title">
        <div class="result-icon" aria-hidden="true">✓</div>
        <h2 id="result-title">Pendaftaran berhasil</h2>
        <p>Data Anda sudah tersimpan. Tim kami akan menghubungi Anda melalui nomor telepon atau email yang dicantumkan.</p>
        <a class="back-link" href="index.php">Kembali ke formulir</a>
      </section>
    </div>
    <footer>© <?= date('Y') ?> · Supporter Entrepreneur Hub</footer>
  </main>
</body>
</html>
