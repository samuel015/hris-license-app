<?php
$baseDir = dirname(__DIR__);
$privatePath = $baseDir . '/tools/SELLER_PRIVATE_KEY_DO_NOT_COMMIT.pem';
$publicPath = $baseDir . '/config/license_public.pem';

if (!extension_loaded('openssl')) {
    fwrite(STDERR, "OpenSSL extension is required.\n");
    exit(1);
}

$config = [
    'private_key_bits' => 2048,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
];
$key = openssl_pkey_new($config);
if ($key === false) {
    fwrite(STDERR, "Failed to generate key pair.\n");
    exit(1);
}

openssl_pkey_export($key, $privateKey);
$details = openssl_pkey_get_details($key);
$publicKey = $details['key'] ?? null;
if (!$publicKey) {
    fwrite(STDERR, "Failed to extract public key.\n");
    exit(1);
}

if (!is_dir(dirname($privatePath))) {
    mkdir(dirname($privatePath), 0777, true);
}
file_put_contents($privatePath, $privateKey);
file_put_contents($publicPath, $publicKey);

echo "Private key saved to: {$privatePath}\n";
echo "Public key saved to:  {$publicPath}\n";
echo "IMPORTANT: never commit the private key to GitHub.\n";
