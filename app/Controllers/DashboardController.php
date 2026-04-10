<?php
class DashboardController extends Controller
{

    public function menu()
    {
        Auth::requireLogin();

        if (!Auth::hasRole(['perawat', 'security', 'dokter'])) {
            redirect('dashboard');
        }

        $user = Auth::user() ?? [];
        $userName = $user['name'] ?? 'Petugas';
        $roleSlug = Auth::roleSlug() ?: 'staff';

        if ($roleSlug === 'security') {
            $this->view('dashboard/security_menu', [
                'title' => 'Semua Menu Security',
                'userName' => $userName,
            ]);
            return;
        }

        if ($roleSlug === 'dokter') {
            $this->view('dashboard/doctor_menu', [
                'title' => 'Semua Menu Dokter',
                'userName' => $userName,
            ]);
            return;
        }

        $this->view('dashboard/nurse_menu', [
            'title' => 'Semua Menu',
            'userName' => $userName,
        ]);
    }

    private function safeCount($table, $where = '1=1', $params = [], $column = '*')
    {
        if (!Database::tableExists($table)) {
            return 0;
        }

        $row = Database::fetch("SELECT COUNT($column) AS total FROM {$table} WHERE {$where}", $params);
        return (int) ($row['total'] ?? 0);
    }

    private function safeSum($table, $column, $where = '1=1', $params = [])
    {
        if (!Database::tableExists($table) || !Database::columnExists($table, $column)) {
            return 0;
        }

        $row = Database::fetch("SELECT COALESCE(SUM({$column}), 0) AS total FROM {$table} WHERE {$where}", $params);
        return (float) ($row['total'] ?? 0);
    }


    private function parseDurationMinutes($value)
    {
        $value = trim((string) $value);
        if ($value === '' || $value === '0' || $value === '00:00') {
            return 0;
        }

        if (preg_match('/^(\d{1,2}):(\d{2})$/', $value, $m)) {
            return ((int) $m[1] * 60) + (int) $m[2];
        }

        if (preg_match('/-?\d+/', $value, $m)) {
            return max(0, (int) $m[0]);
        }

        return 0;
    }

    private function buildTrendDays($days = 7)
    {
        $days = max(1, (int) $days);
        $items = [];
        for ($offset = $days - 1; $offset >= 0; $offset--) {
            $date = date('Y-m-d', strtotime('-' . $offset . ' days'));
            $items[$date] = [
                'date' => $date,
                'label' => date('d M', strtotime($date)),
                'day' => date('D', strtotime($date)),
                'count' => 0,
                'minutes' => 0,
            ];
        }
        return $items;
    }

    private function normalizeTrendOutput(array $trend)
    {
        $maxCount = 1;
        foreach ($trend as $item) {
            $maxCount = max($maxCount, (int) ($item['count'] ?? 0));
        }
        foreach ($trend as &$item) {
            $item['height'] = max(12, (int) round((((int) ($item['count'] ?? 0)) / $maxCount) * 100));
        }
        unset($item);
        return array_values($trend);
    }

    private function computeOvertimeMinutes($date, $start, $end)
    {
        $date = trim((string) $date) ?: date('Y-m-d');
        $start = trim((string) $start);
        $end = trim((string) $end);
        if ($start === '' || $end === '') {
            return 0;
        }

        $startTs = strtotime($date . ' ' . $start);
        $endTs = strtotime($date . ' ' . $end);
        if ($startTs === false || $endTs === false || $endTs < $startTs) {
            return 0;
        }

        return (int) floor(($endTs - $startTs) / 60);
    }

