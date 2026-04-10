<?php
class LicenseManager
{
    private static $initialized = false;
    private static $statusCache = null;

    public static function boot()
    {
        if (self::$initialized) {
            return;
        }
        self::$initialized = true;
        self::ensureStorage();
    }

    public static function ensureStorage()
    {
        $dir = self::licenseDirectory();
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
    }

    public static function licenseDirectory()
    {
        return storage_path('license');
    }

    public static function licensePath()
    {
        $custom = trim((string) env('LICENSE_FILE', ''));
        if ($custom !== '') {
            if (preg_match('~^(?:[A-Za-z]:[\\/]|\\\\|/)~', $custom)) {
                return $custom;
            }
            return base_path($custom);
        }
        return self::licenseDirectory() . '/license.json';
    }

    public static function publicKeyPath()
    {
        $custom = trim((string) env('LICENSE_PUBLIC_KEY_PATH', 'config/license_public.pem'));
        if (preg_match('~^(?:[A-Za-z]:[\\/]|\\\\|/)~', $custom)) {
            return $custom;
        }
        return base_path($custom);
    }

    public static function requestCode()
    {
        $parts = [
            self::currentHost(),
            self::appBasePath(),
            PHP_OS_FAMILY,
            trim((string) ($_SERVER['SERVER_SOFTWARE'] ?? 'unknown')),
        ];
        return strtoupper(substr(hash('sha256', implode('|', $parts)), 0, 24));
    }

    public static function currentHost()
    {
        $host = (string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? 'localhost');
        $host = strtolower(trim($host));
        $host = preg_replace('/:\d+$/', '', $host);
        return $host !== '' ? $host : 'localhost';
    }

    public static function appBasePath()
    {
        return app_base_url_path() ?: '/';
    }

