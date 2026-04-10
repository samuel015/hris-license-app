<?php
class ContractController extends Controller
{
    private function ensureSchema()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS employee_contracts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                employee_name VARCHAR(255) NULL,
                employee_job VARCHAR(255) NULL,
                jenis_kontrak VARCHAR(255) NOT NULL,
                tanggal_mulai DATE NULL,
                tanggal_selesai DATE NULL,
                status VARCHAR(50) NOT NULL DEFAULT 'aktif',
                keterangan TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS employee_contracts (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT UNSIGNED NULL,
                employee_name VARCHAR(255) NULL,
                employee_job VARCHAR(255) NULL,
                jenis_kontrak VARCHAR(255) NOT NULL,
                tanggal_mulai DATE NULL,
                tanggal_selesai DATE NULL,
                status VARCHAR(50) NOT NULL DEFAULT 'aktif',
                keterangan TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                KEY idx_employee_contracts_user (user_id),
                KEY idx_employee_contracts_status (status),
                KEY idx_employee_contracts_end (tanggal_selesai)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        $extraColumns = [
            'tanggal_kontrak' => Database::isSqlite()
                ? 'ALTER TABLE employee_contracts ADD COLUMN tanggal_kontrak DATE NULL'
                : 'ALTER TABLE employee_contracts ADD COLUMN tanggal_kontrak DATE NULL AFTER jenis_kontrak',
            'file_kontrak' => Database::isSqlite()
                ? 'ALTER TABLE employee_contracts ADD COLUMN file_kontrak VARCHAR(255) NULL'
                : 'ALTER TABLE employee_contracts ADD COLUMN file_kontrak VARCHAR(255) NULL AFTER tanggal_selesai',
        ];

        foreach ($extraColumns as $column => $sql) {
            if (!Database::columnExists('employee_contracts', $column)) {
                Database::execute($sql);
            }
        }
    }

    private function seedDefaults()
    {
        $countRow = Database::fetch('SELECT COUNT(*) AS total FROM employee_contracts');
        if ((int) ($countRow['total'] ?? 0) > 0) {
            return;
        }

        $employees = [];
        if (Database::tableExists('users')) {
            $sql = 'SELECT u.id, u.name, j.nama_jabatan AS jabatan_name
                    FROM users u
                    LEFT JOIN jabatans j ON j.id = u.jabatan_id
                    ORDER BY u.id ASC
                    LIMIT 2';
            $employees = Database::fetchAll($sql);
        }

        $defaults = [
            [
                'user_id' => $employees[0]['id'] ?? null,
                'employee_name' => $employees[0]['name'] ?? 'testingff',
                'employee_job' => $employees[0]['jabatan_name'] ?? 'CONTENT CREATOR',
                'jenis_kontrak' => 'PERJANJIAN KERJA WAKTU TIDAK TERTENTU (PKWTT)',
                'tanggal_mulai' => '2026-03-01',
                'tanggal_selesai' => '2026-04-18',
                'status' => 'aktif',
                'keterangan' => 'Kontrak aktif reguler',
            ],
            [
                'user_id' => $employees[1]['id'] ?? null,
                'employee_name' => $employees[1]['name'] ?? 'Devalbar',
                'employee_job' => $employees[1]['jabatan_name'] ?? 'DOKTER',
                'jenis_kontrak' => 'PERJANJIAN KERJA WAKTU TIDAK TERTENTU (PKWTT)',
                'tanggal_mulai' => null,
                'tanggal_selesai' => '2026-02-04',
                'status' => 'habis',
                'keterangan' => 'Kontrak sudah habis',
            ],
        ];

        $hasTanggalKontrak = Database::columnExists('employee_contracts', 'tanggal_kontrak');
        $hasFileKontrak = Database::columnExists('employee_contracts', 'file_kontrak');

        foreach ($defaults as $row) {
            $columns = ['user_id', 'employee_name', 'employee_job', 'jenis_kontrak', 'tanggal_mulai', 'tanggal_selesai', 'status', 'keterangan', 'created_at', 'updated_at'];
            $params = [
                'user_id' => $row['user_id'],
                'employee_name' => $row['employee_name'],
                'employee_job' => $row['employee_job'],
                'jenis_kontrak' => $row['jenis_kontrak'],
                'tanggal_mulai' => $row['tanggal_mulai'],
                'tanggal_selesai' => $row['tanggal_selesai'],
                'status' => $row['status'],
                'keterangan' => $row['keterangan'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if ($hasTanggalKontrak) {
                $columns[] = 'tanggal_kontrak';
                $params['tanggal_kontrak'] = $row['tanggal_mulai'];
            }
            if ($hasFileKontrak) {
                $columns[] = 'file_kontrak';
                $params['file_kontrak'] = null;
            }

            $placeholders = array_map(function ($column) {
                return ':' . $column;
            }, $columns);

            Database::execute(
                'INSERT INTO employee_contracts (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')',
                $params
            );
        }
    }

    private function fetchRows($search = '', $startDate = '', $endDate = '')
    {
        $sql = 'SELECT c.* FROM employee_contracts c WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (c.employee_name LIKE :q OR c.employee_job LIKE :q OR c.jenis_kontrak LIKE :q OR c.keterangan LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        if ($startDate !== '') {
            $sql .= ' AND (c.tanggal_mulai >= :start_date OR c.tanggal_mulai IS NULL)';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND (c.tanggal_selesai <= :end_date OR c.tanggal_selesai IS NULL)';
            $params['end_date'] = $endDate;
        }

        $sql .= " ORDER BY CASE WHEN LOWER(c.status) = 'aktif' THEN 0 WHEN LOWER(c.status) = 'akan berakhir' THEN 1 ELSE 2 END, c.id ASC";
        return Database::fetchAll($sql, $params);
    }

