<?php
require dirname(__DIR__) . '/app/Core/helpers.php';
require dirname(__DIR__) . '/app/Core/LicenseManager.php';

$options = getopt('', [
    'private:',
    'customer:',
    'license:',
    'product::',
    'hosts::',
    'request-codes::',
    'days::',
    'expires::',
    'output::',
]);

$privatePath = $options['private'] ?? '';
$customer = $options['customer'] ?? '';
$licenseKey = $options['license'] ?? '';
$product = $options['product'] ?? 'HRIS Premium';
$hosts = isset($options['hosts']) ? array_values(array_filter(array_map('trim', explode(',', (string) $options['hosts'])))) : [];
$requestCodes = isset($options['request-codes']) ? array_values(array_filter(array_map('trim', explode(',', (string) $options['request-codes'])))) : [];
$output = $options['output'] ?? ('license-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($customer ?: 'client')) . '.json');

if ($privatePath === '' || !is_file($privatePath)) {
    fwrite(STDERR, "Missing --private=/path/private.pem\n");
    exit(1);
}
if ($customer === '' || $licenseKey === '') {
    fwrite(STDERR, "Missing --customer or --license parameter.\n");
    exit(1);
}

$expiresAt = '';
if (!empty($options['expires'])) {
    $expiresAt = (string) $options['expires'];
} elseif (!empty($options['days'])) {
    $expiresAt = date('Y-m-d', strtotime('+' . (int) $options['days'] . ' days'));
}

$payload = [
    'customer_name' => $customer,
    'license_key' => $licenseKey,
    'product' => $product,
    'issued_at' => date('Y-m-d'),
    'expires_at' => $expiresAt,
    'allowed_hosts' => $hosts,
    'request_codes' => $requestCodes,
];

$privateKey = file_get_contents($privatePath);
$canonical = LicenseManager::canonicalJson($payload);
$signature = '';
if (!openssl_sign($canonical, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
    fwrite(STDERR, "Failed to sign license.\n");
    exit(1);
}

$data = [
    'payload' => $payload,
    'signature' => base64_encode($signature),
];

file_put_contents($output, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "License written to {$output}\n";
