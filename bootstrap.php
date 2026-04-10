<?php
require_once __DIR__ . '/app/Core/helpers.php';
require_once __DIR__ . '/app/Core/Env.php';

$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    Env::load($envFile);
}

if (!empty($_SERVER['HRIS_FORCE_SQLITE']) || !empty($_ENV['HRIS_FORCE_SQLITE'])) {
    $_ENV['DB_DRIVER'] = 'sqlite';
    $_SERVER['DB_DRIVER'] = 'sqlite';
    $_ENV['SQLITE_PATH'] = $_ENV['SQLITE_PATH'] ?? 'storage/database.sqlite';
    $_SERVER['SQLITE_PATH'] = $_SERVER['SQLITE_PATH'] ?? 'storage/database.sqlite';
}

$config = require __DIR__ . '/config/app.php';
date_default_timezone_set($config['timezone']);

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') || (string)($_SERVER['SERVER_PORT'] ?? '') === '443';
    $secure = $isHttps && !empty($config['session_secure']);
    $sessionPath = storage_path('sessions');
    if (!is_dir($sessionPath)) {
        @mkdir($sessionPath, 0777, true);
    }
    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    session_name('HRISSESSID');
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => $config['session_samesite'] ?: 'Lax',
        ]);
    } else {
        session_set_cookie_params(0, '/; samesite=' . ($config['session_samesite'] ?: 'Lax'), '', $secure, true);
    }
    session_start();
}

require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/Auth.php';
require_once __DIR__ . '/app/Core/LicenseManager.php';
require_once __DIR__ . '/app/Core/RoleManager.php';
require_once __DIR__ . '/app/Core/ExportHelper.php';
require_once __DIR__ . '/app/Core/Controller.php';

require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/DashboardController.php';
require_once __DIR__ . '/app/Controllers/EmployeeController.php';
require_once __DIR__ . '/app/Controllers/ShiftController.php';
require_once __DIR__ . '/app/Controllers/AttendanceController.php';
require_once __DIR__ . '/app/Controllers/PayrollController.php';
require_once __DIR__ . '/app/Controllers/InventoryController.php';
require_once __DIR__ . '/app/Controllers/LocationsController.php';
require_once __DIR__ . '/app/Controllers/SettingsController.php';
require_once __DIR__ . '/app/Controllers/PageController.php';
require_once __DIR__ . '/app/Controllers/ContractController.php';
require_once __DIR__ . '/app/Controllers/EmployeeExitController.php';
require_once __DIR__ . '/app/Controllers/OvertimeController.php';
require_once __DIR__ . '/app/Controllers/PatrolController.php';
require_once __DIR__ . '/app/Controllers/PublicPortalController.php';

require_once __DIR__ . '/app/Controllers/LicenseController.php';
