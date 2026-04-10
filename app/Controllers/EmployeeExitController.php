<?php
class EmployeeExitController extends Controller
{
    private function ensureSchema()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS employee_exit_records (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                employee_name VARCHAR(255) NULL,
                employee_job VARCHAR(255) NULL,
                exit_date DATE NULL,
                exit_type VARCHAR(120) NOT NULL,
                reason TEXT NULL,
                file_name VARCHAR(255) NULL,
                status VARCHAR(50) NOT NULL DEFAULT 'pending approval',
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS employee_exit_records (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NULL,
            employee_name VARCHAR(255) NULL,
            employee_job VARCHAR(255) NULL,
            exit_date DATE NULL,
            exit_type VARCHAR(120) NOT NULL,
            reason TEXT NULL,
            file_name VARCHAR(255) NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'pending approval',
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_exit_user (user_id),
            KEY idx_exit_status (status),
            KEY idx_exit_date (exit_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function seedDefaults()
    {
        $count = Database::fetch('SELECT COUNT(*) AS total FROM employee_exit_records');
        if ((int) ($count['total'] ?? 0) > 0) {
            return;
        }

        $employees = $this->employeeOptions();
        $nameOne = $employees[0]['name'] ?? 'Devalbar';
        $jobOne = $employees[0]['jabatan_name'] ?? 'DOKTER';
        $idOne = $employees[0]['id'] ?? null;
        $nameTwo = $employees[1]['name'] ?? 'testinggff';
        $jobTwo = $employees[1]['jabatan_name'] ?? 'CONTENT CREATOR';
        $idTwo = $employees[1]['id'] ?? null;
        $nameThree = $employees[2]['name'] ?? 'Rizcha Martalia';
        $jobThree = $employees[2]['jabatan_name'] ?? 'STAFF';
        $idThree = $employees[2]['id'] ?? null;

        $rows = [
            ['user_id' => $idOne, 'employee_name' => $nameOne, 'employee_job' => $jobOne, 'exit_date' => '2026-02-28', 'exit_type' => 'PHK', 'reason' => 'test', 'file_name' => 'c0bda12e-6b1c-4248-b12f-e3b52cb6a521.pdf', 'status' => 'approved'],
            ['user_id' => $idTwo, 'employee_name' => $nameTwo, 'employee_job' => $jobTwo, 'exit_date' => '2026-02-28', 'exit_type' => 'Mengundurkan Diri', 'reason' => 'test', 'file_name' => 'Expenses_Cover_02044_MDS_INV_N_II_2026_2026-02-20.pdf', 'status' => 'approved'],
            ['user_id' => $idTwo, 'employee_name' => $nameTwo, 'employee_job' => $jobTwo, 'exit_date' => '2026-02-28', 'exit_type' => 'Mengundurkan Diri', 'reason' => 'test', 'file_name' => 'Expenses_Cover_0_2026-02-20.pdf', 'status' => 'approved'],
            ['user_id' => $idThree, 'employee_name' => $nameThree, 'employee_job' => $jobThree, 'exit_date' => '2026-02-27', 'exit_type' => 'Selesai Kontrak', 'reason' => 'Habis kontrak kerja', 'file_name' => 'exit_doc_2026_01.pdf', 'status' => 'approved'],
            ['user_id' => $idOne, 'employee_name' => $nameOne, 'employee_job' => $jobOne, 'exit_date' => '2026-02-26', 'exit_type' => 'Mutasi', 'reason' => 'Pindah unit kerja', 'file_name' => 'mutasi_unit_2026.pdf', 'status' => 'approved'],
            ['user_id' => $idThree, 'employee_name' => $nameThree, 'employee_job' => $jobThree, 'exit_date' => '2026-03-02', 'exit_type' => 'Mengundurkan Diri', 'reason' => 'Menunggu persetujuan pimpinan', 'file_name' => 'draft_resign_030226.pdf', 'status' => 'pending approval'],
            ['user_id' => $idTwo, 'employee_name' => $nameTwo, 'employee_job' => $jobTwo, 'exit_date' => '2026-02-25', 'exit_type' => 'PHK', 'reason' => 'Dokumen perlu dilengkapi', 'file_name' => 'phk_review_250226.pdf', 'status' => 'rejected'],
        ];

        foreach ($rows as $row) {
            Database::execute('INSERT INTO employee_exit_records (user_id, employee_name, employee_job, exit_date, exit_type, reason, file_name, status, created_at, updated_at) VALUES (:user_id, :employee_name, :employee_job, :exit_date, :exit_type, :reason, :file_name, :status, :created_at, :updated_at)', [
                'user_id' => $row['user_id'],
                'employee_name' => $row['employee_name'],
                'employee_job' => $row['employee_job'],
                'exit_date' => $row['exit_date'],
                'exit_type' => $row['exit_type'],
                'reason' => $row['reason'],
                'file_name' => $row['file_name'],
                'status' => $row['status'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function employeeOptions()
    {
        if (!Database::tableExists('users')) {
            return [];
        }

        if (Database::tableExists('jabatans')) {
            $sql = 'SELECT u.id, u.name, j.nama_jabatan AS jabatan_name
                    FROM users u
                    LEFT JOIN jabatans j ON j.id = u.jabatan_id
                    ORDER BY u.name ASC';
            return Database::fetchAll($sql);
        }

        return Database::fetchAll('SELECT id, name, "" AS jabatan_name FROM users ORDER BY name ASC');
    }

    private function fetchRows($search = '', $startDate = '', $endDate = '')
    {
        $sql = 'SELECT * FROM employee_exit_records WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (employee_name LIKE :q OR employee_job LIKE :q OR exit_type LIKE :q OR reason LIKE :q OR file_name LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        if ($startDate !== '') {
            $sql .= ' AND exit_date >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND exit_date <= :end_date';
            $params['end_date'] = $endDate;
        }

        $sql .= " ORDER BY CASE
                    WHEN LOWER(status) = 'pending approval' THEN 0
                    WHEN LOWER(status) = 'approved' THEN 1
                    WHEN LOWER(status) = 'rejected' THEN 2
                    ELSE 3 END, exit_date DESC, id DESC";
        return Database::fetchAll($sql, $params);
    }

    private function stats($rows)
    {
        $approved = 0;
        $pending = 0;
        foreach ($rows as $row) {
            $status = strtolower((string) ($row['status'] ?? ''));
            if ($status === 'approved') {
                $approved++;
            }
            if ($status === 'pending approval') {
                $pending++;
            }
        }

        return [
            'total' => count($rows),
            'pending' => $pending,
            'approved' => $approved,
        ];
    }

    private function formatStatus($status)
    {
        $status = strtolower(trim((string) $status));
        if ($status === 'pending approval' || $status === 'pending') {
            return 'pending approval';
        }
        if ($status === 'approved') {
            return 'approved';
        }
        if ($status === 'rejected') {
            return 'rejected';
        }
        return 'pending approval';
    }

    private function uploadFile()
    {
        if (empty($_FILES['file_exit']) || !isset($_FILES['file_exit']['error'])) {
            return null;
        }
        if ((int) $_FILES['file_exit']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $original = (string) ($_FILES['file_exit']['name'] ?? 'exit-file');
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $safeExt = preg_match('/^[a-z0-9]{1,10}$/', $ext) ? $ext : 'dat';
        $name = 'exit-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $safeExt;
        $target = uploaded_file_path('employee-exit', $name);
        $dir = dirname($target);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        if (move_uploaded_file($_FILES['file_exit']['tmp_name'], $target)) {
            return $name;
        }
        return null;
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

        $this->view('pages/employee_exit', [
            'title' => 'Pegawai Keluar',
            'rows' => $rows,
            'stats' => $this->stats($rows),
            'search' => $search,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'employees' => $this->employeeOptions(),
        ]);
    }

    public function save()
    {
        Auth::requireLogin();
        $this->ensureSchema();

        $userId = (int) $this->input('user_id', 0);
        $employeeName = trim((string) $this->input('employee_name', ''));
        $employeeJob = trim((string) $this->input('employee_job', ''));
        if ($userId > 0 && Database::tableExists('users')) {
            if (Database::tableExists('jabatans')) {
                $sql = 'SELECT u.name, j.nama_jabatan AS jabatan_name FROM users u LEFT JOIN jabatans j ON j.id = u.jabatan_id WHERE u.id = :id LIMIT 1';
            } else {
                $sql = 'SELECT u.name, "" AS jabatan_name FROM users u WHERE u.id = :id LIMIT 1';
            }
            $user = Database::fetch($sql, ['id' => $userId]);
            if ($user) {
                $employeeName = trim((string) ($user['name'] ?? $employeeName));
                $employeeJob = trim((string) ($user['jabatan_name'] ?? $employeeJob));
            }
        }

        $exitDate = trim((string) $this->input('exit_date', date('Y-m-d')));
        $exitType = trim((string) $this->input('exit_type', 'Mengundurkan Diri'));
        $reason = trim((string) $this->input('reason', ''));
        $status = $this->formatStatus($this->input('status', 'pending approval'));

        if ($employeeName === '') {
            flash('error', 'Pegawai wajib dipilih.');
            redirect('employee-exit');
        }

        $fileName = $this->uploadFile();

        Database::execute('INSERT INTO employee_exit_records (user_id, employee_name, employee_job, exit_date, exit_type, reason, file_name, status, created_at, updated_at) VALUES (:user_id, :employee_name, :employee_job, :exit_date, :exit_type, :reason, :file_name, :status, :created_at, :updated_at)', [
            'user_id' => $userId ?: null,
            'employee_name' => $employeeName,
            'employee_job' => $employeeJob,
            'exit_date' => $exitDate,
            'exit_type' => $exitType,
            'reason' => $reason,
            'file_name' => $fileName,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        flash('success', 'Data pegawai keluar berhasil ditambahkan.');
        redirect('employee-exit');
    }

    public function delete()
    {
        Auth::requireLogin();
        $this->ensureSchema();
        $id = (int) $this->input('id', 0);
        if ($id > 0) {
            Database::execute('DELETE FROM employee_exit_records WHERE id = :id', ['id' => $id]);
            flash('success', 'Data pegawai keluar berhasil dihapus.');
        }
        redirect('employee-exit');
    }
}
