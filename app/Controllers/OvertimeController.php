<?php
class OvertimeController extends Controller
{
    private static $schemaEnsured = false;
    private static $officeSchemaEnsured = false;

    public function request()
    {
        Auth::requireLogin();
        $this->ensureSchema();

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $activeEntry = $this->findActiveEntry($userId);
        $todaySummary = $this->getTodaySummary($userId);
        $recentEntries = $this->recentEntriesForUser($userId, 4);
        $officeLocation = $this->resolveOfficeLocation();

        $this->view('overtime/request', [
            'title' => $activeEntry ? 'Keluar Lembur' : 'Masuk Lembur',
            'activeEntry' => $activeEntry,
            'todaySummary' => $todaySummary,
            'recentEntries' => $recentEntries,
            'officeLocation' => $officeLocation,
            'serverDate' => date('Y-m-d'),
            'serverTime' => date('H:i:s'),
        ]);
    }

    public function index()
    {
        Auth::requireLogin();
        $this->ensureSchema();

        $employeeId = (int) $this->input('employee_id', 0);
        $startDate = trim((string) $this->input('start_date', ''));
        $endDate = trim((string) $this->input('end_date', ''));

        if ($startDate === '' && $endDate === '') {
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-d');
        } elseif ($startDate === '' && $endDate !== '') {
            $startDate = $endDate;
        } elseif ($startDate !== '' && $endDate === '') {
            $endDate = $startDate;
        }

        $params = [];
        $where = [];

        if ($employeeId > 0) {
            $where[] = 'o.user_id = :employee_id';
            $params['employee_id'] = $employeeId;
        }
        if ($startDate !== '') {
            $where[] = 'o.tanggal >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $where[] = 'o.tanggal <= :end_date';
            $params['end_date'] = $endDate;
        }

        if (!Auth::hasRole(['hr'])) {
            $where[] = 'o.user_id = :user_id';
            $params['user_id'] = (int) ($_SESSION['user']['id'] ?? 0);
        }

        $sql = 'SELECT o.*, u.name, r.nama_role AS role_name
                FROM overtime_entries o
                LEFT JOIN users u ON u.id = o.user_id
                LEFT JOIN roles r ON r.id = u.role_id';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY o.tanggal DESC, o.jam_masuk DESC, o.id DESC';

        $rows = Database::fetchAll($sql, $params);
        $approverName = trim((string) ($_SESSION['user']['name'] ?? 'Super Admin')) ?: 'Super Admin';
        foreach ($rows as &$row) {
            $row['approver_name'] = !empty($row['jam_keluar']) ? $approverName : '-';
        }
        unset($row);

        if ((string) $this->input('export') === '1') {
            $this->exportCsv($rows);
            return;
        }

        $summary = $this->dataSummary();
        $this->view('overtime/index', [
            'title' => 'Data Lembur',
            'rows' => $rows,
            'summary' => $summary,
            'officeLocation' => $this->resolveOfficeLocation(),
            'activeEntry' => $this->findActiveEntry((int) ($_SESSION['user']['id'] ?? 0)),
            'employeeId' => $employeeId,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'employees' => $this->employeeOptions(),
        ]);
    }

