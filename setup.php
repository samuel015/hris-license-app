<?php
require_once __DIR__ . '/app/Core/helpers.php';
require_once __DIR__ . '/app/Core/Env.php';

$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    Env::load($envPath);
}

function setup_detect_app_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    $scheme = $https ? 'https' : 'http';
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '/setup.php');
    $baseDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    if ($baseDir === '.' || $baseDir === '/') {
        $baseDir = '';
    }
    return $scheme . '://' . $host . $baseDir;
}

$detectedAppUrl = setup_detect_app_url();
$envAppUrl = env('APP_URL', '');
if ($envAppUrl === '' || stripos($envAppUrl, 'YOUR-DOMAIN') !== false) {
    $envAppUrl = $detectedAppUrl;
}

$current = [
    'APP_URL' => $envAppUrl,
    'DB_HOST' => env('DB_HOST', 'sql311.infinityfree.com'),
    'DB_PORT' => env('DB_PORT', '3306'),
    'DB_NAME' => env('DB_NAME', 'if0_41368372_absen'),
    'DB_USER' => env('DB_USER', 'if0_41368372'),
    'DB_PASS' => env('DB_PASS', ''),
    'DB_CHARSET' => env('DB_CHARSET', 'utf8mb4'),
];

if ($current['DB_PASS'] === 'GANTI_DENGAN_PASSWORD_MYSQL_ANDA') {
    $current['DB_PASS'] = '';
}

