<?php
class PatrolController extends Controller
{
    public function index()
    {
        Auth::requireLogin();
        if (!Auth::isAdmin()) {
            Auth::requireRoles(['security']);
        }

        $this->ensureSchema();

        $user = Auth::user() ?: [];
        $officeLocation = $this->resolveOfficeLocation();
        $checkpoints = $this->getCheckpoints();
        $today = date('Y-m-d');
        $todayLogs = $this->getTodayLogs((int) ($user['id'] ?? 0), $today, !Auth::isAdmin());
        $latestLog = $todayLogs ? $todayLogs[0] : null;

        $summary = [
            'total_checkpoints' => count($checkpoints),
            'scans_today' => count($todayLogs),
            'last_checkpoint' => $latestLog['nama_titik'] ?? '-',
            'last_scan_time' => $latestLog['jam'] ?? '-',
        ];

        $this->view('pages/security_patrol', [
            'title' => 'Patroli Petugas Security',
            'officeLocation' => $officeLocation,
            'checkpoints' => $checkpoints,
            'todayLogs' => $todayLogs,
            'summary' => $summary,
            'todayDate' => $today,
            'canManageAllLogs' => Auth::isAdmin(),
        ]);
    }

    public function save()
    {
        Auth::requireLogin();
        if (!Auth::isAdmin()) {
            Auth::requireRoles(['security']);
        }

        $this->ensureSchema();

        $token = trim((string) $this->input('patrol_token', ''));
        $latitude = trim((string) $this->input('latitude', ''));
        $longitude = trim((string) $this->input('longitude', ''));
        $notes = trim((string) $this->input('notes', ''));

        if ($token === '') {
            flash('error', 'Kode QR patroli belum terisi. Scan QR atau isi kode titik terlebih dahulu.');
            redirect('security-patrol');
        }

        if ($latitude === '' || $longitude === '') {
            flash('error', 'Lokasi GPS belum diambil. Klik tombol lokasi terlebih dahulu.');
            redirect('security-patrol');
        }

        $checkpoint = $this->resolveCheckpointFromToken($token);
        if (!$checkpoint) {
            flash('error', 'QR / kode titik tidak dikenali. Gunakan QR patroli yang terdaftar.');
            redirect('security-patrol');
        }

        $officeLocation = $this->resolveOfficeLocation();
        $distanceMeters = null;
        $status = 'valid';
        if (!empty($officeLocation['lat']) && !empty($officeLocation['lng'])) {
            $distanceMeters = $this->distanceMeters((float) $latitude, (float) $longitude, (float) $officeLocation['lat'], (float) $officeLocation['lng']);
            $radius = (float) ($officeLocation['radius'] ?? 0);
            if ($radius > 0 && $distanceMeters > $radius) {
                $status = 'diluar-radius';
            }
        }

        $tanggal = date('Y-m-d');
        $jam = date('H:i:s');
        $now = date('Y-m-d H:i:s');
        $user = Auth::user() ?: [];
        $locationText = $latitude . ',' . $longitude;
        if ($distanceMeters !== null) {
            $locationText .= ' | jarak=' . round($distanceMeters) . 'm';
        }

        Database::execute('INSERT INTO activity_logs (activity_type, user_id, checkpoint_id, patrol_code, tanggal, jam, lokasi, status, notes, created_at, updated_at) VALUES (:activity_type, :user_id, :checkpoint_id, :patrol_code, :tanggal, :jam, :lokasi, :status, :notes, :created_at, :updated_at)', [
            'activity_type' => 'patrol',
            'user_id' => (int) ($user['id'] ?? 0),
            'checkpoint_id' => (int) $checkpoint['id'],
            'patrol_code' => $checkpoint['kode_titik'],
            'tanggal' => $tanggal,
            'jam' => $jam,
            'lokasi' => $locationText,
            'status' => $status,
            'notes' => $notes,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $message = 'Patroli berhasil disimpan untuk titik ' . $checkpoint['nama_titik'] . ' (' . $checkpoint['kode_titik'] . ').';
        if ($status === 'diluar-radius') {
            $message .= ' Posisi petugas terdeteksi di luar radius area utama.';
        }

        flash('success', $message);
        redirect('security-patrol');
    }

    private function ensureSchema()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS patrol_checkpoints (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                kode_titik VARCHAR(100) NOT NULL,
                nama_titik VARCHAR(150) NOT NULL,
                lokasi VARCHAR(255) NULL,
                deskripsi TEXT NULL,
                status VARCHAR(50) NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");

            Database::execute("CREATE TABLE IF NOT EXISTS activity_logs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                activity_type VARCHAR(50) NOT NULL,
                user_id INTEGER NULL,
                checkpoint_id INTEGER NULL,
                patrol_code VARCHAR(100) NULL,
                tanggal DATE NOT NULL,
                jam VARCHAR(20) NULL,
                visit_started_at DATETIME NULL,
                visit_finished_at DATETIME NULL,
                lokasi VARCHAR(255) NULL,
                status VARCHAR(50) NULL,
                temuan TEXT NULL,
                tindak_lanjut TEXT NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS patrol_checkpoints (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                kode_titik VARCHAR(100) NOT NULL,
                nama_titik VARCHAR(150) NOT NULL,
                lokasi VARCHAR(255) NULL,
                deskripsi TEXT NULL,
                status VARCHAR(50) NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                KEY idx_patrol_checkpoints_code (kode_titik),
                KEY idx_patrol_checkpoints_name (nama_titik)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            Database::execute("CREATE TABLE IF NOT EXISTS activity_logs (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                activity_type VARCHAR(50) NOT NULL,
                user_id BIGINT UNSIGNED NULL,
                checkpoint_id BIGINT UNSIGNED NULL,
                patrol_code VARCHAR(100) NULL,
                tanggal DATE NOT NULL,
                jam VARCHAR(20) NULL,
                visit_started_at DATETIME NULL,
                visit_finished_at DATETIME NULL,
                lokasi VARCHAR(255) NULL,
                status VARCHAR(50) NULL,
                temuan TEXT NULL,
                tindak_lanjut TEXT NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                KEY idx_activity_logs_date (tanggal),
                KEY idx_activity_logs_user (user_id),
                KEY idx_activity_logs_patrol_code (patrol_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        $countRow = Database::fetch('SELECT COUNT(*) AS total FROM patrol_checkpoints');
        if ((int) ($countRow['total'] ?? 0) === 0) {
            $now = date('Y-m-d H:i:s');
            $seed = [
                ['PT-001', 'Gerbang Utama', 'Area depan / akses masuk utama', 'Titik pemeriksaan kendaraan dan tamu'],
                ['PT-002', 'Lobby & Resepsionis', 'Area lobby depan', 'Kontrol tamu dan keamanan front office'],
                ['PT-003', 'Gudang', 'Area gudang dan loading', 'Pengecekan stok, pintu, dan segel'],
                ['PT-004', 'Parkiran', 'Area parkir kendaraan', 'Monitoring kendaraan dan keamanan lingkungan'],
            ];

            foreach ($seed as $row) {
                Database::execute('INSERT INTO patrol_checkpoints (kode_titik, nama_titik, lokasi, deskripsi, status, created_at, updated_at) VALUES (:kode_titik, :nama_titik, :lokasi, :deskripsi, :status, :created_at, :updated_at)', [
                    'kode_titik' => $row[0],
                    'nama_titik' => $row[1],
                    'lokasi' => $row[2],
                    'deskripsi' => $row[3],
                    'status' => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function getCheckpoints()
    {
        return Database::fetchAll("SELECT * FROM patrol_checkpoints WHERE LOWER(COALESCE(status, 'aktif')) = 'aktif' ORDER BY kode_titik ASC, id ASC");
    }

    private function resolveOfficeLocation()
    {
        $location = [
            'name' => 'Area Utama',
            'lat' => '',
            'lng' => '',
            'radius' => 0,
        ];

        if (Database::tableExists('lokasis')) {
            $row = Database::fetch("SELECT * FROM lokasis WHERE LOWER(COALESCE(status, 'aktif')) = 'aktif' ORDER BY id ASC LIMIT 1");
            if ($row) {
                $location['name'] = $row['nama_lokasi'] ?: $location['name'];
                $location['lat'] = $row['lat_kantor'] ?? '';
                $location['lng'] = $row['long_kantor'] ?? '';
                $location['radius'] = (float) ($row['radius'] ?? 0);
                return $location;
            }
        }

        if (Database::tableExists('settings')) {
            $row = Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1');
            if ($row) {
                $location['name'] = $row['nama_kantor'] ?: $location['name'];
                $location['lat'] = $row['lat_kantor'] ?? '';
                $location['lng'] = $row['long_kantor'] ?? '';
                $location['radius'] = (float) ($row['radius_kantor'] ?? 0);
            }
        }

        return $location;
    }

    private function getTodayLogs($userId, $tanggal, $limitToUser = true)
    {
        $sql = "SELECT a.*, p.nama_titik, p.kode_titik, p.lokasi AS checkpoint_lokasi, u.name AS user_name
                FROM activity_logs a
                LEFT JOIN patrol_checkpoints p ON p.id = a.checkpoint_id
                LEFT JOIN users u ON u.id = a.user_id
                WHERE a.activity_type = 'patrol' AND a.tanggal = :tanggal";
        $params = ['tanggal' => $tanggal];
        if ($limitToUser) {
            $sql .= ' AND a.user_id = :user_id';
            $params['user_id'] = $userId;
        }
        $sql .= ' ORDER BY a.created_at DESC, a.id DESC';
        return Database::fetchAll($sql, $params);
    }

    private function resolveCheckpointFromToken($token)
    {
        $token = trim((string) $token);
        if ($token === '') {
            return null;
        }

        $candidates = [$token];
        if (preg_match('/(PT-\d{3,})/i', $token, $match)) {
            $candidates[] = strtoupper($match[1]);
        }
        if (preg_match('/(?:code|checkpoint|patrol_code|kode_titik)[=:]\s*([A-Za-z0-9\-]+)/i', $token, $match)) {
            $candidates[] = strtoupper($match[1]);
        }

        $decoded = json_decode($token, true);
        if (is_array($decoded)) {
            foreach (['kode_titik', 'code', 'checkpoint', 'patrol_code'] as $key) {
                if (!empty($decoded[$key])) {
                    $candidates[] = strtoupper((string) $decoded[$key]);
                }
            }
        }

        foreach (array_values(array_unique(array_filter($candidates))) as $candidate) {
            $checkpoint = Database::fetch('SELECT * FROM patrol_checkpoints WHERE kode_titik = :kode_titik LIMIT 1', ['kode_titik' => strtoupper($candidate)]);
            if ($checkpoint) {
                return $checkpoint;
            }
        }

        return null;
    }

    private function distanceMeters($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