    private function attendanceAnalytics($lookbackDays = 30, $trendDays = 7)
    {
        $result = [
            'top_late' => [],
            'trend' => $this->normalizeTrendOutput($this->buildTrendDays($trendDays)),
            'totals' => ['late_events' => 0, 'late_minutes' => 0, 'employees' => 0],
        ];
        if (!Database::tableExists('mapping_shifts')) {
            return $result;
        }

        $startDate = date('Y-m-d', strtotime('-' . max(0, ((int) $lookbackDays) - 1) . ' days'));
        $rows = Database::fetchAll(
            'SELECT m.user_id, m.tanggal, m.telat, u.name
             FROM mapping_shifts m
             LEFT JOIN users u ON u.id = m.user_id
             WHERE m.tanggal >= :start_date
             ORDER BY m.tanggal DESC, m.id DESC',
            ['start_date' => $startDate]
        );

        $trend = $this->buildTrendDays($trendDays);
        $employees = [];
        foreach ($rows as $row) {
            $minutes = $this->parseDurationMinutes($row['telat'] ?? '');
            if ($minutes <= 0) {
                continue;
            }

            $dateKey = (string) ($row['tanggal'] ?? '');
            if (isset($trend[$dateKey])) {
                $trend[$dateKey]['count']++;
                $trend[$dateKey]['minutes'] += $minutes;
            }

            $employeeKey = ((int) ($row['user_id'] ?? 0)) . '|' . trim((string) ($row['name'] ?? 'Pegawai'));
            if (!isset($employees[$employeeKey])) {
                $employees[$employeeKey] = [
                    'employee_name' => trim((string) ($row['name'] ?? '')) ?: 'Pegawai',
                    'late_count' => 0,
                    'late_minutes' => 0,
                    'last_late_date' => null,
                ];
            }
            $employees[$employeeKey]['late_count']++;
            $employees[$employeeKey]['late_minutes'] += $minutes;
            if (empty($employees[$employeeKey]['last_late_date']) || (string) $row['tanggal'] > (string) $employees[$employeeKey]['last_late_date']) {
                $employees[$employeeKey]['last_late_date'] = (string) ($row['tanggal'] ?? '');
            }
            $result['totals']['late_events']++;
            $result['totals']['late_minutes'] += $minutes;
        }

        $result['totals']['employees'] = count($employees);
        $topLate = array_values($employees);
        usort($topLate, function ($a, $b) {
            if ((int) $a['late_count'] === (int) $b['late_count']) {
                if ((int) $a['late_minutes'] === (int) $b['late_minutes']) {
                    return strcmp((string) $a['employee_name'], (string) $b['employee_name']);
                }
                return (int) $b['late_minutes'] <=> (int) $a['late_minutes'];
            }
            return (int) $b['late_count'] <=> (int) $a['late_count'];
        });

        $result['top_late'] = array_slice($topLate, 0, 8);
        $result['trend'] = $this->normalizeTrendOutput($trend);
        return $result;
    }

    private function overtimeAnalytics($lookbackDays = 30, $trendDays = 7)
    {
        $result = [
            'top_employees' => [],
            'trend' => $this->normalizeTrendOutput($this->buildTrendDays($trendDays)),
            'totals' => ['sessions' => 0, 'minutes' => 0, 'employees' => 0, 'active' => 0],
        ];
        if (!Database::tableExists('overtime_entries')) {
            return $result;
        }

        $startDate = date('Y-m-d', strtotime('-' . max(0, ((int) $lookbackDays) - 1) . ' days'));
        $rows = Database::fetchAll(
            'SELECT o.user_id, o.tanggal, o.jam_masuk, o.jam_keluar, o.status, u.name
             FROM overtime_entries o
             LEFT JOIN users u ON u.id = o.user_id
             WHERE o.tanggal >= :start_date
             ORDER BY o.tanggal DESC, o.id DESC',
            ['start_date' => $startDate]
        );

        $trend = $this->buildTrendDays($trendDays);
        $employees = [];
        foreach ($rows as $row) {
            $minutes = $this->computeOvertimeMinutes($row['tanggal'] ?? '', $row['jam_masuk'] ?? '', $row['jam_keluar'] ?? '');
            $isActive = trim((string) ($row['jam_masuk'] ?? '')) !== '' && trim((string) ($row['jam_keluar'] ?? '')) === '';
            $employeeKey = ((int) ($row['user_id'] ?? 0)) . '|' . trim((string) ($row['name'] ?? 'Pegawai'));
            if (!isset($employees[$employeeKey])) {
                $employees[$employeeKey] = [
                    'employee_name' => trim((string) ($row['name'] ?? '')) ?: 'Pegawai',
                    'session_count' => 0,
                    'total_minutes' => 0,
                    'active_count' => 0,
                    'last_overtime_date' => null,
                ];
            }

            $employees[$employeeKey]['session_count']++;
            $employees[$employeeKey]['total_minutes'] += $minutes;
            if ($isActive) {
                $employees[$employeeKey]['active_count']++;
                $result['totals']['active']++;
            }
            if (empty($employees[$employeeKey]['last_overtime_date']) || (string) $row['tanggal'] > (string) $employees[$employeeKey]['last_overtime_date']) {
                $employees[$employeeKey]['last_overtime_date'] = (string) ($row['tanggal'] ?? '');
            }

            $dateKey = (string) ($row['tanggal'] ?? '');
            if (isset($trend[$dateKey])) {
                $trend[$dateKey]['count']++;
                $trend[$dateKey]['minutes'] += $minutes;
            }

            $result['totals']['sessions']++;
            $result['totals']['minutes'] += $minutes;
        }

        $result['totals']['employees'] = count($employees);
        $topEmployees = array_values($employees);
        usort($topEmployees, function ($a, $b) {
            if ((int) $a['session_count'] === (int) $b['session_count']) {
                if ((int) $a['total_minutes'] === (int) $b['total_minutes']) {
                    return strcmp((string) $a['employee_name'], (string) $b['employee_name']);
                }
                return (int) $b['total_minutes'] <=> (int) $a['total_minutes'];
            }
            return (int) $b['session_count'] <=> (int) $a['session_count'];
        });

        $result['top_employees'] = array_slice($topEmployees, 0, 8);
        $result['trend'] = $this->normalizeTrendOutput($trend);
        return $result;
    }

