
<?php

function supabase_config(): array
{
    $secrets = is_file(__DIR__ . '/secrets.php')
        ? require __DIR__ . '/secrets.php'
        : [];
    $url = getenv('SUPABASE_URL');
    $key = getenv('SUPABASE_ANON_KEY');

    if ($key === false || $key === '') {
        $key = getenv('SUPABASE_PUBLISHABLE_KEY');
    }

    $config = [
        'url' => $url !== false && $url !== '' ? $url : ($secrets['url'] ?? ''),
        'key' => $key !== false && $key !== '' ? $key : ($secrets['key'] ?? ''),
    ];

    if ($config['url'] === '' || $config['key'] === '') {
        throw new RuntimeException('URL atau API Key kosong.');
    }

    return $config;
}

function supabase_insert(string $table, array $payload): array
{
    $config = supabase_config();

    if (!function_exists('curl_init')) {
        throw new RuntimeException('PHP cURL belum aktif.');
    }

    $url = rtrim($config['url'], '/')
        . '/rest/v1/'
        . rawurlencode($table);

    $headers = [
        'apikey: ' . $config['key'],
        'Content-Type: application/json',
        'Prefer: return=minimal',
    ];

    if (strpos($config['key'], 'sb_publishable_') !== 0) {
        $headers[] = 'Authorization: Bearer ' . $config['key'];
    }

    $curlOptions = [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        ),
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ];

    $caFile = getenv('CURL_CA_BUNDLE');
    if ($caFile === false || $caFile === '') {
        $caFile = ini_get('curl.cainfo');
    }
    if (($caFile === false || $caFile === '') && getenv('SSL_CERT_FILE') !== false) {
        $caFile = getenv('SSL_CERT_FILE');
    }
    if ($caFile !== false && $caFile !== '') {
        if (!is_readable($caFile)) {
            throw new RuntimeException('File sertifikat CA tidak dapat dibaca: ' . $caFile);
        }
        $curlOptions[CURLOPT_CAINFO] = $caFile;
    } elseif (defined('CURLSSLOPT_NATIVE_CA')) {
        $curlOptions[CURLOPT_SSL_OPTIONS] = CURLSSLOPT_NATIVE_CA;
    }

    $ch = curl_init($url);

    curl_setopt_array($ch, $curlOptions);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('cURL Error: ' . $curlError);
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        throw new RuntimeException(
            'Supabase HTTP ' . $httpCode . ': ' . $response
        );
    }

    if ($response === '') {
        return [];
    }

    $decoded = json_decode($response, true);
    if (!is_array($decoded)) {
        throw new RuntimeException('Respons Supabase tidak valid.');
    }

    return $decoded;
}