    public function save()
    {
        Auth::requireLogin();
        $this->ensureSchema();

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $officeLocation = $this->resolveOfficeLocation();
        $latitude = $this->normalizeCoordinate($this->input('latitude'));
        $longitude = $this->normalizeCoordinate($this->input('longitude'));
        $action = $this->normalizeAction($this->input('overtime_action'));
        $nowDate = date('Y-m-d');
        $nowTime = date('H:i:s');

        if ($action === null) {
            flash('error', 'Aksi lembur tidak valid.');
            redirect('overtime-request');
        }

        if ($latitude === null || $longitude === null) {
            flash('error', 'Lokasi belum terbaca. Klik tombol lokasi lalu coba lagi.');
            redirect('overtime-request');
        }

        if (!$officeLocation || empty($officeLocation['lat_kantor']) || empty($officeLocation['long_kantor'])) {
            flash('error', 'Titik lokasi kantor belum diatur. Atur lokasi utama terlebih dahulu di menu lokasi / pengaturan.');
            redirect('overtime-request');
        }

        try {
            $photoPath = $this->handlePhotoUpload($action === 'out' ? 'keluar' : 'masuk');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('overtime-request');
        }

        $activeEntry = $this->findActiveEntry($userId);
        $distance = $this->calculateDistanceToLocation($latitude, $longitude, $officeLocation);
        $lockLocation = $this->buildLocationTag($distance, $officeLocation);
        $note = trim((string) $this->input('note', ''));

        if ($action === 'in') {
            if ($activeEntry) {
                flash('error', 'Masih ada sesi lembur yang belum ditutup. Klik keluar lembur terlebih dahulu.');
                redirect('overtime-request');
            }

            Database::execute('INSERT INTO overtime_entries (
                user_id, tanggal, jam_masuk, foto_masuk, latitude_masuk, longitude_masuk,
                jarak_masuk, lock_location, status, catatan_masuk, created_at, updated_at
            ) VALUES (
                :user_id, :tanggal, :jam_masuk, :foto_masuk, :latitude_masuk, :longitude_masuk,
                :jarak_masuk, :lock_location, :status, :catatan_masuk, :created_at, :updated_at
            )', [
                'user_id' => $userId,
                'tanggal' => $nowDate,
                'jam_masuk' => $nowTime,
                'foto_masuk' => $photoPath,
                'latitude_masuk' => $latitude,
                'longitude_masuk' => $longitude,
                'jarak_masuk' => $distance !== null ? (string) round($distance, 2) : null,
                'lock_location' => $lockLocation,
                'status' => 'aktif',
                'catatan_masuk' => $note,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            flash('success', 'Masuk lembur berhasil direkam.');
            redirect('overtime-request');
        }

        if (!$activeEntry) {
            flash('error', 'Belum ada sesi lembur aktif untuk ditutup.');
            redirect('overtime-request');
        }

        Database::execute('UPDATE overtime_entries SET
            jam_keluar = :jam_keluar,
            foto_keluar = :foto_keluar,
            latitude_keluar = :latitude_keluar,
            longitude_keluar = :longitude_keluar,
            jarak_keluar = :jarak_keluar,
            status = :status,
            catatan_keluar = :catatan_keluar,
            updated_at = :updated_at
            WHERE id = :id', [
            'jam_keluar' => $nowTime,
            'foto_keluar' => $photoPath,
            'latitude_keluar' => $latitude,
            'longitude_keluar' => $longitude,
            'jarak_keluar' => $distance !== null ? (string) round($distance, 2) : null,
            'status' => 'selesai',
            'catatan_keluar' => $note,
            'updated_at' => date('Y-m-d H:i:s'),
            'id' => $activeEntry['id'],
        ]);

