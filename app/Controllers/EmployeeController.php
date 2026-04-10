<?php
class EmployeeController extends Controller
{
    private function ensureRoleSetup()
    {
        RoleManager::ensureSchema();
    }

    private function ensureLocationSchema()
    {
        if (!Database::tableExists('lokasis')) {
            return;
        }

        if (!Database::columnExists('lokasis', 'tipe_lokasi')) {
            Database::execute(Database::isSqlite()
                ? 'ALTER TABLE lokasis ADD COLUMN tipe_lokasi TEXT NULL'
                : 'ALTER TABLE lokasis ADD COLUMN tipe_lokasi VARCHAR(100) NULL AFTER nama_lokasi');
        }
    }


    private function ensureEmployeeSchema()
    {
        $columns = [
            'manager_id' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN manager_id INTEGER NULL' : 'ALTER TABLE users ADD COLUMN manager_id BIGINT NULL AFTER role_id',
            'kontak_darurat_nama' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN kontak_darurat_nama TEXT NULL' : 'ALTER TABLE users ADD COLUMN kontak_darurat_nama VARCHAR(255) NULL AFTER telepon',
            'kontak_darurat_telepon' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN kontak_darurat_telepon TEXT NULL' : 'ALTER TABLE users ADD COLUMN kontak_darurat_telepon VARCHAR(100) NULL AFTER kontak_darurat_nama',
            'kontak_darurat_hubungan' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN kontak_darurat_hubungan TEXT NULL' : 'ALTER TABLE users ADD COLUMN kontak_darurat_hubungan VARCHAR(100) NULL AFTER kontak_darurat_telepon',
            'foto_face_recognition' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN foto_face_recognition TEXT NULL' : 'ALTER TABLE users ADD COLUMN foto_face_recognition VARCHAR(255) NULL AFTER foto_karyawan',
            'face_registered_at' => Database::isSqlite() ? 'ALTER TABLE users ADD COLUMN face_registered_at TEXT NULL' : 'ALTER TABLE users ADD COLUMN face_registered_at DATETIME NULL AFTER foto_face_recognition',
        ];
        foreach ($columns as $column => $sql) {
            if (!Database::columnExists('users', $column)) {
                Database::execute($sql);
            }
        }
    }