    private function visitAnalytics($lookbackDays = 30, $trendDays = 7)
    {
        $result = [
            'top_employees' => [],
            'trend' => $this->normalizeTrendOutput($this->buildTrendDays($trendDays)),
            'recent' => [],
            'totals' => ['today' => 0, 'active' => 0, 'employees' => 0, 'records' => 0],
        ];

        $today = date('Y-m-d');
        $trend = $this->buildTrendDays($trendDays);
        $employees = [];
        $recent = [];

        if (Database::tableExists('visit_entries')) {
            $startDate = date('Y-m-d', strtotime('-' . max(0, ((int) $lookbackDays) - 1) . ' days'));
            $rows = Database::fetchAll(
                'SELECT employee_name, visit_date, visit_in_at, visit_out_at, status, notes
                 FROM visit_entries
                 WHERE visit_date >= :start_date
                 ORDER BY visit_date DESC, id DESC',
                ['start_date' => $startDate]
            );
            for ($i = 0; $i < count($rows); $i++) {
                $row = $rows[$i];
                $employeeName = trim((string) ($row['employee_name'] ?? '')) ?: 'Pegawai';
                $dateKey = trim((string) ($row['visit_date'] ?? ''));
                $status = strtolower(trim((string) ($row['status'] ?? 'berlangsung')));
                if (!isset($employees[$employeeName])) {
                    $employees[$employeeName] = [
                        'employee_name' => $employeeName,
                        'visit_count' => 0,
                        'active_count' => 0,
                        'last_visit_date' => null,
                    ];
                }
                $employees[$employeeName]['visit_count']++;
                if ($status === '' || $status === 'berlangsung' || $status === 'aktif') {
                    $employees[$employeeName]['active_count']++;
                }
                if (empty($employees[$employeeName]['last_visit_date']) || $dateKey > (string) $employees[$employeeName]['last_visit_date']) {
                    $employees[$employeeName]['last_visit_date'] = $dateKey;
                }
                if (isset($trend[$dateKey])) {
                    $trend[$dateKey]['count']++;
                }
                if ($dateKey === $today) {
                    $result['totals']['today']++;
                }
                if ($status === '' || $status === 'berlangsung' || $status === 'aktif') {
                    $result['totals']['active']++;
                }
                $result['totals']['records']++;
                if (count($recent) < 5) {
                    $recent[] = [
                        'employee_name' => $employeeName,
                        'tanggal' => $dateKey,
                        'status' => trim((string) ($row['status'] ?? 'berlangsung')) ?: 'berlangsung',
                        'keterangan' => trim((string) ($row['notes'] ?? '')),
                    ];
                }
            }
        } elseif (Database::tableExists('module_entries')) {
            $startDate = date('Y-m-d', strtotime('-' . max(0, ((int) $lookbackDays) - 1) . ' days'));
            $rows = Database::fetchAll(
                "SELECT judul, tanggal, status, keterangan, module_slug
                 FROM module_entries
                 WHERE module_slug IN ('visits','doctor-visits') AND tanggal >= :start_date
                 ORDER BY tanggal DESC, id DESC",
                ['start_date' => $startDate]
            );
            for ($i = 0; $i < count($rows); $i++) {
                $row = $rows[$i];
                $employeeName = trim((string) ($row['judul'] ?? '')) ?: strtoupper((string) ($row['module_slug'] ?? 'VISIT'));
                $dateKey = trim((string) ($row['tanggal'] ?? ''));
                $status = strtolower(trim((string) ($row['status'] ?? 'berlangsung')));
                if (!isset($employees[$employeeName])) {
                    $employees[$employeeName] = [
                        'employee_name' => $employeeName,
                        'visit_count' => 0,
                        'active_count' => 0,
                        'last_visit_date' => null,
                    ];
                }
                $employees[$employeeName]['visit_count']++;
                if ($status === '' || $status === 'berlangsung' || $status === 'aktif') {
                    $employees[$employeeName]['active_count']++;
                }
                if (empty($employees[$employeeName]['last_visit_date']) || $dateKey > (string) $employees[$employeeName]['last_visit_date']) {
                    $employees[$employeeName]['last_visit_date'] = $dateKey;
                }
                if (isset($trend[$dateKey])) {
                    $trend[$dateKey]['count']++;
                }
                if ($dateKey === $today) {
                    $result['totals']['today']++;
                }
                if ($status === '' || $status === 'berlangsung' || $status === 'aktif') {
                    $result['totals']['active']++;
                }
                $result['totals']['records']++;
                if (count($recent) < 5) {
                    $recent[] = [
                        'employee_name' => $employeeName,
                        'tanggal' => $dateKey,
                        'status' => trim((string) ($row['status'] ?? 'berlangsung')) ?: 'berlangsung',
                        'keterangan' => trim((string) ($row['keterangan'] ?? '')),
                    ];
                }
            }
        }

        $result['totals']['employees'] = count($employees);
        $topEmployees = array_values($employees);
        usort($topEmployees, function ($a, $b) {
            if ((int) $a['visit_count'] === (int) $b['visit_count']) {
                if ((int) $a['active_count'] === (int) $b['active_count']) {
                    return strcmp((string) $a['employee_name'], (string) $b['employee_name']);
                }
                return (int) $b['active_count'] <=> (int) $a['active_count'];
            }
            return (int) $b['visit_count'] <=> (int) $a['visit_count'];
        });

        $result['top_employees'] = array_slice($topEmployees, 0, 8);
        $result['recent'] = $recent;
        $result['trend'] = $this->normalizeTrendOutput($trend);
        return $result;
    }

