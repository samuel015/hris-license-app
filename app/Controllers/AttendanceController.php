<?php
class AttendanceController extends Controller
{
    private static $officeSchemaEnsured = false;

    public function index()
    {
        Auth::requireLogin();
        $filters = $this->buildAttendanceFilters();
        $officeLocation = $this->resolveOfficeLocation();
        $employees = Auth::hasRole(['hr']) ? Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC') : [];
        $locations = Database::tableExists('lokasis') ? Database::fetchAll('SELECT id, nama_lokasi FROM lokasis ORDER BY nama_lokasi ASC') : [];

        $this->view('attendance/index', [
            'title' => 'Data Absen',
            'rows' => $this->fetchAttendanceRows($filters),
            'employees' => $employees,
            'locations' => $locations,
            'selectedUserId' => $filters['user_id'],
            'selectedLocationId' => $filters['location_id'],
            'search' => $filters['search'],
            'selectedDate' => $filters['selected_date'],
            'dateFrom' => $filters['date_from'],
            'dateTo' => $filters['date_to'],
            'todaySummary' => $this->getTodaySummary(),
            'officeLocation' => $officeLocation,
        ]);
    }


    public function log()
    {
        Auth::requireLogin();

        // Satu sumber tampilan untuk riwayat absen ada di PageController::show('attendance-log')
        // dan views/pages/attendance_log.php. Method ini disisakan hanya sebagai delegasi
        // supaya tidak ada lagi dua versi tampilan yang berbeda.
        (new PageController())->show('attendance-log');
    }

    public function export()
    {

        Auth::requireLogin();
        $filters = $this->buildAttendanceFilters();
        $officeLocation = $this->resolveOfficeLocation();
        $rows = $this->fetchAttendanceRows($filters);

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $shiftLabel = trim((string) ($row['nama_shift'] ?? '')) ?: '-';
            $shiftStart = trim((string) ($row['shift_masuk'] ?? '')) ?: '--:--';
            $shiftEnd = trim((string) ($row['shift_keluar'] ?? '')) ?: '--:--';
            $locationTag = trim((string) ($row['lock_location'] ?? ''));
            if ($locationTag === 'inside-radius') {
                $locationTag = 'Dalam Radius';
            } elseif ($locationTag === 'outside-radius') {
                $locationTag = 'Luar Radius';
            } elseif ($locationTag === 'gps-terekam') {
                $locationTag = 'GPS Terekam';
            }
            if ($locationTag === '') {
                $locationTag = trim((string) ($officeLocation['nama_lokasi'] ?? '-')) ?: '-';
            }

            $exportRows[] = [
                $index + 1,
                trim((string) ($row['name'] ?? '')) ?: '-',
                $shiftLabel . ' (' . $shiftStart . ' - ' . $shiftEnd . ')',
                $this->formatAttendanceDate($row['tanggal'] ?? ''),
                trim((string) ($row['jam_absen'] ?? '')) ?: 'Belum Absen',
                trim((string) ($row['telat'] ?? '')) !== '' ? trim((string) $row['telat']) . ' menit' : 'Belum Absen',
                trim((string) ($row['jam_absen'] ?? '')) !== '' ? $locationTag : 'Belum Absen',
                trim((string) ($row['foto_jam_absen'] ?? '')) ?: 'Belum Absen',
                trim((string) ($row['keterangan_masuk'] ?? '')) ?: '-',
                trim((string) ($row['jam_pulang'] ?? '')) ?: 'Belum Pulang',
                trim((string) ($row['jam_pulang'] ?? '')) !== '' ? ((trim((string) ($row['pulang_cepat'] ?? '')) !== '' ? trim((string) $row['pulang_cepat']) : '0') . ' menit') : 'Belum Pulang',
                trim((string) ($row['jam_pulang'] ?? '')) !== '' ? $locationTag : 'Belum Pulang',
            ];
        }

