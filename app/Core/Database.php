<?php
class Database
{
    private static $pdo;

    public static function connection()
    {
        global $config;

        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $db = self::normalizeConfig($config['db'] ?? []);
        $driver = strtolower((string) ($db['driver'] ?? 'mysql'));

        try {
            if ($driver === 'sqlite') {
                $sqlitePath = self::resolveSqlitePath($db['sqlite_path'] ?? 'storage/database.sqlite');
                $sqliteDir = dirname($sqlitePath);
                if (!is_dir($sqliteDir)) {
                    mkdir($sqliteDir, 0777, true);
                }
                if (!file_exists($sqlitePath)) {
                    touch($sqlitePath);
                }
                self::$pdo = new PDO('sqlite:' . $sqlitePath);
            } else {
                $dsn = sprintf(
                    '%s:host=%s;port=%s;dbname=%s;charset=%s',
                    $driver,
                    $db['host'] ?? '127.0.0.1',
                    $db['port'] ?? '3306',
                    $db['name'] ?? '',
                    $db['charset'] ?? 'utf8mb4'
                );
                self::$pdo = new PDO($dsn, $db['user'] ?? '', $db['pass'] ?? '');
            }
        } catch (PDOException $e) {
            throw self::decorateConnectionException($e, $db);
        }

        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return self::$pdo;
    }

    private static function normalizeConfig(array $db)
    {
        $db['driver'] = strtolower((string) ($db['driver'] ?? 'mysql'));
        $db['host'] = trim((string) ($db['host'] ?? ''));
        $db['port'] = trim((string) ($db['port'] ?? '3306'));
        $db['name'] = trim((string) ($db['name'] ?? ''));
        $db['user'] = trim((string) ($db['user'] ?? ''));
        $db['pass'] = (string) ($db['pass'] ?? '');
        $db['charset'] = trim((string) ($db['charset'] ?? 'utf8mb4'));

        if ($db['driver'] !== 'sqlite' && self::isInfinityFreeEnvironment()) {
            $guess = self::guessMysqlSettingsFromDump();

            if ($db['host'] === '' || in_array(strtolower($db['host']), ['127.0.0.1', 'localhost'], true)) {
                $db['host'] = $guess['host'] ?: $db['host'];
            }

            if ($db['name'] === '' || strtolower($db['name']) === 'absen_native') {
                $db['name'] = $guess['name'] ?: $db['name'];
            }

            if ($db['user'] === '' || strtolower($db['user']) === 'root') {
                throw new RuntimeException(
                    'Konfigurasi database InfinityFree belum lengkap. Buka file .env atau akses setup.php, lalu isi DB_USER dan DB_PASS MySQL dari panel hosting Anda.'
                );
            }
        }

        return $db;
    }

    private static function decorateConnectionException(PDOException $e, array $db)
    {
        $message = $e->getMessage();

        if (self::isInfinityFreeEnvironment()) {
            $guess = self::guessMysqlSettingsFromDump();
            $parts = [];
            $parts[] = 'Koneksi database gagal.';

            if ($guess['host']) {
                $parts[] = 'Host dari dump SQL terdeteksi: ' . $guess['host'] . '.';
            }
            if ($guess['name']) {
                $parts[] = 'Nama database dari dump SQL terdeteksi: ' . $guess['name'] . '.';
            }

            $parts[] = 'Pada InfinityFree, localhost/127.0.0.1 dan user root tidak bisa dipakai. Isi DB_HOST, DB_NAME, DB_USER, dan DB_PASS sesuai MySQL Databases di panel hosting atau lewat setup.php.';
            $parts[] = 'Pesan asli: ' . $message;
            return new RuntimeException(implode(' ', $parts), 0, $e);
        }

        return $e;
    }

    private static function guessMysqlSettingsFromDump()
    {
        $result = ['host' => '', 'name' => ''];
        $dumpPath = base_path('sql/install_mysql.sql');
        if (!file_exists($dumpPath)) {
            return $result;
        }

        $head = file_get_contents($dumpPath, false, null, 0, 4096);
        if (!is_string($head) || $head === '') {
            return $result;
        }

        if (preg_match('/^--\s+Host:\s+([^\r\n]+)/mi', $head, $m)) {
            $result['host'] = trim($m[1], " `\t");
        }
        if (preg_match('/^--\s+Database:\s+`?([^`\r\n]+)`?/mi', $head, $m)) {
            $result['name'] = trim($m[1], " `\t");
        }

        return $result;
    }

    private static function isInfinityFreeEnvironment()
    {
        $paths = [
            (string) ($_SERVER['DOCUMENT_ROOT'] ?? ''),
            (string) ($_SERVER['SCRIPT_FILENAME'] ?? ''),
            base_path(),
        ];
        foreach ($paths as $path) {
            $path = strtolower($path);
            if ($path !== '' && strpos($path, 'infinityfree.com') !== false) {
                return true;
            }
        }
        return false;
    }

    private static function resolveSqlitePath($path)
    {
        $path = trim((string) $path);
        if ($path === '') {
            return storage_path('database.sqlite');
        }

        if (preg_match('~^(?:[A-Za-z]:[\\/]|\\\\|/)~', $path)) {
            return $path;
        }

        return base_path($path);
    }

    public static function driver()
    {
        global $config;
        return isset($config['db']['driver']) ? strtolower((string) $config['db']['driver']) : 'mysql';
    }

    public static function isSqlite()
    {
        return self::driver() === 'sqlite';
    }

    public static function tableExists($table)
    {
        if (self::isSqlite()) {
            $row = self::fetch("SELECT name FROM sqlite_master WHERE type='table' AND name = :name LIMIT 1", ['name' => $table]);
            return (bool) $row;
        }

        $sql = 'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :name LIMIT 1';
        $row = self::fetch($sql, ['name' => $table]);
        return (bool) $row;
    }

    public static function columnExists($table, $column)
    {
        if (!self::tableExists($table)) {
            return false;
        }

        if (self::isSqlite()) {
            $columns = self::fetchAll('PRAGMA table_info(' . $table . ')');
            foreach ($columns as $col) {
                if (isset($col['name']) && $col['name'] === $column) {
                    return true;
                }
            }
            return false;
        }

        $sql = 'SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND COLUMN_NAME = :column LIMIT 1';
        $row = self::fetch($sql, ['table' => $table, 'column' => $column]);
        return (bool) $row;
    }

    public static function query($sql, $params = [])
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll($sql, $params = [])
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function fetch($sql, $params = [])
    {
        return self::query($sql, $params)->fetch();
    }

    public static function execute($sql, $params = [])
    {
        return self::query($sql, $params)->rowCount();
    }

    public static function lastInsertId()
    {
        return self::connection()->lastInsertId();
    }
}