    private function faceVerificationAnalytics()
    {
        $result = [
            'verified' => 0,
            'pending' => 0,
            'percentage' => 0,
            'latest' => [],
        ];
        if (!Database::tableExists('users') || !Database::columnExists('users', 'foto_face_recognition')) {
            return $result;
        }

        $select = 'SELECT id, name, foto_face_recognition';
        if (Database::columnExists('users', 'face_registered_at')) {
            $select .= ', face_registered_at';
        } else {
            $select .= ', NULL AS face_registered_at';
        }
        $select .= ' FROM users ORDER BY name ASC';
        $rows = Database::fetchAll($select);

        $latest = [];
        for ($i = 0; $i < count($rows); $i++) {
            $row = $rows[$i];
            $hasFace = trim((string) ($row['foto_face_recognition'] ?? '')) !== '';
            if ($hasFace) {
                $result['verified']++;
                $latest[] = [
                    'name' => trim((string) ($row['name'] ?? '')) ?: 'Pegawai',
                    'registered_at' => trim((string) ($row['face_registered_at'] ?? '')),
                ];
            } else {
                $result['pending']++;
            }
        }

        $total = $result['verified'] + $result['pending'];
        $result['percentage'] = $total > 0 ? (int) round(($result['verified'] / $total) * 100) : 0;
        usort($latest, function ($a, $b) {
            return strcmp((string) $b['registered_at'], (string) $a['registered_at']);
        });
        $result['latest'] = array_slice($latest, 0, 5);
        return $result;
    }