        ExportHelper::downloadExcel(
            'data-absen-' . date('Ymd-His') . '.xlsx',
            'Data Absen Pegawai',
            ['No', 'Nama Pegawai', 'Shift', 'Tanggal', 'Jam Masuk', 'Telat', 'Lokasi Masuk', 'Foto Masuk', 'Keterangan Masuk', 'Jam Pulang', 'Pulang Cepat', 'Lokasi Pulang'],
            $exportRows,
            [
                'meta' => [
                    'Pencarian' => $filters['search'] !== '' ? $filters['search'] : 'Semua Data',
                    'Tanggal' => $filters['selected_date'] !== '' ? $filters['selected_date'] : 'Semua Tanggal',
                    'Periode' => ($filters['date_from'] ?: '-') . ' s.d. ' . ($filters['date_to'] ?: '-'),
                    'Lokasi Kantor' => trim((string) ($officeLocation['nama_lokasi'] ?? 'Semua Lokasi')) ?: 'Semua Lokasi',
                ],
                'empty_message' => 'Belum ada data absen untuk filter yang dipilih.',
            ]
        );
}

    public function form($requestedAction = null)
    {
        $requestedAction = $this->normalizeAttendanceAction($requestedAction ?: $this->input('action'));
        if (!Auth::check()) {
            if (in_array($requestedAction, ['checkin', 'checkout'], true)) {
                (new PublicPortalController())->attendanceFace($requestedAction);
                return;
            }
            Auth::requireLogin();
        }

        $users = Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
        $shifts = Database::fetchAll('SELECT id, nama_shift FROM shifts ORDER BY nama_shift ASC');
        $id = (int) $this->input('id', 0);
        $row = $id ? Database::fetch('SELECT * FROM mapping_shifts WHERE id=:id', ['id' => $id]) : null;

        if ($row && !Auth::hasRole(['hr']) && (int) $row['user_id'] !== (int) $_SESSION['user']['id']) {
            flash('error', 'Anda tidak bisa mengubah absensi milik user lain.');
            redirect('attendance');
        }

        $today = date('Y-m-d');
        $userId = (int) $_SESSION['user']['id'];
        $todayRecord = $this->findAttendanceByUserAndDate($userId, $today);
        $todayShift = $this->resolveShiftForUser($userId, $today, $todayRecord);
        $todayLocation = $this->resolveOfficeLocation();
        $quickState = $this->getQuickAttendanceState($todayRecord);

        if (!$requestedAction && !$id) {
            $requestedAction = $quickState === 'checkout' ? 'checkout' : 'checkin';
        }

        $quickActionStatus = 'ready';
        $quickActionMessage = '';
        if ($requestedAction === 'checkin' && $quickState === 'checkout') {
            $quickActionStatus = 'done';
            $quickActionMessage = 'Absen masuk hari ini sudah tercatat. Silakan gunakan menu Absen Out untuk menyelesaikan check-out.';
        } elseif ($requestedAction === 'checkout' && $quickState === 'checkin') {
            $quickActionStatus = 'blocked';
            $quickActionMessage = 'Anda belum melakukan absen masuk hari ini. Silakan mulai dari menu Absen In.';
        } elseif ($quickState === 'completed') {
            $quickActionStatus = 'completed';
            $quickActionMessage = 'Absensi masuk dan pulang hari ini sudah lengkap.';
        }

        $pageTitle = 'Absen Cepat';
        if ($id) {
            $pageTitle = 'Edit Absensi';
        } elseif ($requestedAction === 'checkout') {
            $pageTitle = 'Absen Out';
        } elseif ($requestedAction === 'checkin') {
            $pageTitle = 'Absen In';
        }

        $this->view('attendance/form', [
            'title' => $pageTitle,
            'row' => $row,
            'users' => $users,
            'shifts' => $shifts,
            'todayRecord' => $todayRecord,
            'todayShift' => $todayShift,
            'todayLocation' => $todayLocation,
            'canQuickAttendance' => $this->canUseQuickAttendance(),
            'quickState' => $quickState,
            'requestedQuickAction' => $requestedAction,
            'quickActionStatus' => $quickActionStatus,
            'quickActionMessage' => $quickActionMessage,
        ]);
    }

    public function save()
    {
        Auth::requireRoles(['hr']);
        $id = (int) $this->input('id', 0);

        $userId = (int) $this->input('user_id');
        $jamMasuk = $this->input('jam_absen');
        $jamPulang = $this->input('jam_pulang');
        $shift = Database::fetch('SELECT * FROM shifts WHERE id=:id', ['id' => (int) $this->input('shift_id')]);

        $telat = 0;
        $pulangCepat = 0;
        if ($shift && $jamMasuk) {
            $telat = $this->minutesLate($shift['jam_masuk'], $jamMasuk);
        }
        if ($shift && $jamPulang) {
            $pulangCepat = $this->minutesEarly($shift['jam_keluar'], $jamPulang);
        }

        $params = [
            'user_id' => $userId,
            'shift_id' => (int) $this->input('shift_id'),
            'tanggal' => $this->input('tanggal'),
            'jam_absen' => $jamMasuk,
            'jam_pulang' => $jamPulang,
            'telat' => (string) $telat,
            'pulang_cepat' => (string) $pulangCepat,
            'keterangan_masuk' => $this->input('keterangan_masuk'),
            'keterangan_pulang' => $this->input('keterangan_pulang'),
            'status_absen' => $this->input('status_absen', 'hadir'),
            'deskripsi' => $this->input('deskripsi'),
        ];

        if ($id) {
            Database::execute('UPDATE mapping_shifts SET user_id=:user_id, shift_id=:shift_id, tanggal=:tanggal, jam_absen=:jam_absen, jam_pulang=:jam_pulang, telat=:telat, pulang_cepat=:pulang_cepat, keterangan_masuk=:keterangan_masuk, keterangan_pulang=:keterangan_pulang, status_absen=:status_absen, deskripsi=:deskripsi, updated_at=:updated_at WHERE id=:id', $params + ['updated_at' => date('Y-m-d H:i:s'), 'id' => $id]);
            flash('success', 'Absensi berhasil diperbarui.');
        } else {
            Database::execute('INSERT INTO mapping_shifts (user_id, shift_id, tanggal, jam_absen, jam_pulang, telat, pulang_cepat, keterangan_masuk, keterangan_pulang, status_absen, deskripsi, created_at, updated_at) VALUES (:user_id, :shift_id, :tanggal, :jam_absen, :jam_pulang, :telat, :pulang_cepat, :keterangan_masuk, :keterangan_pulang, :status_absen, :deskripsi, :created_at, :updated_at)', $params + ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            flash('success', 'Absensi manual berhasil disimpan.');
        }
        redirect('attendance');
    }

    public function quickSave()
    {
        Auth::requireLogin();
        if (!$this->canUseQuickAttendance()) {
            flash('error', 'Role Anda belum diizinkan memakai absen cepat.');
            redirect(Auth::homeRoute());
        }

        $userId = (int) $_SESSION['user']['id'];
        $today = date('Y-m-d');
        $record = $this->findAttendanceByUserAndDate($userId, $today);
        $shift = $this->resolveShiftForUser($userId, $today, $record);
        $location = $this->resolveOfficeLocation();
        $state = $this->getQuickAttendanceState($record);
        $requestedAction = $this->normalizeAttendanceAction($this->input('attendance_action'));

        if ($state === 'completed') {
            flash('error', 'Absensi hari ini sudah lengkap.');
            redirect('attendance/out');
        }

        if (!$shift) {
            flash('error', 'Shift belum tersedia. Tambahkan shift terlebih dahulu.');
            redirect($this->routeForQuickAction($requestedAction ?: 'checkin'));
        }

        if (!$location || empty($location['lat_kantor']) || empty($location['long_kantor'])) {
            flash('error', 'Titik GPS rumah sakit / area absensi belum diatur oleh super admin. Buka menu Pengaturan Rumah Sakit terlebih dahulu.');
            redirect($this->routeForQuickAction($requestedAction ?: 'checkin'));
        }

        if ($requestedAction === 'checkin' && $state !== 'checkin') {
            flash('error', 'Absen masuk sudah tercatat. Lanjutkan dengan menu Absen Out.');
            redirect('attendance/out');
        }
        if ($requestedAction === 'checkout' && $state !== 'checkout') {
            flash('error', 'Anda belum bisa absen pulang sebelum absen masuk.');
            redirect('attendance/in');
        }

        $latitude = $this->normalizeCoordinate($this->input('latitude'));
        $longitude = $this->normalizeCoordinate($this->input('longitude'));
        if ($latitude === null || $longitude === null) {
            flash('error', 'Lokasi GPS belum terbaca. Aktifkan izin lokasi lalu coba lagi.');
            redirect($this->routeForQuickAction($requestedAction ?: $state));
        }

        try {
            $photoRelativePath = $this->handleAttendancePhotoUpload($requestedAction === 'checkout' ? 'pulang' : 'masuk');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect($this->routeForQuickAction($requestedAction ?: $state));
        }

        $distance = $this->calculateDistanceToLocation($latitude, $longitude, $location);
        $lockLocation = $this->buildLocationTag($distance, $location);
        $note = trim((string) $this->input('note', ''));
        $now = date('H:i');
        $record = $record ?: $this->createTodayAttendance($userId, $shift['id'], $today);

        if (($requestedAction ?: $state) === 'checkin') {
            $telat = $this->minutesLate($shift['jam_masuk'], $now);
            Database::execute('UPDATE mapping_shifts
                SET shift_id = :shift_id,
                    jam_absen = :jam_absen,
                    telat = :telat,
                    lat_absen = :lat_absen,
                    long_absen = :long_absen,
                    jarak_masuk = :jarak_masuk,
                    foto_jam_absen = :foto_jam_absen,
                    keterangan_masuk = :keterangan_masuk,
                    status_absen = :status_absen,
                    lock_location = :lock_location,
                    updated_at = :updated_at
                WHERE id = :id', [
                'shift_id' => $shift['id'],
                'jam_absen' => $now,
                'telat' => (string) $telat,
                'lat_absen' => $latitude,
                'long_absen' => $longitude,
                'jarak_masuk' => $distance !== null ? (string) round($distance, 2) : null,
                'foto_jam_absen' => $photoRelativePath,
                'keterangan_masuk' => $note,
                'status_absen' => 'hadir',
                'lock_location' => $lockLocation,
                'updated_at' => date('Y-m-d H:i:s'),
                'id' => $record['id'],
            ]);
            flash('success', 'Absen in berhasil direkam dengan selfie dan GPS rumah sakit.');
            redirect('attendance/out');
        }

        $pulangCepat = $this->minutesEarly($shift['jam_keluar'], $now);
        Database::execute('UPDATE mapping_shifts
            SET shift_id = :shift_id,
                jam_pulang = :jam_pulang,
                pulang_cepat = :pulang_cepat,
                lat_pulang = :lat_pulang,
                long_pulang = :long_pulang,
                jarak_pulang = :jarak_pulang,
                foto_jam_pulang = :foto_jam_pulang,
                keterangan_pulang = :keterangan_pulang,
                status_absen = :status_absen,
                lock_location = :lock_location,
                updated_at = :updated_at
            WHERE id = :id', [
            'shift_id' => $shift['id'],
            'jam_pulang' => $now,
            'pulang_cepat' => (string) $pulangCepat,
            'lat_pulang' => $latitude,
            'long_pulang' => $longitude,
            'jarak_pulang' => $distance !== null ? (string) round($distance, 2) : null,
            'foto_jam_pulang' => $photoRelativePath,
            'keterangan_pulang' => $note,
            'status_absen' => 'hadir',
            'lock_location' => $lockLocation,
            'updated_at' => date('Y-m-d H:i:s'),
            'id' => $record['id'],
        ]);
        flash('success', 'Absen out berhasil direkam dengan selfie dan GPS rumah sakit.');
        redirect('attendance/out');
    }

    public function delete()
    {
        Auth::requireRoles(['hr']);
        Database::execute('DELETE FROM mapping_shifts WHERE id=:id', ['id' => (int) $this->input('id')]);
        flash('success', 'Data absensi berhasil dihapus.');
        redirect('attendance');
    }


    private function buildAttendanceFilters()
    {
        $selectedDate = trim((string) $this->input('tanggal', ''));
        $dateFrom = trim((string) $this->input('date_from', ''));
        $dateTo = trim((string) $this->input('date_to', ''));
        $search = trim((string) $this->input('search', ''));
        $locationId = (int) $this->input('location_id', 0);

        if ($selectedDate !== '') {
            if ($dateFrom === '') {
                $dateFrom = $selectedDate;
            }
            if ($dateTo === '') {
                $dateTo = $selectedDate;
            }
        }

        if ($dateFrom !== '' && $dateTo !== '' && strcmp($dateFrom, $dateTo) > 0) {
            $swap = $dateFrom;
            $dateFrom = $dateTo;
            $dateTo = $swap;
        }

        $userId = (int) $this->input('user_id', 0);
        if (!Auth::hasRole(['hr'])) {
            $userId = (int) $_SESSION['user']['id'];
        }

        return [
            'user_id' => $userId,
            'location_id' => $locationId,
            'search' => $search,
            'selected_date' => $selectedDate,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];
    }

    private function fetchAttendanceRows($filters)
    {
        $sql = 'SELECT m.*, u.name, u.role_id, u.lokasi_id, r.nama_role AS role_name,
                       s.nama_shift, s.jam_masuk AS shift_masuk, s.jam_keluar AS shift_keluar,
                       l.nama_lokasi AS assigned_location_name
                FROM mapping_shifts m
                LEFT JOIN users u ON u.id = m.user_id
                LEFT JOIN roles r ON r.id = u.role_id
                LEFT JOIN shifts s ON s.id = m.shift_id
                LEFT JOIN lokasis l ON l.id = u.lokasi_id';

        $params = [];
        $where = [];

        if (!empty($filters['user_id'])) {
            $where[] = 'm.user_id = :user_id';
            $params['user_id'] = (int) $filters['user_id'];
        }
        if (!empty($filters['location_id'])) {
            $where[] = 'u.lokasi_id = :location_id';
            $params['location_id'] = (int) $filters['location_id'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(u.name LIKE :search OR COALESCE(r.nama_role, "") LIKE :search OR COALESCE(l.nama_lokasi, "") LIKE :search)';
            $params['search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'm.tanggal >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'm.tanggal <= :date_to';
            $params['date_to'] = $filters['date_to'];
        }

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY m.tanggal DESC, m.id DESC';
        $rows = Database::fetchAll($sql, $params);
        if (Database::tableExists('overtime_entries')) {
            $map = [];
            foreach (Database::fetchAll('SELECT user_id, tanggal FROM overtime_entries') as $ot) {
                $map[((int) ($ot['user_id'] ?? 0)) . '|' . (string) ($ot['tanggal'] ?? '')] = true;
            }
            foreach ($rows as &$row) {
                $row['is_overtime'] = !empty($map[((int) ($row['user_id'] ?? 0)) . '|' . (string) ($row['tanggal'] ?? '')]) ? 1 : 0;
            }
            unset($row);
        }
        return $rows;
    }

    private function formatAttendanceDate($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '-';
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return $value;
        }

        return date('d/m/Y', $timestamp);
    }

    private function canUseQuickAttendance()
    {
        return Auth::hasRole(['dokter', 'perawat', 'hr', 'security']);
    }

    private function getTodaySummary()
    {
        $today = date('Y-m-d');
        $baseWhere = 'tanggal = :tanggal';
        $params = ['tanggal' => $today];
        if (!Auth::hasRole(['hr'])) {
            $baseWhere .= ' AND user_id = :user_id';
            $params['user_id'] = (int) $_SESSION['user']['id'];
        }

        return [
            'hadir' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM mapping_shifts WHERE ' . $baseWhere . ' AND jam_absen IS NOT NULL', $params)['total'] ?? 0),
            'belum_pulang' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM mapping_shifts WHERE ' . $baseWhere . ' AND jam_absen IS NOT NULL AND (jam_pulang IS NULL OR jam_pulang = "")', $params)['total'] ?? 0),
            'selesai' => (int) (Database::fetch('SELECT COUNT(*) AS total FROM mapping_shifts WHERE ' . $baseWhere . ' AND jam_absen IS NOT NULL AND jam_pulang IS NOT NULL AND jam_pulang != ""', $params)['total'] ?? 0),
        ];
    }

    private function findAttendanceByUserAndDate($userId, $date)
    {
        return Database::fetch('SELECT * FROM mapping_shifts WHERE user_id = :user_id AND tanggal = :tanggal ORDER BY id DESC LIMIT 1', [
            'user_id' => $userId,
            'tanggal' => $date,
        ]);
    }

    private function resolveShiftForUser($userId, $date, $record = null)
    {
        $shiftId = 0;
        if ($record && !empty($record['shift_id'])) {
            $shiftId = (int) $record['shift_id'];
        }

        if ($shiftId <= 0) {
            $mapping = Database::fetch('SELECT shift_id FROM mapping_shifts WHERE user_id = :user_id AND tanggal = :tanggal AND shift_id IS NOT NULL ORDER BY id DESC LIMIT 1', [
                'user_id' => $userId,
                'tanggal' => $date,
            ]);
            if ($mapping && !empty($mapping['shift_id'])) {
                $shiftId = (int) $mapping['shift_id'];
            }
        }

        if ($shiftId <= 0) {
            $fallback = Database::fetch('SELECT * FROM shifts ORDER BY id ASC LIMIT 1');
            return $fallback ?: null;
        }

        return Database::fetch('SELECT * FROM shifts WHERE id = :id LIMIT 1', ['id' => $shiftId]);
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
                'nama_lokasi' => $setting['nama_kantor'] ?: 'Rumah Sakit Utama',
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
            'nama_lokasi' => 'Rumah Sakit Utama',
            'lat_kantor' => '',
            'long_kantor' => '',
            'radius' => '0',
            'keterangan' => '',
        ];
    }

    private function getQuickAttendanceState($record)
    {
        if (!$record || empty($record['jam_absen'])) {
            return 'checkin';
        }
        if (empty($record['jam_pulang'])) {
            return 'checkout';
        }
        return 'completed';
    }

    private function createTodayAttendance($userId, $shiftId, $date)
    {
        Database::execute('INSERT INTO mapping_shifts (user_id, shift_id, tanggal, status_absen, created_at, updated_at) VALUES (:user_id, :shift_id, :tanggal, :status_absen, :created_at, :updated_at)', [
            'user_id' => $userId,
            'shift_id' => $shiftId,
            'tanggal' => $date,
            'status_absen' => 'belum_absen',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return Database::fetch('SELECT * FROM mapping_shifts WHERE id = :id LIMIT 1', ['id' => Database::lastInsertId()]);
    }

    private function normalizeAttendanceAction($action)
    {
        $action = trim((string) $action);
        if (in_array($action, ['in', 'checkin'], true)) {
            return 'checkin';
        }
        if (in_array($action, ['out', 'checkout'], true)) {
            return 'checkout';
        }
        return null;
    }

    private function routeForQuickAction($action)
    {
        return $action === 'checkout' ? 'attendance/out' : 'attendance/in';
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

    private function handleAttendancePhotoUpload($type)
    {
        $base64Photo = trim((string) $this->input('attendance_photo_data', ''));
        if ($base64Photo !== '') {
            return $this->storeBase64AttendancePhoto($base64Photo, $type);
        }

        if (!isset($_FILES['attendance_photo']) || (int) ($_FILES['attendance_photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('Foto selfie wajib diambil saat absen.');
        }

        $file = $_FILES['attendance_photo'];
        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload foto gagal. Pastikan kamera aktif lalu coba lagi.');
        }

        $tmp = isset($file['tmp_name']) ? $file['tmp_name'] : '';
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            throw new RuntimeException('File foto tidak valid.');
        }

        $mime = function_exists('mime_content_type') ? mime_content_type($tmp) : '';
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($allowed[$mime])) {
            throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
        }

        $dir = public_path('uploads/attendance');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $filename = 'att-' . $type . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        $destination = $dir . '/' . $filename;
        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('Foto gagal disimpan ke server.');
        }

        return 'uploads/attendance/' . $filename;
    }

    private function storeBase64AttendancePhoto($payload, $type)
    {
        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $payload, $matches)) {
            throw new RuntimeException('Format foto kamera tidak valid.');
        }

        $extensionMap = [
            'jpeg' => 'jpg',
            'jpg' => 'jpg',
            'png' => 'png',
            'webp' => 'webp',
        ];
        $extension = $extensionMap[strtolower($matches[1])] ?? 'jpg';
        $binary = base64_decode(substr($payload, strpos($payload, ',') + 1), true);
        if ($binary === false) {
            throw new RuntimeException('Foto kamera gagal diproses.');
        }

        $dir = public_path('uploads/attendance');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $filename = 'att-' . $type . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
        $destination = $dir . '/' . $filename;
        if (file_put_contents($destination, $binary) === false) {
            throw new RuntimeException('Foto kamera gagal disimpan ke server.');
        }

        return 'uploads/attendance/' . $filename;
    }

    private function minutesLate($start, $actual)
    {
        $a = strtotime(date('Y-m-d') . ' ' . $start . ':00');
        $b = strtotime(date('Y-m-d') . ' ' . $actual . ':00');
        if ($b <= $a) {
            return 0;
        }
        return (int) floor(($b - $a) / 60);
    }

    private function minutesEarly($end, $actual)
    {
        $a = strtotime(date('Y-m-d') . ' ' . $end . ':00');
        $b = strtotime(date('Y-m-d') . ' ' . $actual . ':00');
        if ($b >= $a) {
            return 0;
        }
        return (int) floor(($a - $b) / 60);
    }
}
