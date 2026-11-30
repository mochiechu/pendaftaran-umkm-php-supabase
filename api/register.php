<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../public/index.php');
    exit;
}

function input(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

$name = input('owner_name');
$business = input('business_name');
$type = input('business_type');
$phone = input('phone');
$email = input('email');
$has_domain = input('has_domain');

$errors = [];
if ($name === '') $errors[] = 'Nama pemilik usaha wajib diisi.';
if ($business === '') $errors[] = 'Nama usaha wajib diisi.';
if ($type === '') $errors[] = 'Jenis usaha wajib diisi.';
if ($phone === '') $errors[] = 'Nomor telepon wajib diisi.';
if ($has_domain !== 'Ya' && $has_domain !== 'Tidak') $errors[] = 'Pilih kepemilikan domain.';
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old'] = $_POST;
    header('Location: ../public/index.php?status=invalid');
    exit;
}

try {
    $payload = [
        'owner_name' => $name,
        'business_name' => $business,
        'business_type' => $type,
        'phone' => $phone,
        'email' => $email !== '' ? $email : null,
        'has_domain' => $has_domain,
    ];

    supabase_insert('umkm_registrations', $payload);
    header('Location: ../public/success.php');
    exit;
} catch (Throwable $e) {
    error_log('Gagal mengirim pendaftaran UMKM ke Supabase: ' . $e->getMessage());
    $_SESSION['form_errors'] = [
        'Pendaftaran belum berhasil dikirim. Silakan coba kembali beberapa saat lagi.'
    ];
    $_SESSION['old'] = $_POST;

    header('Location: ../public/index.php?status=error');
    exit;
}