    private function stats($rows)
    {
        $today = date('Y-m-d');
        $limit = date('Y-m-d', strtotime('+30 days'));
        $aktif = 0;
        $akanBerakhir = 0;
        $habis = 0;

        foreach ($rows as $row) {
            $status = strtolower((string) ($row['status'] ?? ''));
            $end = (string) ($row['tanggal_selesai'] ?? '');
            if ($status === 'aktif') {
                $aktif++;
            }
            if ($end !== '' && $end >= $today && $end <= $limit && $status !== 'habis') {
                $akanBerakhir++;
            }
            if ($status === 'habis' || ($end !== '' && $end < $today)) {
                $habis++;
            }
        }

        return [
            'total' => count($rows),
            'aktif' => $aktif,
            'akan_berakhir' => $akanBerakhir,
            'habis' => $habis,
        ];
    }

    private function employeeOptions()
    {
        if (!Database::tableExists('users')) {
            return [];
        }
        $sql = 'SELECT u.id, u.name, j.nama_jabatan AS jabatan_name
                FROM users u
                LEFT JOIN jabatans j ON j.id = u.jabatan_id
                ORDER BY u.name ASC';
        return Database::fetchAll($sql);
    }



    private function uploadContractFile()
    {
        if (empty($_FILES['file_kontrak']) || !isset($_FILES['file_kontrak']['error'])) {
            return null;
        }

        if ((int) $_FILES['file_kontrak']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $original = (string) ($_FILES['file_kontrak']['name'] ?? 'contract-file');
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $safeExt = preg_match('/^[a-z0-9]{1,10}$/', $ext) ? $ext : 'dat';
        $name = 'contract-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . ($safeExt ? '.' . $safeExt : '');
        $target = uploaded_file_path('contracts', $name);
        $dir = dirname($target);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        if (move_uploaded_file($_FILES['file_kontrak']['tmp_name'], $target)) {
            return $name;
        }
        return null;
    }

    private function resolveStatus($endDate)
    {
        $endDate = trim((string) $endDate);
        if ($endDate === '') {
            return 'aktif';
        }

        $today = date('Y-m-d');
        $soon = date('Y-m-d', strtotime('+30 days'));
        if ($endDate < $today) {
            return 'habis';
        }
        if ($endDate <= $soon) {
            return 'akan berakhir';
        }
        return 'aktif';
    }

    public function index()
    {
        Auth::requireLogin();
        $this->ensureSchema();
        $this->seedDefaults();

        $search = trim((string) $this->input('search', ''));
        $startDate = trim((string) $this->input('start_date', ''));
        $endDate = trim((string) $this->input('end_date', ''));
        $rows = $this->fetchRows($search, $startDate, $endDate);

        $this->view('contracts/index', [
            'title' => 'Kontrak Kerja',
            'rows' => $rows,
            'stats' => $this->stats($rows),
            'search' => $search,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'employees' => $this->employeeOptions(),
        ]);
    }

    public function form()
    {
        Auth::requireLogin();
        $this->ensureSchema();
        $id = (int) $this->input('id', 0);
        $row = $id > 0 ? Database::fetch('SELECT * FROM employee_contracts WHERE id = :id', ['id' => $id]) : null;
        $employees = $this->employeeOptions();
        $this->view('contracts/form', [
            'title' => $id > 0 ? 'Edit Kontrak' : 'Tambah Kontrak',
            'row' => $row,
            'employees' => $employees,
        ]);
    }

    public function save()
    {
        Auth::requireLogin();
        $this->ensureSchema();

        $id = (int) $this->input('id', 0);
        $userId = (int) $this->input('user_id', 0);
        $employeeName = trim((string) $this->input('employee_name', ''));
        $employeeJob = trim((string) $this->input('employee_job', ''));
        if ($userId > 0 && Database::tableExists('users')) {
            $sql = 'SELECT u.name, j.nama_jabatan AS jabatan_name FROM users u LEFT JOIN jabatans j ON j.id = u.jabatan_id WHERE u.id = :id LIMIT 1';
            $user = Database::fetch($sql, ['id' => $userId]);
            if ($user) {
                $employeeName = trim((string) ($user['name'] ?? $employeeName));
                $employeeJob = trim((string) ($user['jabatan_name'] ?? $employeeJob));
            }
        }

        $payload = [
            'user_id' => $userId ?: null,
            'employee_name' => $employeeName,
            'employee_job' => $employeeJob,
            'jenis_kontrak' => trim((string) $this->input('jenis_kontrak', '')),
            'tanggal_kontrak' => trim((string) $this->input('tanggal_kontrak', '')) ?: null,
            'tanggal_mulai' => trim((string) $this->input('tanggal_mulai', '')) ?: null,
            'tanggal_selesai' => trim((string) $this->input('tanggal_selesai', '')) ?: null,
            'file_kontrak' => null,
            'status' => 'aktif',
            'keterangan' => trim((string) $this->input('keterangan', '')),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $payload['status'] = $this->resolveStatus((string) ($payload['tanggal_selesai'] ?? ''));
        $uploadedFile = $this->uploadContractFile();
        if ($uploadedFile !== null) {
            $payload['file_kontrak'] = $uploadedFile;
        }

        if ($payload['employee_name'] === '' || $payload['jenis_kontrak'] === '') {
            flash('error', 'Nama pegawai dan jenis kontrak wajib diisi.');
            redirect('contracts');
        }

        $hasTanggalKontrak = Database::columnExists('employee_contracts', 'tanggal_kontrak');
        $hasFileKontrak = Database::columnExists('employee_contracts', 'file_kontrak');

        if ($id > 0) {
            $setParts = [
                'user_id = :user_id',
                'employee_name = :employee_name',
                'employee_job = :employee_job',
                'jenis_kontrak = :jenis_kontrak',
                'tanggal_mulai = :tanggal_mulai',
                'tanggal_selesai = :tanggal_selesai',
                'status = :status',
                'keterangan = :keterangan',
                'updated_at = :updated_at',
            ];
            if ($hasTanggalKontrak) {
                $setParts[] = 'tanggal_kontrak = :tanggal_kontrak';
            } else {
                unset($payload['tanggal_kontrak']);
            }
            if ($hasFileKontrak) {
                $setParts[] = 'file_kontrak = COALESCE(:file_kontrak, file_kontrak)';
            } else {
                unset($payload['file_kontrak']);
            }
            Database::execute('UPDATE employee_contracts SET ' . implode(', ', $setParts) . ' WHERE id = :id', $payload + ['id' => $id]);
            flash('success', 'Kontrak berhasil diperbarui.');
        } else {
            $insertPayload = $payload + ['created_at' => date('Y-m-d H:i:s')];
            if (!$hasTanggalKontrak) {
                unset($insertPayload['tanggal_kontrak']);
            }
            if (!$hasFileKontrak) {
                unset($insertPayload['file_kontrak']);
            }
            $columns = array_keys($insertPayload);
            $placeholders = array_map(function ($column) {
                return ':' . $column;
            }, $columns);
            Database::execute(
                'INSERT INTO employee_contracts (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')',
                $insertPayload
            );
            flash('success', 'Kontrak berhasil ditambahkan.');
        }

        redirect('contracts');
    }

    public function delete()
    {
        Auth::requireLogin();
        $this->ensureSchema();
        $id = (int) $this->input('id', 0);
        if ($id > 0) {
            Database::execute('DELETE FROM employee_contracts WHERE id = :id', ['id' => $id]);
            flash('success', 'Kontrak berhasil dihapus.');
        }
        redirect('contracts');
    }

    public function export()
    {

        Auth::requireLogin();
        $this->ensureSchema();
        $rows = $this->fetchRows();
        $exportRows = [];
        foreach ($rows as $index => $row) {
            $exportRows[] = [
                $index + 1,
                $row['employee_name'] ?? '-',
                $row['employee_job'] ?? '-',
                $row['jenis_kontrak'] ?? '-',
                $row['tanggal_mulai'] ?? '-',
                $row['tanggal_selesai'] ?? '-',
                $row['status'] ?? '-',
            ];
        }

        ExportHelper::downloadExcel(
            'kontrak-kerja-' . date('Ymd-His') . '.xlsx',
            'Data Kontrak Kerja',
            ['No', 'Nama Pegawai', 'Jabatan', 'Jenis Kontrak', 'Tanggal Mulai', 'Tanggal Selesai', 'Status'],
            $exportRows,
            ['empty_message' => 'Belum ada data kontrak untuk diexport.']
        );
}
}