    public static function currentStatus($forceRefresh = false)
    {
        if (!$forceRefresh && is_array(self::$statusCache)) {
            return self::$statusCache;
        }

        self::boot();

        if (!extension_loaded('openssl')) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'openssl_missing',
                'message' => 'Ekstensi OpenSSL wajib aktif untuk verifikasi lisensi.',
            ];
        }

        $publicKeyPath = self::publicKeyPath();
        if (!is_file($publicKeyPath)) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'public_key_missing',
                'message' => 'Public key lisensi belum tersedia. Jalankan tools/generate_license_keys.php lebih dulu.',
            ];
        }

        $licensePath = self::licensePath();
        if (!is_file($licensePath)) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'license_missing',
                'message' => 'Lisensi belum diaktifkan. Silakan tempel file lisensi yang sudah ditandatangani.',
            ];
        }

        $raw = @file_get_contents($licensePath);
        if (!is_string($raw) || trim($raw) === '') {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'license_empty',
                'message' => 'File lisensi kosong atau tidak bisa dibaca.',
            ];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded['payload'], $decoded['signature']) || !is_array($decoded['payload'])) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'license_invalid_format',
                'message' => 'Format file lisensi tidak valid.',
            ];
        }

        $payload = $decoded['payload'];
        $signature = base64_decode((string) $decoded['signature'], true);
        if ($signature === false) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'signature_invalid',
                'message' => 'Signature lisensi tidak valid.',
            ];
        }

        $canonicalPayload = self::canonicalJson($payload);
        $publicKey = @file_get_contents($publicKeyPath);
        $verified = is_string($publicKey) ? openssl_verify($canonicalPayload, $signature, $publicKey, OPENSSL_ALGO_SHA256) : 0;
        if ($verified !== 1) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'signature_verify_failed',
                'message' => 'Verifikasi signature lisensi gagal.',
            ];
        }

        $expiry = trim((string) ($payload['expires_at'] ?? ''));
        if ($expiry !== '') {
            $expiryTs = strtotime($expiry . ' 23:59:59');
            if ($expiryTs !== false && $expiryTs < time()) {
                return self::$statusCache = [
                    'valid' => false,
                    'code' => 'license_expired',
                    'message' => 'Lisensi sudah kedaluwarsa pada ' . date('d M Y', $expiryTs) . '.',
                    'payload' => $payload,
                ];
            }
        }

        $allowedHosts = array_values(array_filter(array_map('strtolower', (array) ($payload['allowed_hosts'] ?? []))));
        $currentHost = self::currentHost();
        if ($allowedHosts && !in_array($currentHost, $allowedHosts, true)) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'host_not_allowed',
                'message' => 'Host ini tidak terdaftar di lisensi. Host aktif: ' . $currentHost,
                'payload' => $payload,
            ];
        }

        $allowedRequestCodes = array_values(array_filter((array) ($payload['request_codes'] ?? [])));
        $requestCode = self::requestCode();
        if ($allowedRequestCodes && !in_array($requestCode, $allowedRequestCodes, true)) {
            return self::$statusCache = [
                'valid' => false,
                'code' => 'request_code_not_allowed',
                'message' => 'Instalasi ini tidak sesuai request code lisensi. Kode instalasi: ' . $requestCode,
                'payload' => $payload,
            ];
        }

        $appName = trim((string) ($payload['product'] ?? 'HRIS Premium'));
        return self::$statusCache = [
            'valid' => true,
            'code' => 'ok',
            'message' => 'Lisensi aktif.',
            'payload' => $payload,
            'app_name' => $appName,
        ];
    }

    public static function isValid()
    {
        $status = self::currentStatus();
        return !empty($status['valid']);
    }

    public static function allowedWithoutLicense($route)
    {
        $route = trim((string) $route, '/');
        $alwaysAllowed = [
            '',
            'login',
            'logout',
            'activate',
            'license/remove',
            'public-face-register',
            'public-face-register/save',
            'public-attendance',
            'public-attendance/save',
        ];
        foreach ($alwaysAllowed as $allowed) {
            if ($route === $allowed || ($allowed !== '' && strpos($route, $allowed . '/') === 0)) {
                return true;
            }
        }
        return false;
    }

    public static function shouldBlockRoute($route)
    {
        if (self::allowedWithoutLicense($route)) {
            return false;
        }
        return !self::isValid();
    }

    public static function activateFromInput($licenseText)
    {
        self::boot();
        $licenseText = trim((string) $licenseText);
        if ($licenseText === '') {
            return ['ok' => false, 'message' => 'Isi lisensi tidak boleh kosong.'];
        }

        $decoded = json_decode($licenseText, true);
        if (!is_array($decoded)) {
            return ['ok' => false, 'message' => 'Lisensi harus berupa JSON yang valid.'];
        }

        $tmp = self::licensePath() . '.tmp';
        if (@file_put_contents($tmp, json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) === false) {
            return ['ok' => false, 'message' => 'Gagal menulis file lisensi sementara.'];
        }

        $previous = null;
        $licensePath = self::licensePath();
        if (is_file($licensePath)) {
            $previous = @file_get_contents($licensePath);
        }
        @rename($tmp, $licensePath);
        self::$statusCache = null;
        $status = self::currentStatus(true);
        if (empty($status['valid'])) {
            if ($previous !== null) {
                @file_put_contents($licensePath, $previous);
            } else {
                @unlink($licensePath);
            }
            self::$statusCache = null;
            return ['ok' => false, 'message' => $status['message'] ?? 'Lisensi tidak valid.'];
        }

        return ['ok' => true, 'message' => 'Lisensi berhasil diaktifkan.', 'status' => $status];
    }

    public static function removeLicense()
    {
        $path = self::licensePath();
        if (is_file($path)) {
            @unlink($path);
        }
        self::$statusCache = null;
    }

    public static function canonicalJson(array $data)
    {
        $normalized = self::ksortRecursive($data);
        return json_encode($normalized, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private static function ksortRecursive($value)
    {
        if (!is_array($value)) {
            return $value;
        }

        $isAssoc = array_keys($value) !== range(0, count($value) - 1);
        if ($isAssoc) {
            ksort($value);
        }
        foreach ($value as $key => $item) {
            $value[$key] = self::ksortRecursive($item);
        }
        return $value;
    }
}