    public function index()
    {
        Auth::requireLogin();

        $user = Auth::user() ?? [];
        $userId = (int) ($user['id'] ?? 0);
        $today = date('Y-m-d');
        $isAdmin = Auth::isAdmin();
        $isHr = Auth::hasRole(['hr', 'hrd']);
        $roleSlug = Auth::roleSlug() ?: 'staff';

        $office = Database::tableExists('settings')
            ? Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1')
            : [];

        $officeName = !empty($office['nama_kantor']) ? $office['nama_kantor'] : 'Kantor Pusat';
        $officeRadius = !empty($office['radius_kantor']) ? $office['radius_kantor'] : '100';

        $todayAttendance = null;
        if (Database::tableExists('mapping_shifts') && Database::tableExists('shifts')) {
            $todayAttendance = Database::fetch(
                'SELECT m.*, s.nama_shift, s.jam_masuk AS shift_masuk, s.jam_keluar AS shift_keluar
                 FROM mapping_shifts m
                 LEFT JOIN shifts s ON s.id = m.shift_id
                 WHERE m.user_id = :user_id AND m.tanggal = :tanggal
                 ORDER BY m.id DESC LIMIT 1',
                ['user_id' => $userId, 'tanggal' => $today]
            );
        }
        if ($todayAttendance) {
            $todayAttendance['nama_lokasi'] = $officeName;
            $todayAttendance['radius'] = $officeRadius;
        }

        $totalEmployees = $this->safeCount('users');
        $presentToday = $this->safeCount('mapping_shifts', 'tanggal = :tanggal', ['tanggal' => $today]);
        $totalShift = $this->safeCount('shifts');
        $totalInventory = $this->safeCount('inventories');
        $totalPayroll = $this->safeCount('payrolls');
        $totalLocations = $this->safeCount('lokasis');
        $totalDivisions = Database::tableExists('divisions')
            ? $this->safeCount('divisions')
            : (Database::tableExists('module_entries') ? $this->safeCount('module_entries', "module_slug = 'divisions'") : 0);
        $lateToday = $this->safeCount('mapping_shifts', "tanggal = :tanggal AND telat IS NOT NULL AND telat <> '' AND telat <> '0' AND telat <> '00:00'", ['tanggal' => $today]);
        $leaveApproved = $this->safeCount('module_entries', "module_slug = 'leave' AND status IN ('disetujui', 'approved', 'selesai')");
        $pendingApprovalsCount = $this->safeCount('module_entries', "status IN ('diajukan', 'review', 'verifikasi', 'draft', 'diproses')");

        $attendanceRate = $totalEmployees > 0 ? (int) round(($presentToday / $totalEmployees) * 100) : 0;
        $absentToday = max($totalEmployees - $presentToday, 0);

        $summary = [
            'pegawai' => $totalEmployees,
            'shift' => $totalShift,
            'absen_hari_ini' => $presentToday,
            'inventory' => $totalInventory,
            'payroll' => $totalPayroll,
            'late_today' => $lateToday,
            'leave_today' => $leaveApproved,
            'pending_approvals' => $pendingApprovalsCount,
            'locations' => $totalLocations,
            'divisions' => $totalDivisions,
            'attendance_rate' => $attendanceRate,
            'absent_today' => $absentToday,
        ];

        $recentAttendance = [];
        if (Database::tableExists('mapping_shifts')) {
            $recentAttendanceSql = 'SELECT m.*, u.name, s.nama_shift FROM mapping_shifts m
                LEFT JOIN users u ON u.id = m.user_id
                LEFT JOIN shifts s ON s.id = m.shift_id';
            $recentParams = [];
            if (!$isAdmin && !$isHr) {
                $recentAttendanceSql .= ' WHERE m.user_id = :user_id';
                $recentParams['user_id'] = $userId;
            }
            $recentAttendanceSql .= ' ORDER BY m.tanggal DESC, m.id DESC LIMIT 8';
            $recentAttendance = Database::fetchAll($recentAttendanceSql, $recentParams);
        }

        $attendanceTrend = [];
        if (Database::tableExists('mapping_shifts')) {
            for ($offset = 6; $offset >= 0; $offset--) {
                $date = date('Y-m-d', strtotime('-' . $offset . ' days'));
                $count = $this->safeCount('mapping_shifts', 'tanggal = :tanggal', ['tanggal' => $date]);
                $attendanceTrend[] = [
                    'date' => $date,
                    'label' => date('d M', strtotime($date)),
                    'day' => date('D', strtotime($date)),
                    'count' => $count,
                ];
            }
        }

        $maxAttendance = 1;
        foreach ($attendanceTrend as $trendItem) {
            if ($trendItem['count'] > $maxAttendance) {
                $maxAttendance = $trendItem['count'];
            }
        }
        foreach ($attendanceTrend as &$trendItem) {
            $trendItem['height'] = max(12, (int) round(($trendItem['count'] / $maxAttendance) * 100));
        }
        unset($trendItem);

        $divisionStats = [];
        if (Database::tableExists('divisions')) {
            $divisionStats = Database::fetchAll(
                'SELECT d.nama_divisi AS label,
                        COUNT(u.id) AS total
                 FROM divisions d
                 LEFT JOIN users u ON u.division_id = d.id
                 GROUP BY d.id, d.nama_divisi
                 ORDER BY total DESC, d.nama_divisi ASC
                 LIMIT 5'
            );
        }

        $maxDivision = 1;
        foreach ($divisionStats as $division) {
            if ((int) $division['total'] > $maxDivision) {
                $maxDivision = (int) $division['total'];
            }
        }
        foreach ($divisionStats as &$division) {
            $division['width'] = max(14, (int) round((((int) $division['total']) / $maxDivision) * 100));
        }
        unset($division);

        $pendingApprovals = [];
        if (Database::tableExists('module_entries')) {
            $pendingApprovals = Database::fetchAll(
                "SELECT module_slug, judul, kategori, status, tanggal
                 FROM module_entries
                 WHERE status IN ('diajukan', 'review', 'verifikasi', 'draft', 'diproses')
                 ORDER BY tanggal ASC, id DESC
                 LIMIT 7"
            );
        }

        $upcomingActivities = [];
        if (Database::tableExists('module_entries')) {
            $upcomingActivities = Database::fetchAll(
                'SELECT module_slug, judul, kategori, status, tanggal
                 FROM module_entries
                 WHERE tanggal IS NOT NULL
                 ORDER BY tanggal ASC, id DESC
                 LIMIT 6'
            );
        }

        $lowStockItems = [];
        if (Database::tableExists('inventories')) {
            $lowStockItems = Database::fetchAll(
                'SELECT nama_barang, stok, uom, kode_barang
                 FROM inventories
                 ORDER BY stok ASC, id DESC
                 LIMIT 5'
            );
        }

        $latestPayroll = null;
        if (Database::tableExists('payrolls')) {
            $latestPayroll = Database::fetch(
                'SELECT bulan, tahun, COUNT(*) AS total_slip, COALESCE(SUM(grand_total), 0) AS total_bayar
                 FROM payrolls
                 GROUP BY tahun, bulan
                 ORDER BY tahun DESC, bulan DESC
                 LIMIT 1'
            );
        }

        $payrollEstimate = [
            'total_salary' => $this->safeSum('users', 'gaji_pokok'),
            'total_meal_allowance' => $this->safeSum('users', 'tunjangan_makan'),
            'total_transport_allowance' => $this->safeSum('users', 'tunjangan_transport'),
            'cash_advance_balance' => $this->safeSum('users', 'saldo_kasbon'),
        ];

        $approvalModules = [];
        if (Database::tableExists('module_entries')) {
            $approvalModules = Database::fetchAll(
                "SELECT module_slug, COUNT(*) AS total
                 FROM module_entries
                 WHERE status IN ('diajukan', 'review', 'verifikasi', 'draft', 'diproses')
                 GROUP BY module_slug
                 ORDER BY total DESC, module_slug ASC
                 LIMIT 5"
            );
        }

        $adminQuickActions = [
            ['route' => 'roles', 'title' => 'Role & Akses', 'caption' => 'Atur hak akses dan struktur akun'],
            ['route' => 'locations', 'title' => 'Lokasi Kerja', 'caption' => 'Kelola area kerja dan titik kantor'],
            ['route' => 'finance-requests', 'title' => 'Approval Keuangan', 'caption' => 'Kasbon, reimbursement, approval'],
            ['route' => 'inventory', 'title' => 'Inventory & Aset', 'caption' => 'Lacak stok dan kebutuhan operasional'],
            ['route' => 'meetings', 'title' => 'Rapat & Kalender', 'caption' => 'Pantau agenda manajemen rumah sakit'],
            ['route' => 'settings', 'title' => 'Pengaturan Sistem', 'caption' => 'Kantor, GPS, brand, dan konfigurasi'],
        ];

        $hrQuickActions = [
            ['route' => 'employees', 'title' => 'Data Pegawai', 'caption' => 'Kelola data dan profil pegawai'],
            ['route' => 'contracts', 'title' => 'Kontrak', 'caption' => 'Monitor masa aktif kontrak pegawai'],
            ['route' => 'attendance', 'title' => 'Rekap Absensi', 'caption' => 'Pantau hadir, telat, dan alfa'],
            ['route' => 'doctor-visits', 'title' => 'Visit', 'caption' => 'Pantau visit dokter dan kunjungan'],
            ['route' => 'performance', 'title' => 'Kinerja', 'caption' => 'Review performa dan laporan kerja'],
            ['route' => 'leave', 'title' => 'Cuti & Izin', 'caption' => 'Proses pengajuan staff'],
            ['route' => 'payroll', 'title' => 'Payroll', 'caption' => 'Lihat periode dan slip gaji'],
            ['route' => 'shifts', 'title' => 'Shift Kerja', 'caption' => 'Atur shift dan mapping harian'],
        ];

        $staffQuickActions = [
            ['route' => 'attendance/in', 'title' => 'Absen In', 'caption' => 'Check-in sekarang'],
            ['route' => 'attendance/out', 'title' => 'Absen Out', 'caption' => 'Check-out sekarang'],
            ['route' => 'reimbursements', 'title' => 'Reimbursement', 'caption' => 'Ajukan penggantian biaya'],
            ['route' => 'leave', 'title' => 'Cuti', 'caption' => 'Ajukan cuti dan izin'],
            ['route' => 'attendance-check', 'title' => 'Presensi Online', 'caption' => 'Absensi online harian'],
            ['route' => 'overtime-request', 'title' => 'Lembur', 'caption' => 'Ajukan lembur'],
            ['route' => 'attendance-log', 'title' => 'Daftar Kehadiran', 'caption' => 'Lihat histori kehadiran'],
            ['route' => 'payroll', 'title' => 'Slip Gaji', 'caption' => 'Lihat payroll dan slip'],
            ['route' => 'meetings', 'title' => 'Kalender', 'caption' => 'Jadwal dan agenda'],
        ];

        $moduleShortcuts = [
            ['label' => 'Payroll', 'route' => 'payroll', 'value' => $totalPayroll],
            ['label' => 'Lokasi', 'route' => 'locations', 'value' => $totalLocations],
            ['label' => 'Inventory', 'route' => 'inventory', 'value' => $totalInventory],
            ['label' => 'Approval', 'route' => 'finance-requests', 'value' => $pendingApprovalsCount],
            ['label' => 'Laporan', 'route' => 'reports', 'value' => count($upcomingActivities)],
            ['label' => 'Role', 'route' => 'roles', 'value' => Database::tableExists('roles') ? $this->safeCount('roles') : 0],
        ];

        $latestUserPayroll = null;
        if (Database::tableExists('payrolls')) {
            $latestUserPayroll = Database::fetch(
                'SELECT grand_total, bulan, tahun, created_at, updated_at
                 FROM payrolls
                 WHERE user_id = :user_id
                 ORDER BY tahun DESC, bulan DESC, id DESC
                 LIMIT 1',
                ['user_id' => $userId]
            );
        }

        $nurseMetrics = [
            'payroll_amount' => (int) ($latestUserPayroll['grand_total'] ?? 0),
            'payroll_label' => !empty($latestUserPayroll['bulan']) && !empty($latestUserPayroll['tahun'])
                ? trim((string) $latestUserPayroll['bulan']) . ' ' . trim((string) $latestUserPayroll['tahun'])
                : 'Slip terakhir',
            'reimbursement_total' => 0,
            'reimbursement_label' => 'Total reimbursement',
            'cash_advance_balance' => (int) ($user['saldo_kasbon'] ?? 0),
            'cash_advance_label' => 'Saldo kasbon',
        ];

        $securityMetrics = [
            'checkpoints_total' => 0,
            'patrol_today' => 0,
            'valid_today' => 0,
            'outside_radius_today' => 0,
            'last_checkpoint' => '-',
            'last_scan_time' => '-',
            'assignment_total' => 0,
            'incident_notes' => 0,
        ];

        $doctorMetrics = [
            'practice_label' => trim((string) ($todayAttendance['nama_shift'] ?? '')) ?: 'Belum ada jadwal',
            'practice_hours' => (trim((string) ($todayAttendance['shift_masuk'] ?? '')) !== '' && trim((string) ($todayAttendance['shift_keluar'] ?? '')) !== '') ? (trim((string) ($todayAttendance['shift_masuk'] ?? '')) . ' - ' . trim((string) ($todayAttendance['shift_keluar'] ?? ''))) : '--:--',
            'clinic_today' => 0,
            'visit_today' => 0,
            'rounds_today' => 0,
            'meeting_today' => 0,
            'reimbursement_total' => 0,
            'payroll_amount' => (int) ($latestUserPayroll['grand_total'] ?? 0),
            'payroll_label' => !empty($latestUserPayroll['bulan']) && !empty($latestUserPayroll['tahun'])
                ? trim((string) $latestUserPayroll['bulan']) . ' ' . trim((string) $latestUserPayroll['tahun'])
                : 'Slip terakhir',
        ];

        if (Database::tableExists('reimbursement_entries')) {
            $reimbursementSql = 'SELECT COALESCE(SUM(total_amount), 0) AS total FROM reimbursement_entries WHERE 1 = 1';
            $reimbursementParams = [];
            if (Database::columnExists('reimbursement_entries', 'employee_id')) {
                $reimbursementSql .= ' AND employee_id = :employee_id';
                $reimbursementParams['employee_id'] = $userId;
            } elseif (Database::columnExists('reimbursement_entries', 'employee_name')) {
                $reimbursementSql .= ' AND employee_name = :employee_name';
                $reimbursementParams['employee_name'] = (string) ($user['name'] ?? '');
            }
            $reimbursementRow = Database::fetch($reimbursementSql, $reimbursementParams);
            $nurseMetrics['reimbursement_total'] = (int) ($reimbursementRow['total'] ?? 0);
        }

        $doctorMetrics['reimbursement_total'] = $nurseMetrics['reimbursement_total'];

        $attendanceAnalytics = $this->attendanceAnalytics();
        $overtimeAnalytics = $this->overtimeAnalytics();
        $visitAnalytics = $this->visitAnalytics();
        $faceAnalytics = $this->faceVerificationAnalytics();

        if (Database::tableExists('cash_advance_entries')) {
            $cashAdvanceSql = 'SELECT COALESCE(SUM(amount), 0) AS total FROM cash_advance_entries WHERE 1 = 1';
            $cashAdvanceParams = [];
            if (Database::columnExists('cash_advance_entries', 'employee_id')) {
                $cashAdvanceSql .= ' AND employee_id = :employee_id';
                $cashAdvanceParams['employee_id'] = $userId;
            } elseif (Database::columnExists('cash_advance_entries', 'employee_name')) {
                $cashAdvanceSql .= ' AND employee_name = :employee_name';
                $cashAdvanceParams['employee_name'] = (string) ($user['name'] ?? '');
            }
            $cashAdvanceSql .= " AND (status IS NULL OR status = '' OR status NOT IN ('selesai', 'paid', 'lunas'))";
            $cashAdvanceRow = Database::fetch($cashAdvanceSql, $cashAdvanceParams);
            $nurseMetrics['cash_advance_balance'] = max($nurseMetrics['cash_advance_balance'], (int) ($cashAdvanceRow['total'] ?? 0));
        }

        if (Database::tableExists('patrol_checkpoints')) {
            $securityMetrics['checkpoints_total'] = $this->safeCount('patrol_checkpoints', "LOWER(COALESCE(status, 'aktif')) = 'aktif'");
        }
        if (Database::tableExists('activity_logs')) {
            $securityMetrics['patrol_today'] = $this->safeCount('activity_logs', 'activity_type = :type AND tanggal = :tanggal AND user_id = :user_id', [
                'type' => 'patrol',
                'tanggal' => $today,
                'user_id' => $userId,
            ]);
            $securityMetrics['valid_today'] = $this->safeCount('activity_logs', 'activity_type = :type AND tanggal = :tanggal AND user_id = :user_id AND LOWER(COALESCE(status, "")) = "valid"', [
                'type' => 'patrol',
                'tanggal' => $today,
                'user_id' => $userId,
            ]);
            $securityMetrics['outside_radius_today'] = $this->safeCount('activity_logs', 'activity_type = :type AND tanggal = :tanggal AND user_id = :user_id AND LOWER(COALESCE(status, "")) = "diluar-radius"', [
                'type' => 'patrol',
                'tanggal' => $today,
                'user_id' => $userId,
            ]);
            $securityMetrics['incident_notes'] = $this->safeCount('activity_logs', 'activity_type = :type AND tanggal = :tanggal AND user_id = :user_id AND notes IS NOT NULL AND TRIM(notes) <> ""', [
                'type' => 'patrol',
                'tanggal' => $today,
                'user_id' => $userId,
            ]);
            $lastPatrol = Database::fetch('SELECT patrol_code, jam FROM activity_logs WHERE activity_type = :type AND tanggal = :tanggal AND user_id = :user_id ORDER BY id DESC LIMIT 1', [
                'type' => 'patrol',
                'tanggal' => $today,
                'user_id' => $userId,
            ]);
            if ($lastPatrol) {
                $securityMetrics['last_checkpoint'] = trim((string) ($lastPatrol['patrol_code'] ?? '')) !== '' ? (string) $lastPatrol['patrol_code'] : '-';
                $securityMetrics['last_scan_time'] = trim((string) ($lastPatrol['jam'] ?? '')) !== '' ? (string) $lastPatrol['jam'] : '-';
            }
        }
        if (Database::tableExists('module_entries')) {
            $securityMetrics['assignment_total'] = $this->safeCount('module_entries', "module_slug = 'assignments'");
        }


        if (Database::tableExists('module_entries')) {
            $doctorMetrics['clinic_today'] = $this->safeCount('module_entries', "module_slug = 'meetings' AND tanggal = :tanggal", ['tanggal' => $today]);
            $doctorMetrics['visit_today'] = $this->safeCount('module_entries', "module_slug = 'doctor-visits' AND tanggal = :tanggal", ['tanggal' => $today]);
            $doctorMetrics['rounds_today'] = $this->safeCount('module_entries', "module_slug = 'visits' AND tanggal = :tanggal", ['tanggal' => $today]);
            $doctorMetrics['meeting_today'] = $this->safeCount('module_entries', "module_slug = 'meetings' AND tanggal = :tanggal", ['tanggal' => $today]);
        }

        $dashboardView = 'dashboard/role';
        $quickActions = $staffQuickActions;
        $title = 'Dashboard Role';

        if ($isAdmin) {
            $dashboardView = 'dashboard/admin';
            $quickActions = $adminQuickActions;
            $title = 'Dashboard Admin';
        } elseif ($isHr) {
            $dashboardView = 'dashboard/hr';
            $quickActions = $hrQuickActions;
            $title = 'Dashboard HR';
        } elseif ($roleSlug === 'perawat') {
            $dashboardView = 'dashboard/nurse';
            $title = 'Dashboard Perawat';
        } elseif ($roleSlug === 'dokter') {
            $dashboardView = 'dashboard/doctor';
            $title = 'Dashboard Dokter';
        } elseif ($roleSlug === 'security') {
            $dashboardView = 'dashboard/security';
            $title = 'Dashboard Security';
        }

        $this->view($dashboardView, [
            'title' => $title,
            'summary' => $summary,
            'recentAttendance' => $recentAttendance,
            'todayAttendance' => $todayAttendance,
            'officeName' => $officeName,
            'officeRadius' => $officeRadius,
            'canQuickAttendance' => Auth::hasRole(['dokter', 'perawat', 'hr', 'hrd', 'security']) || $isAdmin,
            'userName' => $user['name'] ?? 'Administrator',
            'attendanceTrend' => $attendanceTrend,
            'divisionStats' => $divisionStats,
            'pendingApprovals' => $pendingApprovals,
            'upcomingActivities' => $upcomingActivities,
            'lowStockItems' => $lowStockItems,
            'latestPayroll' => $latestPayroll,
            'payrollEstimate' => $payrollEstimate,
            'quickActions' => $quickActions,
            'moduleShortcuts' => $moduleShortcuts,
            'approvalModules' => $approvalModules,
            'monthLabel' => date('F Y'),
            'roleSlug' => $roleSlug,
            'nurseMetrics' => $nurseMetrics,
            'securityMetrics' => $securityMetrics,
            'doctorMetrics' => $doctorMetrics,
            'attendanceAnalytics' => $attendanceAnalytics,
            'overtimeAnalytics' => $overtimeAnalytics,
            'visitAnalytics' => $visitAnalytics,
            'faceAnalytics' => $faceAnalytics,
        ]);
    }
}
