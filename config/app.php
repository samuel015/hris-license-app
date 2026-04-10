<?php
return [
    'app_name' => env('APP_NAME', 'HRIS Premium'),
    'app_url' => env('APP_URL', ''),
    'app_env' => env('APP_ENV', 'local'),
    'app_debug' => filter_var(env('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN),
    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),

    'allow_public_register' => false,
    'seed_demo' => false,
    'session_secure' => filter_var(env('SESSION_SECURE', false), FILTER_VALIDATE_BOOLEAN),
    'session_samesite' => env('SESSION_SAMESITE', 'Lax'),

    'db' => [
        'driver' => strtolower((string) env('DB_DRIVER', 'mysql')),
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'name' => env('DB_NAME', 'absen_native'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
        'charset' => env('DB_CHARSET', 'utf8mb4'),
        'sqlite_path' => env('SQLITE_PATH', 'storage/database.sqlite'),
    ],
];