        flash('success', 'Keluar lembur berhasil direkam.');
        redirect('overtime-request');
    }

    public function delete()
    {
        Auth::requireRoles(['hr']);
        $this->ensureSchema();
        Database::execute('DELETE FROM overtime_entries WHERE id = :id', ['id' => (int) $this->input('id')]);
        flash('success', 'Data lembur berhasil dihapus.');
        redirect('overtime-data');
    }

    private function employeeOptions()
    {
        if (!Database::tableExists('users')) {
            return [];
        }

        if (!Auth::hasRole(['hr'])) {
            $id = (int) ($_SESSION['user']['id'] ?? 0);
            return Database::fetchAll('SELECT id, name FROM users WHERE id = :id ORDER BY name ASC', ['id' => $id]);
        }

        return Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
    }

    private function exportCsv($rows)
    {

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $exportRows[] = [
                $index + 1,
                trim((string) ($row['name'] ?? '-')) ?: '-',
                trim((string) ($row['role_name'] ?? '-')) ?: '-',
                trim((string) ($row['tanggal'] ?? '-')) ?: '-',
                trim((string) ($row['jam_masuk'] ?? '-')) ?: '-',
                trim((string) ($row['jam_keluar'] ?? '-')) ?: '-',
                $this->durationLabel($row),
                trim((string) ($row['catatan_masuk'] ?? $row['catatan_keluar'] ?? '-')) ?: '-',
                trim((string) ($row['status'] ?? '-')) ?: '-',
                trim((string) ($row['approver_name'] ?? '-')) ?: '-',
            ];
        }

        ExportHelper::downloadExcel(
            'data-lembur-' . date('Ymd-His') . '.xlsx',
            'Data Lembur',
            ['No', 'Pegawai', 'Role', 'Tanggal', 'Masuk Lembur', 'Keluar Lembur', 'Durasi', 'Catatan', 'Status', 'Approver'],
            $exportRows,
            ['empty_message' => 'Belum ada data lembur untuk diexport.']
        );
}

    private function durationLabel($row)
    {
        $start = trim((string) ($row['jam_masuk'] ?? ''));
        $end = trim((string) ($row['jam_keluar'] ?? ''));
        if ($start === '' || $end === '') {
            return '0 J 0 M';
        }

        $startTs = strtotime((string) ($row['tanggal'] ?? date('Y-m-d')) . ' ' . $start);
        $endTs = strtotime((string) ($row['tanggal'] ?? date('Y-m-d')) . ' ' . $end);
        if ($startTs === false || $endTs === false || $endTs < $startTs) {
            return '0 J 0 M';
        }

        $minutes = (int) floor(($endTs - $startTs) / 60);
        $hours = (int) floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%d J %d M', $hours, $mins);
    }

    private function ensureSchema()
    {
        if (self::$schemaEnsured) {
            return;
        }

        if (Database::isSqlite()) {
            Database::execute('CREATE TABLE IF NOT EXISTS overtime_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                tanggal DATE NOT NULL,
                jam_masuk TIME NULL,
                jam_keluar TIME NULL,
                foto_masuk TEXT NULL,
                foto_keluar TEXT NULL,
                latitude_masuk TEXT NULL,
                longitude_masuk TEXT NULL,
                latitude_keluar TEXT NULL,
                longitude_keluar TEXT NULL,
                jarak_masuk TEXT NULL,
                jarak_keluar TEXT NULL,
                lock_location VARCHAR(100) NULL,
                status VARCHAR(50) NOT NULL DEFAULT "aktif",
                catatan_masuk TEXT NULL,
                catatan_keluar TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )');
        } else {
            Database::execute('CREATE TABLE IF NOT EXISTS overtime_entries (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT UNSIGNED NOT NULL,
                tanggal DATE NOT NULL,
                jam_masuk TIME NULL,
                jam_keluar TIME NULL,
                foto_masuk VARCHAR(255) NULL,
                foto_keluar VARCHAR(255) NULL,
                latitude_masuk VARCHAR(255) NULL,
                longitude_masuk VARCHAR(255) NULL,
                latitude_keluar VARCHAR(255) NULL,
                longitude_keluar VARCHAR(255) NULL,
                jarak_masuk VARCHAR(255) NULL,
                jarak_keluar VARCHAR(255) NULL,
                lock_location VARCHAR(100) NULL,
                status VARCHAR(50) NOT NULL DEFAULT "aktif",
                catatan_masuk TEXT NULL,
                catatan_keluar TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                KEY idx_overtime_user_date (user_id, tanggal),
                KEY idx_overtime_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        }

        self::$schemaEnsured = true;
    }

    private function dataSummary()
    {
        $today = date('Y-m-d');
        $baseWhere = 'tanggal = :tanggal';
        $params = ['tanggal' => $today];

        if (!Auth::hasRole(['hr'])) {
            $baseWhere .= ' AND user_id = :user_id';
            $params['user_id'] = (int) ($_SESSION['user']['id'] ?? 0);
        }

        return [
            'masuk' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM overtime_entries WHERE ' . $baseWhere . ' AND jam_masuk IS NOT NULL', $params)['total'] ?? 0),
            'aktif' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM overtime_entries WHERE ' . $baseWhere . ' AND jam_masuk IS NOT NULL AND (jam_keluar IS NULL OR jam_keluar = "")', $params)['total'] ?? 0),
            'selesai' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM overtime_entries WHERE ' . $baseWhere . ' AND jam_keluar IS NOT NULL AND jam_keluar != ""', $params)['total'] ?? 0),
        ];
    }

    private function getTodaySummary($userId)
    {
        $today = date('Y-m-d');
        return [
            'sudah_masuk' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM overtime_entries WHERE user_id = :user_id AND tanggal = :tanggal', [
                'user_id' => $userId,
                'tanggal' => $today,
            ])['total'] ?? 0),
            'aktif' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM overtime_entries WHERE user_id = :user_id AND tanggal = :tanggal AND jam_masuk IS NOT NULL AND (jam_keluar IS NULL OR jam_keluar = "")', [
                'user_id' => $userId,
                'tanggal' => $today,
            ])['total'] ?? 0),
            'selesai' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM overtime_entries WHERE user_id = :user_id AND tanggal = :tanggal AND jam_keluar IS NOT NULL AND jam_keluar != ""', [
                'user_id' => $userId,
                'tanggal' => $today,
            ])['total'] ?? 0),
        ];
    }

    private function recentEntriesForUser($userId, $limit = 5)
    {
        $limit = max(1, (int) $limit);
        if (Database::isSqlite()) {
            return Database::fetchAll('SELECT * FROM overtime_entries WHERE user_id = :user_id ORDER BY tanggal DESC, id DESC LIMIT ' . $limit, [
                'user_id' => $userId,
            ]);
        }

        return Database::fetchAll('SELECT * FROM overtime_entries WHERE user_id = :user_id ORDER BY tanggal DESC, id DESC LIMIT ' . $limit, [
            'user_id' => $userId,
        ]);
    }

    private function findActiveEntry($userId)
    {
        return Database::fetch('SELECT * FROM overtime_entries WHERE user_id = :user_id AND jam_masuk IS NOT NULL AND (jam_keluar IS NULL OR jam_keluar = "") ORDER BY id DESC LIMIT 1', [
            'user_id' => $userId,
        ]);
    }

    private function normalizeAction($action)
    {
        $action = strtolower(trim((string) $action));
        if (in_array($action, ['in', 'masuk', 'checkin'], true)) {
            return 'in';
        }
        if (in_array($action, ['out', 'keluar', 'checkout'], true)) {
            return 'out';
        }
        return null;
    }

    private function normalizeCoordinate($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        $value = str_replace(',', '.', $value);
        if (!is_numeric($value)) {
            return null;
        }

        return (string) ((float) $value);
    }

    private function handlePhotoUpload($type)
    {
        if (!isset($_FILES['overtime_photo']) || (int) ($_FILES['overtime_photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('Foto bukti wajib diambil terlebih dahulu.');
        }

        $file = $_FILES['overtime_photo'];
        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload foto bukti gagal. Coba ambil ulang fotonya.');
        }

        $tmp = isset($file['tmp_name']) ? $file['tmp_name'] : '';
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            throw new RuntimeException('File foto bukti tidak valid.');
        }

        $mime = function_exists('mime_content_type') ? mime_content_type($tmp) : '';
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/heic' => 'heic',
            'image/heif' => 'heif',
        ];

        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Format foto harus JPG, PNG, WEBP, HEIC, atau HEIF.');
        }

        $dir = public_path('uploads/overtime');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $filename = 'overtime-' . $type . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        $destination = $dir . '/' . $filename;
        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('Foto bukti gagal disimpan ke server.');
        }

        return 'uploads/overtime/' . $filename;
    }

    private function calculateDistanceToLocation($latitude, $longitude, $location)
    {
        if (!$location || !isset($location['lat_kantor'], $location['long_kantor']) || $location['lat_kantor'] === '' || $location['long_kantor'] === '') {
            return null;
        }

        $lat1 = deg2rad((float) $latitude);
        $lon1 = deg2rad((float) $longitude);
        $lat2 = deg2rad((float) $location['lat_kantor']);
        $lon2 = deg2rad((float) $location['long_kantor']);
        $earth = 6371000;

        $dLat = $lat2 - $lat1;
        $dLon = $lon2 - $lon1;
        $a = sin($dLat / 2) * sin($dLat / 2) + cos($lat1) * cos($lat2) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earth * $c;
    }

    private function buildLocationTag($distance, $location)
    {
        if ($distance === null) {
            return 'gps-terekam';
        }

        $radius = isset($location['radius']) && $location['radius'] !== '' ? (float) $location['radius'] : 0;
        if ($radius > 0) {
            return $distance <= $radius ? 'inside-radius' : 'outside-radius';
        }

        return 'gps-terekam';
    }

    private function ensureOfficeSchema()
    {
        if (self::$officeSchemaEnsured) {
            return;
        }

        $columns = [
            'nama_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN nama_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN nama_kantor VARCHAR(255) NULL AFTER email',
            'lat_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN lat_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN lat_kantor VARCHAR(255) NULL AFTER nama_kantor',
            'long_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN long_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN long_kantor VARCHAR(255) NULL AFTER lat_kantor',
            'radius_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN radius_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN radius_kantor VARCHAR(255) NULL AFTER long_kantor',
            'keterangan_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN keterangan_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN keterangan_kantor TEXT NULL AFTER radius_kantor',
        ];

        foreach ($columns as $column => $sql) {
            if (!Database::columnExists('settings', $column)) {
                Database::execute($sql);
            }
        }

        self::$officeSchemaEnsured = true;
    }

    private function resolveOfficeLocation()
    {
        $this->ensureOfficeSchema();
        $setting = Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1');
        if ($setting && (!empty($setting['lat_kantor']) || !empty($setting['long_kantor']) || !empty($setting['nama_kantor']))) {
            return [
                'id' => 'office-settings',
                'nama_lokasi' => $setting['nama_kantor'] ?: 'Kantor Utama',
                'lat_kantor' => $setting['lat_kantor'] ?? '',
                'long_kantor' => $setting['long_kantor'] ?? '',
                'radius' => $setting['radius_kantor'] ?? '',
                'keterangan' => $setting['keterangan_kantor'] ?? '',
            ];
        }

        $fallback = Database::fetch('SELECT * FROM lokasis WHERE status = :status ORDER BY id ASC LIMIT 1', ['status' => 'aktif'])
            ?: Database::fetch('SELECT * FROM lokasis ORDER BY id ASC LIMIT 1');
        if ($fallback) {
            return $fallback;
        }

        return [
            'nama_lokasi' => 'Kantor Utama',
            'lat_kantor' => '',
            'long_kantor' => '',
            'radius' => '0',
            'keterangan' => '',
        ];
    }
}
