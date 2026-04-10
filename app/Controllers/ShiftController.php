<?php
class ShiftController extends Controller
{
    public function index()
    {
        Auth::requireRoles(['hr']);
        $rows = Database::fetchAll('SELECT s.*, COUNT(m.id) AS total_mapping FROM shifts s LEFT JOIN mapping_shifts m ON m.shift_id = s.id GROUP BY s.id ORDER BY s.id DESC');
        $todayMappings = Database::fetchAll('SELECT m.id, m.tanggal, u.name, u.username, s.id AS shift_id, s.nama_shift, s.jam_masuk, s.jam_keluar FROM mapping_shifts m LEFT JOIN users u ON u.id = m.user_id LEFT JOIN shifts s ON s.id = m.shift_id WHERE m.tanggal = :tanggal ORDER BY u.name ASC', ['tanggal' => date('Y-m-d')]);
        $stats = [
            'total_shift' => count($rows),
            'mapped_today' => count($todayMappings),
            'shift_used' => count(array_filter($rows, function ($row) { return (int) ($row['total_mapping'] ?? 0) > 0; })),
            'total_mapping' => array_sum(array_map(function ($row) { return (int) ($row['total_mapping'] ?? 0); }, $rows)),
        ];

        $modalMode = (string) $this->input('shift_modal', '');
        if (!in_array($modalMode, ['add', 'edit'], true)) {
            $modalMode = '';
        }

        $modalEditId = (int) $this->input('id', 0);
        $modalRow = null;
        if ($modalMode === 'edit' && $modalEditId > 0) {
            $modalRow = Database::fetch('SELECT * FROM shifts WHERE id = :id LIMIT 1', ['id' => $modalEditId]);
            if (!$modalRow) {
                $modalMode = '';
            }
        }

        $this->view('shifts/index', [
            'title' => 'Shift',
            'rows' => $rows,
            'todayMappings' => $todayMappings,
            'stats' => $stats,
            'modalMode' => $modalMode,
            'modalRow' => $modalRow,
        ]);
    }

    public function form()
    {
        Auth::requireRoles(['hr']);
        $id = (int) $this->input('id', 0);
        redirect('shifts&shift_modal=' . ($id > 0 ? 'edit&id=' . $id : 'add'));
    }

