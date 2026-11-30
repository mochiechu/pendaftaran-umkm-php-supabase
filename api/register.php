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

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

// Kolom jebakan untuk bot: manusia tidak melihat dan tidak mengisinya.
if (input('website') !== '') {
    header('Location: ../public/success.php');
    exit;
}

$name = input('owner_name');
$business = input('business_name');
$type = input('business_type');
$phone = input('phone');
$email = input('email');
$has_domain = input('has_domain');
$domain_name = input('domain_name');

// Batas panjang disamakan dengan atribut maxlength di formulir.
$required_text = [
    'owner_name'    => [$name, 120],
    'business_name' => [$business, 150],
    'business_type' => [$type, 120],
];

$errors = [];
foreach ($required_text as $field => [$value, $max]) {
    if ($value === '') {
        $errors[$field] = 'Pertanyaan ini wajib diisi.';
    } elseif (text_length($value) > $max) {
        $errors[$field] = 'Maksimal ' . $max . ' karakter.';
    }
}

if (!preg_match('/^\+?[0-9\s\-()]{8,20}$/', $phone)) {
    $errors['phone'] = 'Masukkan nomor telepon yang valid.';
}

if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || text_length($email) > 180)) {
    $errors['email'] = 'Format email tidak valid.';
}

if ($has_domain !== 'Ya' && $has_domain !== 'Tidak') {
    $errors['has_domain'] = 'Pertanyaan ini wajib diisi.';
} elseif ($has_domain === 'Ya' && $domain_name === '') {
    $errors['domain_name'] = 'Nama domain wajib diisi jika Anda menjawab Ya.';
} elseif ($has_domain === 'Ya' && text_length($domain_name) > 253) {
    $errors['domain_name'] = 'Nama domain maksimal 253 karakter.';
}

if ($errors) {
    $_SESSION['field_errors'] = $errors;
    $_SESSION['form_errors'] = ['Periksa kembali isian yang ditandai.'];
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
        'domain_name' => $has_domain === 'Ya' ? $domain_name : null,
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