$messages = [];
$errors = [];
$connectionOk = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'APP_NAME' => 'HRIS Premium',
        'APP_URL' => trim((string) ($_POST['APP_URL'] ?? '')),
        'APP_ENV' => 'production',
        'APP_DEBUG' => 'true',
        'APP_TIMEZONE' => 'Asia/Jakarta',
        'SESSION_SECURE' => (((!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') === '443')) ? 'true' : 'false'),
        'SESSION_SAMESITE' => 'Lax',
        'DB_DRIVER' => 'mysql',
        'DB_HOST' => trim((string) ($_POST['DB_HOST'] ?? '')),
        'DB_PORT' => trim((string) ($_POST['DB_PORT'] ?? '3306')),
        'DB_NAME' => trim((string) ($_POST['DB_NAME'] ?? '')),
        'DB_USER' => trim((string) ($_POST['DB_USER'] ?? '')),
        'DB_PASS' => (string) ($_POST['DB_PASS'] ?? ''),
        'DB_CHARSET' => trim((string) ($_POST['DB_CHARSET'] ?? 'utf8mb4')),
        'SQLITE_PATH' => 'storage/database.sqlite',
    ];

    if ($data['APP_URL'] === '') {
        $data['APP_URL'] = $detectedAppUrl;
    }

    foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $required) {
        if ($data[$required] === '') {
            $errors[] = $required . ' wajib diisi.';
        }
    }

    if (!$errors) {
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $data['DB_HOST'],
                $data['DB_PORT'],
                $data['DB_NAME'],
                $data['DB_CHARSET']
            );
            $pdo = new PDO($dsn, $data['DB_USER'], $data['DB_PASS']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->query('SELECT 1');

            $envContent = '';
            foreach ($data as $key => $value) {
                $escaped = str_replace('"', '\\"', (string) $value);
                $envContent .= $key . '="' . $escaped . '"' . "\n";
            }

            if (@file_put_contents($envPath, $envContent) === false) {
                $errors[] = 'File .env tidak bisa ditulis otomatis. Ubah permission folder proyek atau salin isi konfigurasi berikut secara manual.';
                $messages[] = '<pre>' . htmlspecialchars($envContent, ENT_QUOTES, 'UTF-8') . '</pre>';
            } else {
                $connectionOk = true;
                $messages[] = 'Koneksi database berhasil. Konfigurasi sudah disimpan ke file <strong>.env</strong>.';
                $messages[] = 'Langkah berikutnya: import file <strong>sql/install_mysql.sql</strong> di phpMyAdmin, lalu buka aplikasi.';
                $current = [
                    'APP_URL' => $data['APP_URL'],
                    'DB_HOST' => $data['DB_HOST'],
                    'DB_PORT' => $data['DB_PORT'],
                    'DB_NAME' => $data['DB_NAME'],
                    'DB_USER' => $data['DB_USER'],
                    'DB_PASS' => $data['DB_PASS'],
                    'DB_CHARSET' => $data['DB_CHARSET'],
                ];
            }
        } catch (Throwable $e) {
            $errors[] = 'Tes koneksi gagal. Periksa host, database, username, dan password MySQL hosting Anda. Detail: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Setup Database HRIS</title>
    <style>
        :root {
            --bg: #f3f6fb;
            --card: #ffffff;
            --border: #d8e1ef;
            --text: #10213f;
            --muted: #60728f;
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --success-bg: #ecfdf3;
            --success-bd: #abefc6;
            --success-tx: #067647;
            --error-bg: #fef3f2;
            --error-bd: #fecdca;
            --error-tx: #b42318;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, Arial, sans-serif;
            background: linear-gradient(180deg, #eff3f8 0%, #f7f9fc 100%);
            color: var(--text);
            padding: 32px 16px;
        }
        .wrap {
            max-width: 980px;
            margin: 0 auto;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 28px;
            padding: 28px;
            box-shadow: 0 18px 50px rgba(16, 33, 63, .08);
        }
        h1 {
            margin: 0 0 10px;
            font-size: 40px;
            line-height: 1.05;
        }
        .lead {
            margin: 0;
            font-size: 17px;
            line-height: 1.7;
            color: var(--muted);
        }
        .pill {
            display: inline-block;
            background: #eef2ff;
            color: var(--primary-dark);
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 700;
            margin-top: 18px;
        }
        .messages { margin-top: 20px; }
        .note, .error {
            border-radius: 16px;
            padding: 14px 16px;
            margin: 12px 0;
            font-size: 15px;
            line-height: 1.6;
        }
        .note {
            background: var(--success-bg);
            border: 1px solid var(--success-bd);
            color: var(--success-tx);
        }
        .error {
            background: var(--error-bg);
            border: 1px solid var(--error-bd);
            color: var(--error-tx);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 22px;
            margin-top: 26px;
        }
        .full { grid-column: 1 / -1; }
        label {
            display: block;
            margin: 0 0 10px;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .02em;
        }
        input {
            width: 100%;
            border: 1px solid #cad5e7;
            background: #fbfcfe;
            color: var(--text);
            border-radius: 20px;
            padding: 18px 20px;
            font-size: 16px;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        input:focus {
            border-color: #9fb5ff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, .10);
        }
        .actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 28px;
        }
        .btn {
            appearance: none;
            border: 0;
            border-radius: 18px;
            padding: 15px 22px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, #5b5af8 0%, #4338ca 100%);
            color: #fff;
            box-shadow: 0 14px 28px rgba(79, 70, 229, .22);
        }
        .btn-secondary {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--border);
        }
        .helper {
            margin-top: 26px;
            padding: 18px 20px;
            border-radius: 20px;
            background: #f8faff;
            border: 1px solid var(--border);
            color: var(--muted);
            line-height: 1.7;
            font-size: 15px;
        }
        code {
            background: #eef2f8;
            padding: 3px 10px;
            border-radius: 999px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 13px;
        }
        pre {
            margin: 0;
            white-space: pre-wrap;
            word-break: break-word;
            background: #f8faff;
            padding: 14px;
            border-radius: 16px;
            border: 1px solid var(--border);
        }
        @media (max-width: 760px) {
            body { padding: 20px 12px; }
            .card { padding: 20px; border-radius: 22px; }
            h1 { font-size: 30px; }
            .grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <h1>Setup Database HRIS</h1>
        <p class="lead">Halaman ini dipakai untuk menyimpan konfigurasi MySQL ke file <code>.env</code>. Host, port, username, dan nama database sudah saya isi mengikuti data hosting Anda. Cukup isi password MySQL lalu klik simpan dan tes koneksi.</p>
        <div class="pill">Siap untuk Hosting</div>

        <div class="messages">
            <?php foreach ($errors as $error): ?>
                <div class="error"><?= $error ?></div>
            <?php endforeach; ?>
            <?php foreach ($messages as $message): ?>
                <div class="note"><?= $message ?></div>
            <?php endforeach; ?>
        </div>

        <form method="post">
            <div class="grid">
                <div class="full">
                    <label for="app_url">APP URL</label>
                    <input id="app_url" type="text" name="APP_URL" value="<?= e($current['APP_URL']) ?>" placeholder="https://domain-anda.infinityfreeapp.com">
                </div>
                <div>
                    <label for="db_host">MySQL Host</label>
                    <input id="db_host" type="text" name="DB_HOST" value="<?= e($current['DB_HOST']) ?>" placeholder="sql311.infinityfree.com">
                </div>
                <div>
                    <label for="db_port">Port</label>
                    <input id="db_port" type="text" name="DB_PORT" value="<?= e($current['DB_PORT']) ?>" placeholder="3306">
                </div>
                <div>
                    <label for="db_name">Database Name</label>
                    <input id="db_name" type="text" name="DB_NAME" value="<?= e($current['DB_NAME']) ?>" placeholder="if0_41368372_absen">
                </div>
                <div>
                    <label for="db_user">Database Username</label>
                    <input id="db_user" type="text" name="DB_USER" value="<?= e($current['DB_USER']) ?>" placeholder="if0_41368372">
                </div>
                <div>
                    <label for="db_pass">Database Password</label>
                    <input id="db_pass" type="password" name="DB_PASS" value="<?= e($current['DB_PASS']) ?>" placeholder="Password MySQL Hosting">
                </div>
                <div>
                    <label for="db_charset">Charset</label>
                    <input id="db_charset" type="text" name="DB_CHARSET" value="<?= e($current['DB_CHARSET']) ?>" placeholder="utf8mb4">
                </div>
            </div>

            <div class="actions">
                <button class="btn btn-primary" type="submit">Simpan & Tes Koneksi</button>
                <?php if ($connectionOk): ?>
                    <a class="btn btn-secondary" href="./">Buka Aplikasi</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="helper">
            Setelah koneksi berhasil, import file <code>sql/install_mysql.sql</code> melalui phpMyAdmin Hosting. Gunakan domain utama tanpa <code>/public</code>. Setelah koneksi berhasil, buka aplikasi dari root domain Anda.
        </div>
    </div>
</div>
</body>
</html>