    public function save()
    {
        Auth::requireRoles(['hr']);
        $id = (int) $this->input('id', 0);
        $params = [
            'nama_shift' => trim((string) $this->input('nama_shift')),
            'jam_masuk' => trim((string) $this->input('jam_masuk')),
            'jam_keluar' => trim((string) $this->input('jam_keluar')),
            'jam_mulai_istirahat' => trim((string) $this->input('jam_mulai_istirahat')),
            'jam_selesai_istirahat' => trim((string) $this->input('jam_selesai_istirahat')),
        ];

        if ($params['nama_shift'] === '' || $params['jam_masuk'] === '' || $params['jam_keluar'] === '') {
            remember_input($_POST);
            flash('error', 'Nama shift, jam masuk, dan jam keluar wajib diisi.');
            redirect('shifts&shift_modal=' . ($id > 0 ? 'edit&id=' . $id : 'add'));
        }

        if ($id) {
            Database::execute('UPDATE shifts SET nama_shift=:nama_shift, jam_masuk=:jam_masuk, jam_keluar=:jam_keluar, jam_mulai_istirahat=:jam_mulai_istirahat, jam_selesai_istirahat=:jam_selesai_istirahat, updated_at=:updated_at WHERE id=:id', $params + ['updated_at' => date('Y-m-d H:i:s'), 'id' => $id]);
            flash('success', 'Shift berhasil diperbarui.');
        } else {
            Database::execute('INSERT INTO shifts (nama_shift, jam_masuk, jam_keluar, jam_mulai_istirahat, jam_selesai_istirahat, created_at, updated_at) VALUES (:nama_shift, :jam_masuk, :jam_keluar, :jam_mulai_istirahat, :jam_selesai_istirahat, :created_at, :updated_at)', $params + ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            flash('success', 'Shift berhasil ditambahkan.');
        }

        clear_old_input();
        redirect('shifts');
    }

    public function delete()
    {
        Auth::requireRoles(['hr']);
        $id = (int) $this->input('id');
        Database::execute('DELETE FROM shifts WHERE id=:id', ['id' => $id]);
        flash('success', 'Shift berhasil dihapus.');
        redirect('shifts');
    }

    public function mappingForm()
    {
        Auth::requireRoles(['hr']);
        $id = (int) $this->input('id', 0);
        $row = $id ? Database::fetch('SELECT * FROM mapping_shifts WHERE id=:id', ['id' => $id]) : null;

        $shifts = Database::fetchAll('SELECT id, nama_shift, jam_masuk, jam_keluar FROM shifts ORDER BY nama_shift ASC');
        $shiftId = (int) $this->input('shift_id', (int) ($row['shift_id'] ?? 0));
        if ($shiftId <= 0 && !empty($shifts[0]['id'])) {
            $shiftId = (int) $shifts[0]['id'];
        }
        $selectedShift = null;
        foreach ($shifts as $shift) {
            if ((int) $shift['id'] === $shiftId) {
                $selectedShift = $shift;
                break;
            }
        }

        $tanggalMulai = $this->input('tanggal_mulai', $row['tanggal'] ?? date('Y-m-d'));
        $tanggalAkhir = $this->input('tanggal_akhir', $row['tanggal'] ?? $tanggalMulai);
        $previewDate = $tanggalMulai ?: date('Y-m-d');
        $existingRows = Database::fetchAll('SELECT user_id FROM mapping_shifts WHERE tanggal = :tanggal', ['tanggal' => $previewDate]);
        $existingUserIds = array_map(function ($item) {
            return (int) ($item['user_id'] ?? 0);
        }, $existingRows);

        $select = ['u.id', 'u.name', 'u.username'];
        $joins = ' FROM users u';
        if (Database::tableExists('roles')) {
            $select[] = 'r.nama_role';
            $joins .= ' LEFT JOIN roles r ON r.id = u.role_id';
        } else {
            $select[] = 'NULL AS nama_role';
        }
        if (Database::tableExists('jabatans')) {
            $select[] = 'j.nama_jabatan';
            $joins .= ' LEFT JOIN jabatans j ON j.id = u.jabatan_id';
        } else {
            $select[] = 'NULL AS nama_jabatan';
        }
        $users = Database::fetchAll('SELECT ' . implode(', ', $select) . $joins . ' ORDER BY u.name ASC');

        $this->view('shifts/mapping_form', [
            'title' => $row ? 'Edit Mapping Shift' : 'Mapping Shift',
            'users' => $users,
            'shifts' => $shifts,
            'row' => $row,
            'selectedShift' => $selectedShift,
            'selectedShiftId' => $shiftId,
            'tanggalMulai' => $tanggalMulai,
            'tanggalAkhir' => $tanggalAkhir,
            'existingUserIds' => $existingUserIds,
            'previewDate' => $previewDate,
        ]);
    }

    public function mappingSave()
    {
        Auth::requireRoles(['hr']);
        $id = (int) $this->input('id', 0);

        if ($id > 0 || $this->input('user_id')) {
            $params = [
                'user_id' => (int) $this->input('user_id'),
                'shift_id' => (int) $this->input('shift_id'),
                'tanggal' => $this->input('tanggal'),
                'status_absen' => $this->input('status_absen', 'belum_absen'),
                'lock_location' => $this->input('lock_location') ? '1' : null,
            ];

            $duplicateParams = [
                'user_id' => $params['user_id'],
                'tanggal' => $params['tanggal'],
            ];
            if ($id) {
                $duplicateParams['id'] = $id;
            }
            $duplicate = Database::fetch('SELECT id FROM mapping_shifts WHERE user_id=:user_id AND tanggal=:tanggal ' . ($id ? 'AND id != :id' : ''), $duplicateParams);
            if ($duplicate) {
                flash('error', 'Pegawai sudah punya mapping shift pada tanggal tersebut.');
                redirect('shifts/mapping-form' . ($id ? '&id=' . $id : ''));
            }

            if ($id) {
                Database::execute('UPDATE mapping_shifts SET user_id=:user_id, shift_id=:shift_id, tanggal=:tanggal, status_absen=:status_absen, lock_location=:lock_location, updated_at=:updated_at WHERE id=:id', $params + ['updated_at' => date('Y-m-d H:i:s'), 'id' => $id]);
                flash('success', 'Mapping shift berhasil diperbarui.');
            } else {
                Database::execute('INSERT INTO mapping_shifts (user_id, shift_id, tanggal, status_absen, lock_location, created_at, updated_at) VALUES (:user_id, :shift_id, :tanggal, :status_absen, :lock_location, :created_at, :updated_at)', $params + ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                flash('success', 'Mapping shift berhasil ditambahkan.');
            }
            redirect('shifts');
        }

        $shiftId = (int) $this->input('shift_id', 0);
        $tanggalMulai = trim((string) $this->input('tanggal_mulai', ''));
        $tanggalAkhir = trim((string) $this->input('tanggal_akhir', $tanggalMulai));
        $statusAbsen = trim((string) $this->input('status_absen', 'belum_absen')) ?: 'belum_absen';
        $lockLocation = $this->input('lock_location') ? '1' : null;
        $userIds = isset($_POST['user_ids']) && is_array($_POST['user_ids'])
            ? array_values(array_unique(array_filter(array_map('intval', $_POST['user_ids']))))
            : [];

        if ($shiftId <= 0) {
            flash('error', 'Shift wajib dipilih.');
            redirect('shifts/mapping-form');
        }
        if ($tanggalMulai === '' || $tanggalAkhir === '') {
            flash('error', 'Tanggal mulai dan tanggal akhir wajib diisi.');
            redirect('shifts/mapping-form&shift_id=' . $shiftId);
        }
        if (strtotime($tanggalMulai) === false || strtotime($tanggalAkhir) === false) {
            flash('error', 'Format tanggal tidak valid.');
            redirect('shifts/mapping-form&shift_id=' . $shiftId);
        }
        if (strtotime($tanggalAkhir) < strtotime($tanggalMulai)) {
            flash('error', 'Tanggal akhir tidak boleh lebih kecil dari tanggal mulai.');
            redirect('shifts/mapping-form&shift_id=' . $shiftId);
        }
        if (!$userIds) {
            flash('error', 'Pilih minimal satu pegawai untuk dimapping.');
            redirect('shifts/mapping-form&shift_id=' . $shiftId);
        }

        $start = new DateTime($tanggalMulai);
        $end = new DateTime($tanggalAkhir);
        $endInclusive = (clone $end)->modify('+1 day');
        $period = new DatePeriod($start, new DateInterval('P1D'), $endInclusive);
        $now = date('Y-m-d H:i:s');
        $inserted = 0;
        $skipped = 0;

        foreach ($period as $date) {
            $tanggal = $date->format('Y-m-d');
            foreach ($userIds as $userId) {
                $duplicate = Database::fetch('SELECT id FROM mapping_shifts WHERE user_id = :user_id AND tanggal = :tanggal LIMIT 1', [
                    'user_id' => $userId,
                    'tanggal' => $tanggal,
                ]);
                if ($duplicate) {
                    $skipped++;
                    continue;
                }
                Database::execute('INSERT INTO mapping_shifts (user_id, shift_id, tanggal, status_absen, lock_location, created_at, updated_at) VALUES (:user_id, :shift_id, :tanggal, :status_absen, :lock_location, :created_at, :updated_at)', [
                    'user_id' => $userId,
                    'shift_id' => $shiftId,
                    'tanggal' => $tanggal,
                    'status_absen' => $statusAbsen,
                    'lock_location' => $lockLocation,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $inserted++;
            }
        }

        if ($inserted === 0) {
            flash('error', 'Semua mapping untuk rentang tanggal tersebut sudah ada.');
        } elseif ($skipped > 0) {
            flash('success', 'Mapping shift berhasil ditambahkan. ' . $inserted . ' data masuk, ' . $skipped . ' data dilewati karena sudah ada.');
        } else {
            flash('success', 'Mapping shift berhasil ditambahkan sebanyak ' . $inserted . ' data.');
        }
        redirect('shifts');
    }

    public function importMappingTemplate()
    {
        Auth::requireRoles(['hr']);
        $templatePath = base_path('mapping_shift_import_template.xlsx');
        if (!is_file($templatePath)) {
            flash('error', 'Template import mapping shift tidak ditemukan.');
            redirect('shifts');
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="mapping-shift-import-template.xlsx"');
        header('Content-Length: ' . (string) filesize($templatePath));
        readfile($templatePath);
        exit;
    }

    public function importMapping()
    {
        Auth::requireRoles(['hr']);

        if (empty($_FILES['mapping_import']['name']) || (int) ($_FILES['mapping_import']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            flash('error', 'File import mapping shift wajib dipilih.');
            redirect('shifts');
        }

        $tmp = trim((string) ($_FILES['mapping_import']['tmp_name'] ?? ''));
        $originalName = trim((string) ($_FILES['mapping_import']['name'] ?? ''));
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            flash('error', 'File import mapping shift tidak valid.');
            redirect('shifts');
        }

        try {
            $rows = $this->readImportRows($tmp, $originalName);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('shifts');
        }

        if (!$rows) {
            flash('error', 'File import tidak berisi data mapping shift.');
            redirect('shifts');
        }

        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];
        $lineNumber = 1;
        $now = date('Y-m-d H:i:s');

        foreach ($rows as $row) {
            $lineNumber++;
            if ($this->rowIsEmpty($row)) {
                continue;
            }

            $userId = $this->resolveUserIdFromImportRow($row);
            $shiftId = $this->resolveShiftIdFromImportRow($row);
            $tanggalMulai = $this->normalizeDateValue($this->importCellValue($row, ['tanggal', 'tanggal_mulai', 'start_date']));
            $tanggalAkhir = $this->normalizeDateValue($this->importCellValue($row, ['tanggal_akhir', 'end_date']) ?: $tanggalMulai);
            $statusAbsen = strtolower(trim((string) $this->importCellValue($row, ['status_absen', 'status', 'status_awal'], 'belum_absen')));
            $lockLocation = $this->normalizeBooleanValue($this->importCellValue($row, ['lock_location', 'lock', 'kunci_lokasi'])) ? '1' : null;

            if (!$userId) {
                $errors[] = 'Baris ' . $lineNumber . ': pegawai tidak ditemukan.';
                continue;
            }
            if (!$shiftId) {
                $errors[] = 'Baris ' . $lineNumber . ': shift tidak ditemukan.';
                continue;
            }
            if ($tanggalMulai === '' || $tanggalAkhir === '') {
                $errors[] = 'Baris ' . $lineNumber . ': tanggal wajib diisi.';
                continue;
            }
            if (strtotime($tanggalMulai) === false || strtotime($tanggalAkhir) === false) {
                $errors[] = 'Baris ' . $lineNumber . ': format tanggal tidak valid.';
                continue;
            }
            if (strtotime($tanggalAkhir) < strtotime($tanggalMulai)) {
                $errors[] = 'Baris ' . $lineNumber . ': tanggal akhir tidak boleh lebih kecil dari tanggal mulai.';
                continue;
            }
            if (!in_array($statusAbsen, ['belum_absen', 'hadir', 'izin', 'mangkir'], true)) {
                $statusAbsen = 'belum_absen';
            }

            $start = new DateTime($tanggalMulai);
            $end = new DateTime($tanggalAkhir);
            $endInclusive = (clone $end)->modify('+1 day');
            $period = new DatePeriod($start, new DateInterval('P1D'), $endInclusive);

            foreach ($period as $date) {
                $tanggal = $date->format('Y-m-d');
                $existing = Database::fetch('SELECT id FROM mapping_shifts WHERE user_id = :user_id AND tanggal = :tanggal LIMIT 1', [
                    'user_id' => $userId,
                    'tanggal' => $tanggal,
                ]);

                if ($existing) {
                    Database::execute('UPDATE mapping_shifts SET shift_id = :shift_id, status_absen = :status_absen, lock_location = :lock_location, updated_at = :updated_at WHERE id = :id', [
                        'shift_id' => $shiftId,
                        'status_absen' => $statusAbsen,
                        'lock_location' => $lockLocation,
                        'updated_at' => $now,
                        'id' => $existing['id'],
                    ]);
                    $updated++;
                } else {
                    Database::execute('INSERT INTO mapping_shifts (user_id, shift_id, tanggal, status_absen, lock_location, created_at, updated_at) VALUES (:user_id, :shift_id, :tanggal, :status_absen, :lock_location, :created_at, :updated_at)', [
                        'user_id' => $userId,
                        'shift_id' => $shiftId,
                        'tanggal' => $tanggal,
                        'status_absen' => $statusAbsen,
                        'lock_location' => $lockLocation,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $inserted++;
                }
            }
        }

        if ($inserted === 0 && $updated === 0 && !$errors) {
            $skipped++;
        }

        if ($errors) {
            $preview = implode(' | ', array_slice($errors, 0, 3));
            $suffix = count($errors) > 3 ? ' dan ' . (count($errors) - 3) . ' error lainnya.' : '';
            flash('error', 'Import mapping selesai dengan catatan. ' . $preview . $suffix);
        }

        if ($inserted > 0 || $updated > 0) {
            $message = 'Import mapping shift selesai. Data baru: ' . $inserted . ', diperbarui: ' . $updated . '.';
            if ($skipped > 0) {
                $message .= ' Dilewati: ' . $skipped . '.';
            }
            flash('success', $message);
        } elseif (!$errors) {
            flash('error', 'Tidak ada data mapping yang berhasil diproses.');
        }

        redirect('shifts');
    }

    private function fetchMappingRowsForExport($startDate, $endDate, $shiftId = 0)
    {
        $select = [
            'm.tanggal',
            'm.status_absen',
            'm.lock_location',
            'u.name AS employee_name',
            'u.username AS employee_username',
            's.nama_shift',
            's.jam_masuk',
            's.jam_keluar'
        ];
        $joins = ' FROM mapping_shifts m LEFT JOIN users u ON u.id = m.user_id LEFT JOIN shifts s ON s.id = m.shift_id';
        if (Database::tableExists('users') && Database::columnExists('users', 'manager_id')) {
            $select[] = 'mgr.name AS manager_name';
            $joins .= ' LEFT JOIN users mgr ON mgr.id = u.manager_id';
        } else {
            $select[] = 'NULL AS manager_name';
        }
        if (Database::tableExists('roles')) {
            $select[] = 'r.nama_role';
            $joins .= ' LEFT JOIN roles r ON r.id = u.role_id';
        } else {
            $select[] = 'NULL AS nama_role';
        }
        if (Database::tableExists('jabatans')) {
            $select[] = 'j.nama_jabatan';
            $joins .= ' LEFT JOIN jabatans j ON j.id = u.jabatan_id';
        } else {
            $select[] = 'NULL AS nama_jabatan';
        }
        if (Database::tableExists('lokasis')) {
            $select[] = 'l.nama_lokasi';
            $joins .= ' LEFT JOIN lokasis l ON l.id = u.lokasi_id';
        } else {
            $select[] = 'NULL AS nama_lokasi';
        }

        $sql = 'SELECT ' . implode(', ', $select) . $joins . ' WHERE m.tanggal >= :start_date AND m.tanggal <= :end_date';
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
        if ($shiftId > 0) {
            $sql .= ' AND m.shift_id = :shift_id';
            $params['shift_id'] = $shiftId;
        }
        $sql .= ' ORDER BY m.tanggal ASC, u.name ASC';
        return Database::fetchAll($sql, $params);
    }

    public function exportMapping()
    {
        Auth::requireRoles(['hr']);
        $startDate = trim((string) $this->input('tanggal_mulai', date('Y-m-d')));
        $endDate = trim((string) $this->input('tanggal_akhir', $startDate));
        $shiftId = (int) $this->input('shift_id', 0);
        if ($startDate === '') {
            $startDate = date('Y-m-d');
        }
        if ($endDate === '') {
            $endDate = $startDate;
        }
        $rows = $this->fetchMappingRowsForExport($startDate, $endDate, $shiftId);

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $exportRows[] = [
                $index + 1,
                trim((string) ($row['tanggal'] ?? '')),
                trim((string) ($row['employee_name'] ?? '')),
                trim((string) ($row['employee_username'] ?? '')),
                trim((string) ($row['manager_name'] ?? '')),
                trim((string) ($row['nama_role'] ?? '')),
                trim((string) ($row['nama_jabatan'] ?? '')),
                trim((string) ($row['nama_lokasi'] ?? '')),
                trim((string) ($row['nama_shift'] ?? '')),
                trim((string) ($row['jam_masuk'] ?? '')),
                trim((string) ($row['jam_keluar'] ?? '')),
                trim((string) ($row['status_absen'] ?? '')),
                !empty($row['lock_location']) ? 'Ya' : 'Tidak',
            ];
        }

        ExportHelper::downloadExcel(
            'mapping-shift-' . date('Ymd-His') . '.xlsx',
            'Export Mapping Shift',
            ['No', 'Tanggal', 'Nama Pegawai', 'Username', 'Manager', 'Role', 'Jabatan', 'Lokasi', 'Shift', 'Jam Masuk', 'Jam Keluar', 'Status', 'Lock Location'],
            $exportRows,
            [
                'meta' => [
                    'Tanggal Mulai' => $startDate,
                    'Tanggal Akhir' => $endDate,
                    'Filter Shift ID' => $shiftId > 0 ? (string) $shiftId : 'Semua Shift',
                ],
                'empty_message' => 'Belum ada data mapping shift untuk filter yang dipilih.',
            ]
        );
    }

    private function normalizeImportHeader($header)
    {
        $header = strtolower(trim((string) $header));
        $header = str_replace([' ', '-', '.', '/'], '_', $header);
        $header = preg_replace('/[^a-z0-9_]/', '', $header);
        $map = [
            'nama_pegawai' => 'nama_pegawai',
            'pegawai' => 'nama_pegawai',
            'employee_name' => 'nama_pegawai',
            'nama' => 'nama_pegawai',
            'username' => 'username',
            'user_name' => 'username',
            'email' => 'email',
            'user_id' => 'user_id',
            'id_user' => 'user_id',
            'shift' => 'nama_shift',
            'nama_shift' => 'nama_shift',
            'shift_name' => 'nama_shift',
            'shift_id' => 'shift_id',
            'id_shift' => 'shift_id',
            'tanggal' => 'tanggal',
            'date' => 'tanggal',
            'tanggal_mulai' => 'tanggal_mulai',
            'start_date' => 'tanggal_mulai',
            'tanggal_akhir' => 'tanggal_akhir',
            'end_date' => 'tanggal_akhir',
            'status' => 'status_absen',
            'status_awal' => 'status_absen',
            'status_absen' => 'status_absen',
            'lock_location' => 'lock_location',
            'lock' => 'lock_location',
            'kunci_lokasi' => 'lock_location',
        ];
        return $map[$header] ?? $header;
    }

    private function readImportRows($tmp, $originalName)
    {
        $extension = strtolower(pathinfo((string) $originalName, PATHINFO_EXTENSION));
        if ($extension === 'xlsx') {
            return $this->readXlsxRows($tmp);
        }
        if ($extension === 'csv') {
            return $this->readCsvRows($tmp);
        }
        throw new RuntimeException('Import mapping shift mendukung file Excel .xlsx atau CSV. Gunakan template Excel yang sudah disediakan.');
    }



    private function readXlsxRows($tmp)
    {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('Server belum mendukung pembacaan file Excel .xlsx.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmp) !== true) {
            throw new RuntimeException('File Excel tidak bisa dibuka.');
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml !== false) {
            $sharedDoc = @simplexml_load_string($sharedXml);
            if ($sharedDoc) {
                $namespaces = $sharedDoc->getNamespaces(true);
                $mainNs = $namespaces[''] ?? 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
                foreach ($sharedDoc->children($mainNs)->si as $si) {
                    $textValue = '';
                    if (isset($si->t)) {
                        $textValue = (string) $si->t;
                    } elseif (isset($si->r)) {
                        foreach ($si->r as $run) {
                            $textValue .= (string) $run->t;
                        }
                    }
                    $sharedStrings[] = trim($textValue);
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheetXml === false) {
            throw new RuntimeException('Sheet pertama pada file Excel tidak ditemukan.');
        }

        $sheetDoc = @simplexml_load_string($sheetXml);
        if (!$sheetDoc) {
            throw new RuntimeException('Isi file Excel tidak valid.');
        }

        $namespaces = $sheetDoc->getNamespaces(true);
        $mainNs = $namespaces[''] ?? 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rowsXml = $sheetDoc->children($mainNs)->sheetData->row ?? [];

        $rows = [];
        $headers = [];
        foreach ($rowsXml as $rowIndex => $rowNode) {
            $rowData = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                preg_match('/([A-Z]+)/', $ref, $matches);
                $column = $matches[1] ?? '';
                if ($column === '') {
                    continue;
                }
                $columnIndex = $this->excelColumnToIndex($column);
                $type = (string) ($cell['t'] ?? '');
                $value = '';
                if ($type === 's') {
                    $sharedIndex = (int) ($cell->v ?? -1);
                    $value = $sharedStrings[$sharedIndex] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = trim((string) ($cell->is->t ?? ''));
                } else {
                    $value = trim((string) ($cell->v ?? ''));
                }
                $rowData[$columnIndex] = $value;
            }

            if ($rowIndex == 0) {
                if (!$rowData) {
                    throw new RuntimeException('Header file Excel tidak ditemukan.');
                }
                ksort($rowData);
                foreach ($rowData as $index => $headerValue) {
                    $headers[$index] = $this->normalizeImportHeader($headerValue);
                }
                continue;
            }

            if (!$headers) {
                continue;
            }

            $normalizedRow = [];
            foreach ($headers as $index => $headerName) {
                $normalizedRow[$headerName] = isset($rowData[$index]) ? trim((string) $rowData[$index]) : '';
            }
            $rows[] = $normalizedRow;
        }

        return $rows;
    }

    private function excelColumnToIndex($letters)
    {
        $letters = strtoupper(trim((string) $letters));
        $index = 0;
        $length = strlen($letters);
        for ($i = 0; $i < $length; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - 64);
        }
        return max(1, $index) - 1;
    }

    private function readCsvRows($tmp)
    {
        $handle = @fopen($tmp, 'r');
        if (!$handle) {
            throw new RuntimeException('File CSV tidak bisa dibaca.');
        }

        $headers = fgetcsv($handle);
        if (!$headers) {
            fclose($handle);
            throw new RuntimeException('Header file import tidak ditemukan.');
        }
        if (isset($headers[0])) {
            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]);
        }
        $headers = array_map([$this, 'normalizeImportHeader'], $headers);

        $rows = [];
        while (($values = fgetcsv($handle)) !== false) {
            $row = [];
            foreach ($headers as $index => $header) {
                $row[$header] = isset($values[$index]) ? trim((string) $values[$index]) : '';
            }
            $rows[] = $row;
        }
        fclose($handle);
        return $rows;
    }

    private function importCellValue(array $row, array $keys, $default = '')
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && trim((string) $row[$key]) !== '') {
                return trim((string) $row[$key]);
            }
        }
        return $default;
    }