    private function ensureDocumentFilesTable()
    {
        if (Database::tableExists('document_files')) {
            return;
        }
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS document_files (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                category VARCHAR(100) NULL,
                title VARCHAR(255) NOT NULL,
                file_path VARCHAR(255) NOT NULL,
                original_name VARCHAR(255) NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS document_files (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT UNSIGNED NULL,
                category VARCHAR(100) NULL,
                title VARCHAR(255) NOT NULL,
                file_path VARCHAR(255) NOT NULL,
                original_name VARCHAR(255) NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                KEY idx_document_files_user (user_id),
                KEY idx_document_files_category (category)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    private function employeeExportColumns()
    {
        return [
            'name','username','email','telepon','alamat','lokasi_id','jabatan_id','division_id','role_id','manager_id','tgl_lahir','gender','tgl_join','masa_berlaku','status_pajak_id','ktp','kartu_keluarga','bpjs_kesehatan','bpjs_ketenagakerjaan','npwp','sim','no_pkwt','no_kontrak','tanggal_mulai_pkwt','tanggal_berakhir_pkwt','rekening','nama_rekening','izin_cuti','izin_lainnya','izin_telat','izin_pulang_cepat','gaji_pokok','tunjangan_makan','tunjangan_transport','tunjangan_bpjs_kesehatan','tunjangan_bpjs_ketenagakerjaan','lembur','kehadiran','thr','bonus_pribadi','bonus_team','bonus_jackpot','izin','terlambat','mangkir','saldo_kasbon','potongan_bpjs_kesehatan','potongan_bpjs_ketenagakerjaan','kontak_darurat_nama','kontak_darurat_telepon','kontak_darurat_hubungan'
        ];
    }

    private function normalizeImportHeader($header)
    {
        $header = strtolower(trim((string) $header));
        $header = preg_replace('/[^a-z0-9]+/', '_', $header);
        $aliases = [
            'nama' => 'name',
            'nama_pegawai' => 'name',
            'nomor_handphone' => 'telepon',
            'nomor_hp' => 'telepon',
            'phone' => 'telepon',
            'jabatan' => 'jabatan_id',
            'divisi' => 'division_id',
            'lokasi' => 'lokasi_id',
            'role' => 'role_id',
            'manager' => 'manager_id',
            'kontak_darurat_no_tlp' => 'kontak_darurat_telepon',
            'kontak_darurat_no_telp' => 'kontak_darurat_telepon',
            'kontak_darurat_hub' => 'kontak_darurat_hubungan',
        ];
        return $aliases[$header] ?? $header;
    }

    private function lookupIdByName($table, $idColumn, $nameColumn, $value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return 0;
        }
        if (ctype_digit($value)) {
            return (int) $value;
        }
        if (!Database::tableExists($table)) {
            return 0;
        }
        $row = Database::fetch('SELECT ' . $idColumn . ' AS id FROM ' . $table . ' WHERE ' . $nameColumn . ' = :value LIMIT 1', ['value' => $value]);
        return (int) ($row['id'] ?? 0);
    }

    private function importCell(array $row, $key, $default = '')
    {
        return isset($row[$key]) ? trim((string) $row[$key]) : $default;
    }
    private function taxStatusOptions()
    {
        return [
            1 => 'TK/0',
            2 => 'TK/1',
            3 => 'TK/2',
            4 => 'TK/3',
            5 => 'K/0',
            6 => 'K/1',
            7 => 'K/2',
            8 => 'K/3',
        ];
    }

    private function uploadEmployeePhoto($current = null)
    {
        if (empty($_FILES['foto_karyawan']) || !isset($_FILES['foto_karyawan']['error'])) {
            return $current;
        }

        $file = $_FILES['foto_karyawan'];
        if ((int) $file['error'] === UPLOAD_ERR_NO_FILE) {
            return $current;
        }

        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Upload foto pegawai gagal. Silakan coba lagi.');
            return $current;
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $mime = function_exists('mime_content_type') ? (string) mime_content_type($file['tmp_name']) : (string) ($file['type'] ?? '');
        if (!isset($allowed[$mime])) {
            flash('error', 'Format foto harus JPG, PNG, atau WEBP.');
            return $current;
        }

        $uploadDir = public_path('uploads/employees');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = 'pegawai_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        $target = $uploadDir . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            flash('error', 'File foto tidak bisa disimpan ke server.');
            return $current;
        }

        return 'uploads/employees/' . $filename;
    }

    private function uploadFacePhoto($current = null)
    {
        if (empty($_FILES['face_photo']) || !isset($_FILES['face_photo']['error'])) {
            return $current;
        }

        $file = $_FILES['face_photo'];
        if ((int) $file['error'] === UPLOAD_ERR_NO_FILE) {
            return $current;
        }

        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Upload referensi wajah gagal. Silakan coba lagi.');
            return $current;
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $mime = function_exists('mime_content_type') ? (string) mime_content_type($file['tmp_name']) : (string) ($file['type'] ?? '');
        if (!isset($allowed[$mime])) {
            flash('error', 'Format referensi wajah harus JPG, PNG, atau WEBP.');
            return $current;
        }

        $uploadDir = public_path('uploads/faces');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = 'face_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        $target = $uploadDir . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            flash('error', 'File referensi wajah tidak bisa disimpan ke server.');
            return $current;
        }

        return 'uploads/faces/' . $filename;
    }

    private function intInput($key, $default = 0)
    {
        $raw = (string) $this->input($key, $default);
        $clean = preg_replace('/[^0-9-]/', '', $raw);
        if ($clean === '' || $clean === '-') {
            return (int) $default;
        }
        return (int) $clean;
    }

    private function userColumnExists($column)
    {
        static $cache = [];
        if (!array_key_exists($column, $cache)) {
            $cache[$column] = Database::columnExists('users', $column);
        }
        return $cache[$column];
    }

    private function filterUserPayload(array $payload)
    {
        $filtered = [];
        foreach ($payload as $column => $value) {
            if ($this->userColumnExists($column)) {
                $filtered[$column] = $value;
            }
        }
        return $filtered;
    }

    private function updateUserRecord($id, array $payload)
    {
        $payload = $this->filterUserPayload($payload);
        if (!$payload) {
            return;
        }

        $sets = [];
        foreach ($payload as $column => $_value) {
            $sets[] = $column . '=:' . $column;
        }
        $payload['id'] = $id;
        Database::execute('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id=:id', $payload);
    }

