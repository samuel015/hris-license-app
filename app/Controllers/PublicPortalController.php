<?php
class PublicPortalController extends Controller
{
    private function renderPublic($view, array $data = [])
    {
        extract($data);
        include base_path('views/public/' . $view . '.php');
    }

    private function ensureUserFaceSchema()
    {
        $columns = [
            'foto_face_recognition' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN foto_face_recognition TEXT NULL' : 'ALTER TABLE users ADD COLUMN foto_face_recognition VARCHAR(255) NULL AFTER foto_karyawan',
            'face_registered_at' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN face_registered_at TEXT NULL' : 'ALTER TABLE users ADD COLUMN face_registered_at DATETIME NULL AFTER foto_face_recognition',
            'manager_id' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN manager_id INTEGER NULL' : 'ALTER TABLE users ADD COLUMN manager_id BIGINT NULL AFTER role_id',
        ];
        foreach ($columns as $column => $sql) {
            if (!Database::columnExists('users', $column)) {
                Database::execute($sql);
            }
        }
    }

    private function ensureAttendanceSchema()
    {
        if (Database::tableExists('mapping_shifts')) {
            return;
        }

        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS mapping_shifts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                shift_id INTEGER NULL,
                tanggal TEXT NULL,
                jam_absen TEXT NULL,
                telat TEXT NULL,
                lat_absen TEXT NULL,
                long_absen TEXT NULL,
                jarak_masuk TEXT NULL,
                foto_jam_absen TEXT NULL,
                keterangan_masuk TEXT NULL,
                jam_pulang TEXT NULL,
                pulang_cepat TEXT NULL,
                lat_pulang TEXT NULL,
                long_pulang TEXT NULL,
                jarak_pulang TEXT NULL,
                foto_jam_pulang TEXT NULL,
                keterangan_pulang TEXT NULL,
                status_absen TEXT NULL,
                lock_location TEXT NULL,
                jam_masuk_pengajuan TEXT NULL,
                jam_pulang_pengajuan TEXT NULL,
                deskripsi TEXT NULL,
                status_pengajuan TEXT NULL,
                file_pengajuan TEXT NULL,
                komentar TEXT NULL,
                approved_by INTEGER NULL,
                created_at TEXT NULL,
                updated_at TEXT NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS mapping_shifts (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT UNSIGNED NOT NULL,
                shift_id BIGINT UNSIGNED NULL,
                tanggal DATE NULL,
                jam_absen VARCHAR(20) NULL,
                telat VARCHAR(20) NULL,
                lat_absen VARCHAR(50) NULL,
                long_absen VARCHAR(50) NULL,
                jarak_masuk VARCHAR(50) NULL,
                foto_jam_absen VARCHAR(255) NULL,
                keterangan_masuk TEXT NULL,
                jam_pulang VARCHAR(20) NULL,
                pulang_cepat VARCHAR(20) NULL,
                lat_pulang VARCHAR(50) NULL,
                long_pulang VARCHAR(50) NULL,
                jarak_pulang VARCHAR(50) NULL,
                foto_jam_pulang VARCHAR(255) NULL,
                keterangan_pulang TEXT NULL,
                status_absen VARCHAR(50) NULL,
                lock_location VARCHAR(50) NULL,
                jam_masuk_pengajuan VARCHAR(20) NULL,
                jam_pulang_pengajuan VARCHAR(20) NULL,
                deskripsi TEXT NULL,
                status_pengajuan VARCHAR(50) NULL,
                file_pengajuan VARCHAR(255) NULL,
                komentar TEXT NULL,
                approved_by BIGINT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    private function employees()
    {
        $this->ensureUserFaceSchema();
        return Database::fetchAll('SELECT id, name, username, foto_face_recognition FROM users ORDER BY name ASC');
    }

    private function handlePhotoInput($dataField, $fileField, $folderPrefix)
    {
        $dir = public_path('uploads/' . $folderPrefix);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $dataUrl = trim((string) ($_POST[$dataField] ?? ''));
        if ($dataUrl !== '' && preg_match('/^data:image\/(png|jpe?g|webp);base64,/i', $dataUrl, $m)) {
            $ext = strtolower($m[1]);
            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }
            $payload = substr($dataUrl, strpos($dataUrl, ',') + 1);
            $binary = base64_decode($payload, true);
            if ($binary !== false) {
                $name = $folderPrefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $path = $dir . DIRECTORY_SEPARATOR . $name;
                file_put_contents($path, $binary);
                return 'uploads/' . $folderPrefix . '/' . $name;
            }
        }

        if (!empty($_FILES[$fileField]) && (int) ($_FILES[$fileField]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $tmp = (string) $_FILES[$fileField]['tmp_name'];
            $ext = strtolower(pathinfo((string) $_FILES[$fileField]['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) && is_uploaded_file($tmp)) {
                $name = $folderPrefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                $path = $dir . DIRECTORY_SEPARATOR . $name;
                move_uploaded_file($tmp, $path);
                return 'uploads/' . $folderPrefix . '/' . $name;
            }
        }

        return '';
    }

    private function normalizeCoordinate($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $value = str_replace(',', '.', $value);
        return is_numeric($value) ? (float) $value : null;
    }

    private function resolveOfficeLocation()
    {
        $radius = 1000.0;
        $setting = Database::tableExists('settings') ? Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1') : null;
        if ($setting && !empty($setting['lat_kantor']) && !empty($setting['long_kantor'])) {
            return [
                'name' => trim((string) ($setting['nama_kantor'] ?? 'Lokasi Utama')),
                'lat' => (float) $setting['lat_kantor'],
                'lng' => (float) $setting['long_kantor'],
                'radius' => $radius,
            ];
        }
        if (Database::tableExists('lokasis')) {
            $row = Database::fetch('SELECT * FROM lokasis ORDER BY id ASC LIMIT 1');
            if ($row && !empty($row['lat_kantor']) && !empty($row['long_kantor'])) {
                return [
                    'name' => trim((string) ($row['nama_lokasi'] ?? 'Lokasi Utama')),
                    'lat' => (float) $row['lat_kantor'],
                    'lng' => (float) $row['long_kantor'],
                    'radius' => $radius,
                ];
            }
        }
        return null;
    }

    private function distanceMeters($lat1, $lon1, $lat2, $lon2)
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earth * $c;
    }

    private function buildLocationTag($distance, $office)
    {
        if ($distance === null || !$office) {
            return 'gps-terekam';
        }
        return $distance <= (float) ($office['radius'] ?? 1000) ? 'inside-radius' : 'outside-radius';
    }

    private function findTodayAttendance($userId, $today)
    {
        $this->ensureAttendanceSchema();
        return Database::fetch('SELECT * FROM mapping_shifts WHERE user_id = :user_id AND tanggal = :tanggal ORDER BY id DESC LIMIT 1', [
            'user_id' => $userId,
            'tanggal' => $today,
        ]);
    }

    private function resolveShiftId($userId)
    {
        if (Database::tableExists('mapping_shifts')) {
            $row = Database::fetch('SELECT shift_id FROM mapping_shifts WHERE user_id = :user_id AND shift_id IS NOT NULL ORDER BY tanggal DESC, id DESC LIMIT 1', ['user_id' => $userId]);
            if (!empty($row['shift_id'])) {
                return (int) $row['shift_id'];
            }
        }
        if (Database::tableExists('shifts')) {
            $row = Database::fetch('SELECT id FROM shifts ORDER BY id ASC LIMIT 1');
            return (int) ($row['id'] ?? 0);
        }
        return 0;
    }

    public function faceRegister()
    {
        flash('success', 'Portal daftar wajah sudah digabung ke Absen Wajah. Ambil selfie pertama langsung dari portal absensi.');
        redirect('attendance/in');
    }

    public function saveFaceRegister()
    {
        $this->ensureUserFaceSchema();
        $userId = (int) ($_POST['user_id'] ?? 0);
        if ($userId <= 0) {
            flash('error', 'Pegawai wajib dipilih.');
            redirect('public-face-register');
        }
        $photoPath = $this->handlePhotoInput('face_photo_data', 'face_photo_file', 'face');
        if ($photoPath === '') {
            flash('error', 'Ambil foto wajah atau upload file terlebih dahulu.');
            redirect('public-face-register');
        }
        Database::execute('UPDATE users SET foto_face_recognition = :foto, face_registered_at = :registered_at, updated_at = :updated_at WHERE id = :id', [
            'foto' => $photoPath,
            'registered_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'id' => $userId,
        ]);
        flash('success', 'Registrasi wajah berhasil disimpan. Pegawai sekarang bisa memakai portal absensi wajah.');
        redirect('public-face-register');
    }

    public function attendanceFace($action = 'checkin')
    {
        $action = trim((string) $action);
        if (!in_array($action, ['checkin', 'checkout'], true)) {
            $action = 'checkin';
        }

        $employees = $this->employees();
        $this->renderPublic('attendance_face', [
            'mode' => $action,
            'employees' => $employees,
            'success' => flash('success'),
            'error' => flash('error'),
            'office' => $this->resolveOfficeLocation(),
        ]);
    }

    public function attendanceKiosk()
    {
        $target = trim((string) ($_GET['action'] ?? ''));
        if ($target === 'checkout' || $target === 'out') {
            redirect('attendance/out');
        }
        redirect('attendance/in');
    }

    public function saveAttendanceKiosk()
    {
        $this->ensureUserFaceSchema();
        $this->ensureAttendanceSchema();
        $userId = (int) ($_POST['user_id'] ?? 0);
        $action = trim((string) ($_POST['attendance_action'] ?? 'checkin'));
        if (!in_array($action, ['checkin', 'checkout'], true)) {
            $action = 'checkin';
        }
        $user = $userId > 0 ? Database::fetch('SELECT * FROM users WHERE id = :id LIMIT 1', ['id' => $userId]) : null;
        if (!$user) {
            flash('error', 'Pegawai tidak ditemukan.');
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }
        $needsFaceRegistration = trim((string) ($user['foto_face_recognition'] ?? '')) === '';

        $latitude = $this->normalizeCoordinate($_POST['latitude'] ?? '');
        $longitude = $this->normalizeCoordinate($_POST['longitude'] ?? '');
        if ($latitude === null || $longitude === null) {
            flash('error', 'Lokasi GPS wajib diambil sebelum absen.');
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }

        $office = $this->resolveOfficeLocation();
        if (!$office || !isset($office['lat'], $office['lng'])) {
            flash('error', 'Lokasi tempat kerja belum diatur. Isi koordinat kantor terlebih dahulu agar radius 1 km bisa dipakai.');
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }

        $distance = $this->distanceMeters($latitude, $longitude, $office['lat'], $office['lng']);
        if ($distance > (float) ($office['radius'] ?? 1000)) {
            flash('error', 'Absensi hanya bisa dilakukan maksimal 1 km dari ' . ($office['name'] ?? 'lokasi kerja') . '. Jarak Anda saat ini sekitar ' . round($distance) . ' meter.');
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }

        $photoPath = $this->handlePhotoInput('attendance_photo_data', 'attendance_photo_file', 'attendance');
        if ($photoPath === '') {
            flash('error', 'Selfie absensi wajib diambil atau diunggah.');
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }

        if ($needsFaceRegistration) {
            Database::execute('UPDATE users SET foto_face_recognition = :foto, face_registered_at = :registered_at, updated_at = :updated_at WHERE id = :id', [
                'foto' => $photoPath,
                'registered_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'id' => $userId,
            ]);
        }

        $today = date('Y-m-d');
        $now = date('H:i');
        $locationTag = $this->buildLocationTag($distance, $office);
        $record = $this->findTodayAttendance($userId, $today);
        $shiftId = $this->resolveShiftId($userId);

        if (!$record) {
            Database::execute('INSERT INTO mapping_shifts (user_id, shift_id, tanggal, status_absen, created_at, updated_at) VALUES (:user_id, :shift_id, :tanggal, :status_absen, :created_at, :updated_at)', [
                'user_id' => $userId,
                'shift_id' => $shiftId ?: null,
                'tanggal' => $today,
                'status_absen' => 'hadir',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $record = $this->findTodayAttendance($userId, $today);
        }

        $note = trim((string) ($_POST['note'] ?? ''));
        if ($note === '') {
            $note = 'Absensi portal wajah';
        }

        if ($action === 'checkin') {
            if (!empty($record['jam_absen'])) {
                flash('error', 'Absen masuk hari ini sudah tercatat.');
                redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
            }
            Database::execute('UPDATE mapping_shifts SET shift_id=:shift_id, jam_absen=:jam_absen, lat_absen=:lat_absen, long_absen=:long_absen, jarak_masuk=:jarak_masuk, foto_jam_absen=:foto_jam_absen, keterangan_masuk=:keterangan_masuk, status_absen=:status_absen, lock_location=:lock_location, updated_at=:updated_at WHERE id=:id', [
                'shift_id' => $shiftId ?: null,
                'jam_absen' => $now,
                'lat_absen' => (string) $latitude,
                'long_absen' => (string) $longitude,
                'jarak_masuk' => (string) round($distance, 2),
                'foto_jam_absen' => $photoPath,
                'keterangan_masuk' => $note,
                'status_absen' => 'hadir',
                'lock_location' => $locationTag,
                'updated_at' => date('Y-m-d H:i:s'),
                'id' => $record['id'],
            ]);
            $message = $needsFaceRegistration
                ? 'Absen masuk berhasil direkam dan selfie pertama otomatis dijadikan data wajah pegawai.'
                : 'Absen masuk berhasil direkam lewat portal wajah.';
            flash('success', $message);
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }

        if (!empty($record['jam_pulang'])) {
            flash('error', 'Absen pulang hari ini sudah tercatat.');
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }
        if (empty($record['jam_absen'])) {
            flash('error', 'Absen masuk belum ada. Mulai dari absen masuk dulu.');
            redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
        }

        Database::execute('UPDATE mapping_shifts SET shift_id=:shift_id, jam_pulang=:jam_pulang, lat_pulang=:lat_pulang, long_pulang=:long_pulang, jarak_pulang=:jarak_pulang, foto_jam_pulang=:foto_jam_pulang, keterangan_pulang=:keterangan_pulang, status_absen=:status_absen, lock_location=:lock_location, updated_at=:updated_at WHERE id=:id', [
            'shift_id' => $shiftId ?: null,
            'jam_pulang' => $now,
            'lat_pulang' => (string) $latitude,
            'long_pulang' => (string) $longitude,
            'jarak_pulang' => (string) round($distance, 2),
            'foto_jam_pulang' => $photoPath,
            'keterangan_pulang' => $note,
            'status_absen' => 'hadir',
            'lock_location' => $locationTag,
            'updated_at' => date('Y-m-d H:i:s'),
            'id' => $record['id'],
        ]);
        $message = $needsFaceRegistration
            ? 'Absen pulang berhasil direkam dan selfie pertama otomatis dijadikan data wajah pegawai.'
            : 'Absen pulang berhasil direkam lewat portal wajah.';
        flash('success', $message);
        redirect($action === 'checkout' ? 'attendance/out' : 'attendance/in');
    }
}