    private function rowIsEmpty(array $row)
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }
        return true;
    }

    private function resolveUserIdFromImportRow(array $row)
    {
        $userId = (int) $this->importCellValue($row, ['user_id'], '0');
        if ($userId > 0) {
            $exists = Database::fetch('SELECT id FROM users WHERE id = :id LIMIT 1', ['id' => $userId]);
            if ($exists) {
                return $userId;
            }
        }

        $username = $this->importCellValue($row, ['username']);
        if ($username !== '') {
            $user = Database::fetch('SELECT id FROM users WHERE username = :value LIMIT 1', ['value' => $username]);
            if ($user) {
                return (int) $user['id'];
            }
        }

        $email = $this->importCellValue($row, ['email']);
        if ($email !== '') {
            $user = Database::fetch('SELECT id FROM users WHERE email = :value LIMIT 1', ['value' => $email]);
            if ($user) {
                return (int) $user['id'];
            }
        }

        $name = $this->importCellValue($row, ['nama_pegawai']);
        if ($name !== '') {
            $user = Database::fetch('SELECT id FROM users WHERE name = :value LIMIT 1', ['value' => $name]);
            if ($user) {
                return (int) $user['id'];
            }
        }

        return 0;
    }

    private function resolveShiftIdFromImportRow(array $row)
    {
        $shiftId = (int) $this->importCellValue($row, ['shift_id'], '0');
        if ($shiftId > 0) {
            $exists = Database::fetch('SELECT id FROM shifts WHERE id = :id LIMIT 1', ['id' => $shiftId]);
            if ($exists) {
                return $shiftId;
            }
        }

        $shiftName = $this->importCellValue($row, ['nama_shift']);
        if ($shiftName !== '') {
            $shift = Database::fetch('SELECT id FROM shifts WHERE nama_shift = :value LIMIT 1', ['value' => $shiftName]);
            if ($shift) {
                return (int) $shift['id'];
            }
        }

        return 0;
    }

    private function normalizeDateValue($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $value)) {
            $parts = explode('/', $value);
            return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }
        if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $value)) {
            $parts = explode('-', $value);
            return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }
        if (is_numeric($value) && (float) $value > 0) {
            $timestamp = ((float) $value - 25569) * 86400;
            if ($timestamp > 0) {
                return gmdate('Y-m-d', (int) round($timestamp));
            }
        }

        $time = strtotime($value);
        return $time ? date('Y-m-d', $time) : '';
    }

    private function normalizeBooleanValue($value)
    {
        $value = strtolower(trim((string) $value));
        return in_array($value, ['1', 'ya', 'yes', 'true', 'aktif', 'on'], true);
    }
}