    private function insertUserRecord(array $payload)
    {
        $payload = $this->filterUserPayload($payload);
        if (!$payload) {
            throw new RuntimeException('Tidak ada kolom yang cocok untuk disimpan ke tabel users.');
        }

        $columns = array_keys($payload);
        $placeholders = array_map(function ($column) {
            return ':' . $column;
        }, $columns);

        Database::execute(
            'INSERT INTO users (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')',
            $payload
        );
    }

    public function index()
    {
        Auth::requireRoles(['hr']);
        $this->ensureRoleSetup();
        $this->ensureEmployeeSchema();
        $search = trim((string) $this->input('search', ''));

        $sql = 'SELECT u.*, r.nama_role AS role_name, r.slug AS role_slug';
        $joins = ' FROM users u LEFT JOIN roles r ON r.id = u.role_id';

        if (Database::tableExists('lokasis') && $this->userColumnExists('lokasi_id')) {
            $sql .= ', l.nama_lokasi AS lokasi_name';
            $joins .= ' LEFT JOIN lokasis l ON l.id = u.lokasi_id';
        } else {
            $sql .= ', NULL AS lokasi_name';
        }

        if (Database::tableExists('jabatans') && $this->userColumnExists('jabatan_id')) {
            $sql .= ', j.nama_jabatan AS jabatan_name';
            $joins .= ' LEFT JOIN jabatans j ON j.id = u.jabatan_id';
        } else {
            $sql .= ', NULL AS jabatan_name';
        }

        if (Database::tableExists('divisions') && $this->userColumnExists('division_id')) {
            $sql .= ', d.nama_divisi AS division_name';
            $joins .= ' LEFT JOIN divisions d ON d.id = u.division_id';
        } else {
            $sql .= ', NULL AS division_name';
        }

        $sql .= $joins;
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE u.name LIKE :q OR u.username LIKE :q OR u.email LIKE :q OR r.nama_role LIKE :q';
            if (Database::tableExists('lokasis') && $this->userColumnExists('lokasi_id')) {
                $sql .= ' OR l.nama_lokasi LIKE :q';
            }
            if (Database::tableExists('jabatans') && $this->userColumnExists('jabatan_id')) {
                $sql .= ' OR j.nama_jabatan LIKE :q';
            }
            if (Database::tableExists('divisions') && $this->userColumnExists('division_id')) {
                $sql .= ' OR d.nama_divisi LIKE :q';
            }
            $params['q'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY u.id DESC';

        $rows = Database::fetchAll($sql, $params);

        $activeCount = 0;
        $leaveCount = 0;
        $newThisMonth = 0;
        $faceVerifiedCount = 0;
        $facePendingCount = 0;
        $currentMonth = date('Y-m');
        foreach ($rows as $row) {
            $status = strtolower((string) ($row['is_admin'] ?? 'user'));
            if ($status !== 'inactive' && $status !== 'keluar') {
                $activeCount++;
            }
            if (!empty($row['izin_cuti']) && (int) $row['izin_cuti'] > 0) {
                $leaveCount++;
            }
            $createdAt = (string) ($row['created_at'] ?? '');
            if ($createdAt !== '' && substr($createdAt, 0, 7) === $currentMonth) {
                $newThisMonth++;
            }
            if (trim((string) ($row['foto_face_recognition'] ?? '')) !== '') {
                $faceVerifiedCount++;
            } else {
                $facePendingCount++;
            }
        }

        $this->view('employees/index', [
            'title' => 'Pegawai',
            'rows' => $rows,
            'search' => $search,
            'stats' => [
                'total' => count($rows),
                'active' => $activeCount,
                'leave' => $leaveCount,
                'new_this_month' => $newThisMonth,
                'face_verified' => $faceVerifiedCount,
                'face_pending' => $facePendingCount,
            ],
        ]);
    }

    public function form()
    {
        Auth::requireRoles(['hr']);
        $this->ensureRoleSetup();
        $this->ensureEmployeeSchema();
        $this->ensureLocationSchema();
        $id = (int) $this->input('id', 0);
        $row = $id ? Database::fetch('SELECT * FROM users WHERE id = :id', ['id' => $id]) : null;
        $roles = RoleManager::getAssignableEmployeeRoles();
        $locations = Database::tableExists('lokasis')
            ? Database::fetchAll('SELECT id, nama_lokasi, tipe_lokasi, radius, lat_kantor, long_kantor FROM lokasis ORDER BY nama_lokasi ASC')
            : [];
        $jabatans = Database::tableExists('jabatans')
            ? Database::fetchAll('SELECT id, nama_jabatan FROM jabatans ORDER BY nama_jabatan ASC')
            : [];
        $divisions = Database::tableExists('divisions')
            ? Database::fetchAll('SELECT id, nama_divisi FROM divisions ORDER BY nama_divisi ASC')
            : [];
        $currentRole = isset($row['role_id']) && $row['role_id'] ? RoleManager::find((int) $row['role_id']) : null;
        $managers = Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
        $this->ensureDocumentFilesTable();
        $employeeDocuments = $id ? Database::fetchAll('SELECT * FROM document_files WHERE user_id = :user_id ORDER BY created_at DESC, id DESC', ['user_id' => $id]) : [];
        $this->view('employees/form', [
            'title' => $id ? 'Edit Pegawai' : 'Tambah Pegawai',
            'row' => $row,
            'roles' => $roles,
            'locations' => $locations,
            'jabatans' => $jabatans,
            'divisions' => $divisions,
            'taxOptions' => $this->taxStatusOptions(),
            'currentRole' => $currentRole,
            'managers' => $managers,
            'employeeDocuments' => $employeeDocuments,
        ]);
    }

    public function save()
    {
        Auth::requireRoles(['hr']);
        $this->ensureRoleSetup();
        $this->ensureEmployeeSchema();

        $id = (int) $this->input('id', 0);
        $roleId = (int) $this->input('role_id', 0);
        $role = $roleId > 0 ? RoleManager::find($roleId) : null;
        $dashboardAccess = strtolower((string) $this->input('dashboard_access', 'user'));
        if (!in_array($dashboardAccess, ['user', 'admin'], true)) {
            $dashboardAccess = 'user';
        }

        $photoPath = $this->uploadEmployeePhoto($this->input('existing_foto_karyawan'));
        $existingFacePhoto = trim((string) $this->input('existing_foto_face_recognition'));
        $existingFaceRegisteredAt = trim((string) $this->input('existing_face_registered_at'));
        $facePhotoPath = $this->uploadFacePhoto($existingFacePhoto);

        $data = [
            'name' => trim((string) $this->input('name')),
            'username' => trim((string) $this->input('username')),
            'email' => trim((string) $this->input('email')),
            'telepon' => trim((string) $this->input('telepon')),
            'kontak_darurat_nama' => trim((string) $this->input('kontak_darurat_nama')),
            'kontak_darurat_telepon' => trim((string) $this->input('kontak_darurat_telepon')),
            'kontak_darurat_hubungan' => trim((string) $this->input('kontak_darurat_hubungan')),
            'password_plain' => (string) $this->input('password'),
            'role_id' => $role ? (int) $role['id'] : null,
            'manager_id' => (int) $this->input('manager_id', 0),
            'is_admin' => $dashboardAccess,
            'alamat' => trim((string) $this->input('alamat')),
            'lokasi_id' => (int) $this->input('lokasi_id', 0),
            'jabatan_id' => (int) $this->input('jabatan_id', 0),
            'division_id' => (int) $this->input('division_id', 0),
            'status_pajak_id' => (int) $this->input('status_pajak_id', 0),
            'tgl_lahir' => $this->input('tgl_lahir'),
            'gender' => $this->input('gender'),
            'tgl_join' => $this->input('tgl_join'),
            'foto_karyawan' => $photoPath,
            'masa_berlaku' => $this->input('masa_berlaku'),
            'ktp' => trim((string) $this->input('ktp')),
            'kartu_keluarga' => trim((string) $this->input('kartu_keluarga')),
            'bpjs_kesehatan' => trim((string) $this->input('bpjs_kesehatan')),
            'bpjs_ketenagakerjaan' => trim((string) $this->input('bpjs_ketenagakerjaan')),
            'npwp' => trim((string) $this->input('npwp')),
            'sim' => trim((string) $this->input('sim')),
            'no_pkwt' => trim((string) $this->input('no_pkwt')),
            'no_kontrak' => trim((string) $this->input('no_kontrak')),
            'tanggal_mulai_pkwt' => $this->input('tanggal_mulai_pkwt'),
            'tanggal_berakhir_pkwt' => $this->input('tanggal_berakhir_pkwt'),
            'rekening' => trim((string) $this->input('rekening')),
            'nama_rekening' => trim((string) $this->input('nama_rekening')),
            'izin_cuti' => $this->intInput('izin_cuti', 12),
            'izin_lainnya' => $this->intInput('izin_lainnya', 3),
            'izin_telat' => $this->intInput('izin_telat', 3),
            'izin_pulang_cepat' => $this->intInput('izin_pulang_cepat', 3),
            'gaji_pokok' => $this->intInput('gaji_pokok', 0),
            'tunjangan_makan' => $this->intInput('tunjangan_makan', 0),
            'tunjangan_transport' => $this->intInput('tunjangan_transport', 0),
            'tunjangan_bpjs_kesehatan' => $this->intInput('tunjangan_bpjs_kesehatan', 0),
            'tunjangan_bpjs_ketenagakerjaan' => $this->intInput('tunjangan_bpjs_ketenagakerjaan', 0),
            'lembur' => $this->intInput('lembur', 0),
            'kehadiran' => $this->intInput('kehadiran', 0),
            'thr' => $this->intInput('thr', 0),
            'bonus_pribadi' => $this->intInput('bonus_pribadi', 0),
            'bonus_team' => $this->intInput('bonus_team', 0),
            'bonus_jackpot' => $this->intInput('bonus_jackpot', 0),
            'izin' => $this->intInput('izin', 0),
            'terlambat' => $this->intInput('terlambat', 0),
            'mangkir' => $this->intInput('mangkir', 0),
            'saldo_kasbon' => $this->intInput('saldo_kasbon', 0),
            'potongan_bpjs_kesehatan' => $this->intInput('potongan_bpjs_kesehatan', 0),
            'potongan_bpjs_ketenagakerjaan' => $this->intInput('potongan_bpjs_ketenagakerjaan', 0),
        ];

        if ($data['name'] === '' || $data['username'] === '') {
            flash('error', 'Nama dan username wajib diisi.');
            redirect('employees/form' . ($id ? '&id=' . $id : ''));
        }

        if (!$role || !RoleManager::isEmployeeAssignableRole($role)) {
            flash('error', 'Role pegawai hanya boleh dokter, perawat, hr, atau security.');
            redirect('employees/form' . ($id ? '&id=' . $id : ''));
        }

        $timestamp = date('Y-m-d H:i:s');
        if ($facePhotoPath !== '') {
            $data['foto_face_recognition'] = $facePhotoPath;
            $data['face_registered_at'] = ($facePhotoPath !== $existingFacePhoto || $existingFaceRegisteredAt === '') ? $timestamp : $existingFaceRegisteredAt;
        } else {
            $data['foto_face_recognition'] = null;
            $data['face_registered_at'] = null;
        }

        if ($id) {
            $current = Database::fetch('SELECT * FROM users WHERE id = :id', ['id' => $id]);
            if ($current && ($current['is_admin'] ?? null) === 'superadmin') {
                $data['is_admin'] = 'superadmin';
            }

            unset($data['password_plain']);
            $data['updated_at'] = $timestamp;
            $this->updateUserRecord($id, $data);

            if ($dataPassword = (string) $this->input('password')) {
                if ($this->userColumnExists('password')) {
                    Database::execute('UPDATE users SET password=:password WHERE id=:id', [
                        'password' => password_hash($dataPassword, PASSWORD_DEFAULT),
                        'id' => $id,
                    ]);
                }
            }
            flash('success', 'Data pegawai berhasil diperbarui.');
        } else {
            $insertData = $data;
            unset($insertData['password_plain']);
            $insertData['password'] = password_hash($data['password_plain'] !== '' ? $data['password_plain'] : 'admin123', PASSWORD_DEFAULT);
            $insertData['created_at'] = $timestamp;
            $insertData['updated_at'] = $timestamp;
            $this->insertUserRecord($insertData);
            flash('success', 'Pegawai baru berhasil ditambahkan.');
        }

        redirect('employees');
    }


    public function export()
    {
        Auth::requireRoles(['hr']);
        $this->ensureRoleSetup();
        $this->ensureEmployeeSchema();

        $taxOptions = $this->taxStatusOptions();
        $select = 'SELECT u.*';
        $joins = ' FROM users u';

        if (Database::tableExists('lokasis') && $this->userColumnExists('lokasi_id')) {
            $select .= ', COALESCE(l.nama_lokasi, "") AS lokasi_name';
            $joins .= ' LEFT JOIN lokasis l ON l.id = u.lokasi_id';
        } else {
            $select .= ', "" AS lokasi_name';
        }

        if (Database::tableExists('jabatans') && $this->userColumnExists('jabatan_id')) {
            $select .= ', COALESCE(j.nama_jabatan, "") AS jabatan_name';
            $joins .= ' LEFT JOIN jabatans j ON j.id = u.jabatan_id';
        } else {
            $select .= ', "" AS jabatan_name';
        }

        if (Database::tableExists('divisions') && $this->userColumnExists('division_id')) {
            $select .= ', COALESCE(d.nama_divisi, "") AS division_name';
            $joins .= ' LEFT JOIN divisions d ON d.id = u.division_id';
        } else {
            $select .= ', "" AS division_name';
        }

        if (Database::tableExists('roles') && $this->userColumnExists('role_id')) {
            $select .= ', COALESCE(r.nama_role, "") AS role_name';
            $joins .= ' LEFT JOIN roles r ON r.id = u.role_id';
        } else {
            $select .= ', "" AS role_name';
        }

        if ($this->userColumnExists('manager_id')) {
            $select .= ', COALESCE(m.name, "") AS manager_name';
            $joins .= ' LEFT JOIN users m ON m.id = u.manager_id';
        } else {
            $select .= ', "" AS manager_name';
        }

        $rows = Database::fetchAll($select . $joins . ' ORDER BY u.name ASC, u.id ASC');

        $headers = [
            'No', 'Nama Pegawai', 'Username', 'Email', 'Telepon', 'Manager', 'Role', 'Jabatan', 'Divisi', 'Lokasi',
            'Tanggal Join', 'Masa Berlaku', 'Status Pajak', 'Jenis Kelamin', 'Tanggal Lahir', 'No. KTP', 'No. NPWP',
            'BPJS Kesehatan', 'BPJS Ketenagakerjaan', 'No. Rekening', 'Nama Rekening', 'Gaji Pokok', 'Tunjangan Makan',
            'Tunjangan Transport', 'Saldo Kasbon', 'Kontak Darurat', 'Telepon Darurat', 'Hubungan Darurat'
        ];

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $dashboardLabel = strtolower((string) ($row['is_admin'] ?? 'user'));
            $dashboardLabel = ($dashboardLabel === 'superadmin' || $dashboardLabel === 'admin') ? 'Admin' : 'User';
            $roleLabel = trim((string) ($row['role_name'] ?? '')) ?: $dashboardLabel;
            $exportRows[] = [
                $index + 1,
                trim((string) ($row['name'] ?? '')),
                trim((string) ($row['username'] ?? '')),
                trim((string) ($row['email'] ?? '')),
                trim((string) ($row['telepon'] ?? '')),
                trim((string) ($row['manager_name'] ?? '')),
                $roleLabel,
                trim((string) ($row['jabatan_name'] ?? '')),
                trim((string) ($row['division_name'] ?? '')),
                trim((string) ($row['lokasi_name'] ?? '')),
                trim((string) ($row['tgl_join'] ?? '')),
                trim((string) ($row['masa_berlaku'] ?? '')),
                $taxOptions[(int) ($row['status_pajak_id'] ?? 0)] ?? '',
                trim((string) ($row['gender'] ?? '')),
                trim((string) ($row['tgl_lahir'] ?? '')),
                trim((string) ($row['ktp'] ?? '')),
                trim((string) ($row['npwp'] ?? '')),
                trim((string) ($row['bpjs_kesehatan'] ?? '')),
                trim((string) ($row['bpjs_ketenagakerjaan'] ?? '')),
                trim((string) ($row['rekening'] ?? '')),
                trim((string) ($row['nama_rekening'] ?? '')),
                (string) ((int) ($row['gaji_pokok'] ?? 0)),
                (string) ((int) ($row['tunjangan_makan'] ?? 0)),
                (string) ((int) ($row['tunjangan_transport'] ?? 0)),
                (string) ((int) ($row['saldo_kasbon'] ?? 0)),
                trim((string) ($row['kontak_darurat_nama'] ?? '')),
                trim((string) ($row['kontak_darurat_telepon'] ?? '')),
                trim((string) ($row['kontak_darurat_hubungan'] ?? '')),
            ];
        }

        ExportHelper::downloadExcel(
            'pegawai-export-' . date('Ymd-His') . '.xlsx',
            'Laporan Data Pegawai',
            $headers,
            $exportRows,
            [
                'meta' => [
                    'Total Data' => count($exportRows),
                    'Sumber' => 'Master Pegawai',
                ],
                'empty_message' => 'Belum ada data pegawai untuk diexport.',
            ]
        );
    }

    public function import()
    {
        Auth::requireRoles(['hr']);
        $this->ensureRoleSetup();
        $this->ensureEmployeeSchema();

        if (empty($_FILES['employee_import']['name']) || (int) ($_FILES['employee_import']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            flash('error', 'File import pegawai wajib dipilih.');
            redirect('employees');
        }

        $tmp = (string) ($_FILES['employee_import']['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            flash('error', 'File import pegawai tidak valid.');
            redirect('employees');
        }

        $handle = fopen($tmp, 'r');
        if (!$handle) {
            flash('error', 'File CSV tidak bisa dibaca.');
            redirect('employees');
        }

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            flash('error', 'Header CSV tidak ditemukan. Gunakan file export template sebagai acuan.');
            redirect('employees');
        }

        if (isset($headers[0])) {
            $headers[0] = preg_replace('/^ï»¿/', '', (string) $headers[0]);
        }
        $headers = array_map([$this, 'normalizeImportHeader'], $headers);

        $inserted = 0;
        $updated = 0;
        while (($values = fgetcsv($handle)) !== false) {
            if (count(array_filter($values, function ($value) { return trim((string) $value) !== ''; })) === 0) {
                continue;
            }
            $csvRow = [];
            foreach ($headers as $index => $header) {
                $csvRow[$header] = $values[$index] ?? '';
            }

            $roleId = $this->lookupIdByName('roles', 'id', 'nama_role', $this->importCell($csvRow, 'role_id'));
            $managerId = $this->lookupIdByName('users', 'id', 'name', $this->importCell($csvRow, 'manager_id'));
            if (!$managerId) {
                $managerId = $this->lookupIdByName('users', 'id', 'username', $this->importCell($csvRow, 'manager_id'));
            }

            $payload = [
                'name' => $this->importCell($csvRow, 'name'),
                'username' => $this->importCell($csvRow, 'username'),
                'email' => $this->importCell($csvRow, 'email'),
                'telepon' => $this->importCell($csvRow, 'telepon'),
                'kontak_darurat_nama' => $this->importCell($csvRow, 'kontak_darurat_nama'),
                'kontak_darurat_telepon' => $this->importCell($csvRow, 'kontak_darurat_telepon'),
                'kontak_darurat_hubungan' => $this->importCell($csvRow, 'kontak_darurat_hubungan'),
                'alamat' => $this->importCell($csvRow, 'alamat'),
                'lokasi_id' => $this->lookupIdByName('lokasis', 'id', 'nama_lokasi', $this->importCell($csvRow, 'lokasi_id')) ?: (int) $this->importCell($csvRow, 'lokasi_id', '0'),
                'jabatan_id' => $this->lookupIdByName('jabatans', 'id', 'nama_jabatan', $this->importCell($csvRow, 'jabatan_id')) ?: (int) $this->importCell($csvRow, 'jabatan_id', '0'),
                'division_id' => $this->lookupIdByName('divisions', 'id', 'nama_divisi', $this->importCell($csvRow, 'division_id')) ?: (int) $this->importCell($csvRow, 'division_id', '0'),
                'role_id' => $roleId ?: ((int) $this->importCell($csvRow, 'role_id', '0') ?: null),
                'manager_id' => $managerId ?: ((int) $this->importCell($csvRow, 'manager_id', '0') ?: null),
                'tgl_lahir' => $this->importCell($csvRow, 'tgl_lahir'),
                'gender' => $this->importCell($csvRow, 'gender'),
                'tgl_join' => $this->importCell($csvRow, 'tgl_join'),
                'masa_berlaku' => $this->importCell($csvRow, 'masa_berlaku'),
                'status_pajak_id' => (int) $this->importCell($csvRow, 'status_pajak_id', '0'),
                'ktp' => $this->importCell($csvRow, 'ktp'),
                'kartu_keluarga' => $this->importCell($csvRow, 'kartu_keluarga'),
                'bpjs_kesehatan' => $this->importCell($csvRow, 'bpjs_kesehatan'),
                'bpjs_ketenagakerjaan' => $this->importCell($csvRow, 'bpjs_ketenagakerjaan'),
                'npwp' => $this->importCell($csvRow, 'npwp'),
                'sim' => $this->importCell($csvRow, 'sim'),
                'no_pkwt' => $this->importCell($csvRow, 'no_pkwt'),
                'no_kontrak' => $this->importCell($csvRow, 'no_kontrak'),
                'tanggal_mulai_pkwt' => $this->importCell($csvRow, 'tanggal_mulai_pkwt'),
                'tanggal_berakhir_pkwt' => $this->importCell($csvRow, 'tanggal_berakhir_pkwt'),
                'rekening' => $this->importCell($csvRow, 'rekening'),
                'nama_rekening' => $this->importCell($csvRow, 'nama_rekening'),
                'izin_cuti' => (int) $this->importCell($csvRow, 'izin_cuti', '12'),
                'izin_lainnya' => (int) $this->importCell($csvRow, 'izin_lainnya', '3'),
                'izin_telat' => (int) $this->importCell($csvRow, 'izin_telat', '3'),
                'izin_pulang_cepat' => (int) $this->importCell($csvRow, 'izin_pulang_cepat', '3'),
                'gaji_pokok' => (int) $this->importCell($csvRow, 'gaji_pokok', '0'),
                'tunjangan_makan' => (int) $this->importCell($csvRow, 'tunjangan_makan', '0'),
                'tunjangan_transport' => (int) $this->importCell($csvRow, 'tunjangan_transport', '0'),
                'tunjangan_bpjs_kesehatan' => (int) $this->importCell($csvRow, 'tunjangan_bpjs_kesehatan', '0'),
                'tunjangan_bpjs_ketenagakerjaan' => (int) $this->importCell($csvRow, 'tunjangan_bpjs_ketenagakerjaan', '0'),
                'lembur' => (int) $this->importCell($csvRow, 'lembur', '0'),
                'kehadiran' => (int) $this->importCell($csvRow, 'kehadiran', '0'),
                'thr' => (int) $this->importCell($csvRow, 'thr', '0'),
                'bonus_pribadi' => (int) $this->importCell($csvRow, 'bonus_pribadi', '0'),
                'bonus_team' => (int) $this->importCell($csvRow, 'bonus_team', '0'),
                'bonus_jackpot' => (int) $this->importCell($csvRow, 'bonus_jackpot', '0'),
                'izin' => (int) $this->importCell($csvRow, 'izin', '0'),
                'terlambat' => (int) $this->importCell($csvRow, 'terlambat', '10000'),
                'mangkir' => (int) $this->importCell($csvRow, 'mangkir', '0'),
                'saldo_kasbon' => (int) $this->importCell($csvRow, 'saldo_kasbon', '0'),
                'potongan_bpjs_kesehatan' => (int) $this->importCell($csvRow, 'potongan_bpjs_kesehatan', '0'),
                'potongan_bpjs_ketenagakerjaan' => (int) $this->importCell($csvRow, 'potongan_bpjs_ketenagakerjaan', '0'),
                'is_admin' => in_array($this->importCell($csvRow, 'is_admin', 'user'), ['admin', 'superadmin', 'user'], true) ? $this->importCell($csvRow, 'is_admin', 'user') : 'user',
            ];

            if ($payload['name'] === '' || $payload['username'] === '') {
                continue;
            }

            $existing = Database::fetch('SELECT id FROM users WHERE username = :username LIMIT 1', ['username' => $payload['username']]);
            if (!$existing && $payload['email'] !== '') {
                $existing = Database::fetch('SELECT id FROM users WHERE email = :email LIMIT 1', ['email' => $payload['email']]);
            }

            if ($existing) {
                $payload['updated_at'] = date('Y-m-d H:i:s');
                $this->updateUserRecord((int) $existing['id'], $payload);
                $updated++;
            } else {
                $payload['password'] = password_hash('admin123', PASSWORD_DEFAULT);
                $payload['created_at'] = date('Y-m-d H:i:s');
                $payload['updated_at'] = date('Y-m-d H:i:s');
                $this->insertUserRecord($payload);
                $inserted++;
            }
        }
        fclose($handle);
        flash('success', 'Import pegawai selesai. Data baru: ' . $inserted . ', diperbarui: ' . $updated . '.');
        redirect('employees');
    }

    public function delete()
    {
        Auth::requireRoles(['hr']);
        if (request_method() !== 'POST') {
            redirect('employees');
        }

        $id = (int) $this->input('id');
        if ($id > 0 && $id !== (int) ($_SESSION['user']['id'] ?? 0)) {
            $employee = Database::fetch('SELECT foto_karyawan FROM users WHERE id = :id LIMIT 1', ['id' => $id]);
            if (Database::tableExists('document_files')) {
                Database::execute('DELETE FROM document_files WHERE user_id = :id', ['id' => $id]);
            }
            Database::execute('DELETE FROM users WHERE id = :id', ['id' => $id]);

            $photo = trim((string) ($employee['foto_karyawan'] ?? ''));
            if ($photo !== '') {
                $photoPath = public_path($photo);
                if (is_file($photoPath)) {
                    @unlink($photoPath);
                }
            }

            flash('success', 'Pegawai berhasil dihapus.');
        }
        redirect('employees');
    }
}