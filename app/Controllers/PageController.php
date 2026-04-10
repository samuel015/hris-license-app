<?php
class PageController extends Controller
{
    private function ensureModuleTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS module_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                module_slug VARCHAR(100) NOT NULL,
                judul VARCHAR(255) NOT NULL,
                kategori VARCHAR(255) NULL,
                status VARCHAR(50) NULL,
                tanggal DATE NULL,
                keterangan TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS module_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            module_slug VARCHAR(100) NOT NULL,
            judul VARCHAR(255) NOT NULL,
            kategori VARCHAR(255) NULL,
            status VARCHAR(50) NULL,
            tanggal DATE NULL,
            keterangan TEXT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_module_entries_slug (module_slug),
            KEY idx_module_entries_tanggal (tanggal)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function modulePage($title, $eyebrow, $description, $entryLabel, $headers, $highlights = [], $options = [])
    {
        $defaults = [
            'title' => $title,
            'eyebrow' => $eyebrow,
            'description' => $description,
            'manageable' => true,
            'entry_label' => $entryLabel,
            'entry_headers' => $headers,
            'highlights' => $highlights,
            'primary_action' => 'Tambah ' . $entryLabel,
            'statuses' => ['aktif', 'review', 'draft', 'arsip'],
            'tips' => [
                'Gunakan nama data yang singkat, jelas, dan mudah dicari.',
                'Pilih status sesuai progres agar tim cepat memahami kondisinya.',
                'Isi catatan seperlunya supaya halaman tetap rapi dan mudah dipakai.',
            ],
            'quick_categories' => [],
            'search_placeholder' => 'Cari ' . strtolower($entryLabel) . ', kategori, status, atau keterangan...',
            'empty_message' => 'Belum ada data untuk modul ini.',
            'empty_hint' => 'Tambahkan data pertama supaya modul mulai bisa dipakai.',
            'form_labels' => [
                'judul' => 'Judul / Nama',
                'kategori' => 'Kategori',
                'status' => 'Status',
                'tanggal' => 'Tanggal',
                'keterangan' => 'Keterangan',
            ],
            'form_placeholders' => [
                'judul' => 'Masukkan nama data',
                'kategori' => 'Contoh: operasional, HR, finance',
                'keterangan' => 'Tulis catatan singkat yang membantu pengguna lain memahami data ini.',
            ],
            'form_help' => [
                'judul' => 'Gunakan nama yang mudah dicari oleh user.',
                'kategori' => 'Kategori membantu data lebih cepat difilter.',
                'keterangan' => 'Tuliskan informasi penting saja agar tampilan tetap ringkas.',
            ],
        ];

        return array_replace_recursive($defaults, $options);
    }

    private function pages()
    {
        RoleManager::ensureSchema();
        $user = $_SESSION['user'] ?? [];
        $name = $user['name'] ?? 'User';
        $role = $user['role_name'] ?? ucfirst((string) ($user['is_admin'] ?? 'user'));

        return [
            'notifications' => $this->modulePage('Notifications', 'Info HR', 'Pusat pengumuman dan notifikasi internal.', 'Notifikasi', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['baru', 'aktif', 'dibaca', 'arsip'],
                'quick_categories' => ['HR', 'Pengumuman', 'Reminder', 'Sistem'],
                'tips' => ['Buat judul singkat agar notifikasi mudah dipindai.', 'Gunakan kategori agar user cepat membedakan jenis info.', 'Arsipkan notifikasi lama supaya halaman tetap bersih.'],
            ]),
            'profile' => [
                'title' => 'My Profile',
                'eyebrow' => 'Akun Pengguna',
                'description' => 'Informasi akun yang sedang login.',
                'manageable' => false,
                'stats' => [
                    ['label' => 'Nama', 'value' => $name],
                    ['label' => 'Role', 'value' => $role],
                    ['label' => 'Status', 'value' => 'Aktif'],
                    ['label' => 'Akses', 'value' => date('d M Y')],
                ],
                'table' => [
                    'headers' => ['Field', 'Nilai'],
                    'rows' => [
                        ['Nama', $name],
                        ['Role', $role],
                        ['Tanggal Login', date('Y-m-d H:i')],
                    ],
                ],
            ],
            'roles' => $this->modulePage('Role', 'Hak Akses', 'Kelola role dan hak akses aplikasi.', 'Role', ['Nama Role', 'Slug', 'Status', 'Halaman', 'Keterangan'], [], [
                'statuses' => ['aktif', 'nonaktif'],
                'form_labels' => [
                    'judul' => 'Nama Role',
                    'kategori' => 'Slug / Kategori',
                    'status' => 'Status Role',
                    'tanggal' => 'Tanggal',
                    'keterangan' => 'Deskripsi Akses',
                ],
                'form_placeholders' => [
                    'judul' => 'Contoh: Supervisor Operasional',
                    'kategori' => 'Contoh: supervisor-operasional',
                    'keterangan' => 'Jelaskan hak akses utama role ini.',
                ],
                'tips' => ['Gunakan nama role yang mudah dipahami user.', 'Deskripsi role sebaiknya menjelaskan area akses utama.', 'Nonaktifkan role lama daripada menghapusnya jika masih dibutuhkan sebagai referensi.'],
            ]),
            'contracts' => $this->modulePage('Kontrak', 'Kontrak Kerja', 'Kelola kontrak pegawai dan masa berlakunya.', 'Kontrak', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'akan berakhir', 'review', 'selesai'],
                'quick_categories' => ['PKWT', 'PKWTT', 'Perpanjangan', 'Percobaan'],
                'form_labels' => ['judul' => 'Nama Kontrak / Pegawai'],
            ]),
            'employee-exit' => $this->modulePage('Pegawai Keluar', 'Offboarding', 'Data pegawai resign, selesai kontrak, atau keluar.', 'Pegawai Keluar', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['diproses', 'selesai', 'arsip'],
                'quick_categories' => ['Resign', 'Selesai Kontrak', 'PHK', 'Mutasi'],
            ]),
            'divisions' => $this->modulePage('Divisi', 'Struktur Organisasi', 'Master divisi dan penempatan pegawai.', 'Divisi', ['Kode Divisi', 'Nama Divisi', 'Status', 'Dibuat', 'Keterangan'], [], [
                'statuses' => ['aktif', 'nonaktif'],
                'form_labels' => ['judul' => 'Nama Divisi', 'kategori' => 'Kode Divisi'],
                'form_placeholders' => ['judul' => 'Contoh: Human Resources', 'kategori' => 'Contoh: HRD'],
                'quick_categories' => ['HR', 'Finance', 'Operasional', 'Sales'],
            ]),
            'reports' => $this->modulePage('Rekap Data', 'Laporan', 'Halaman rekap dan ringkasan data operasional.', 'Rekap Data', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['draft', 'review', 'publish', 'arsip'],
                'quick_categories' => ['Harian', 'Mingguan', 'Bulanan', 'Tahunan'],
            ]),
            'leave' => $this->modulePage('Cuti', 'Pengajuan Cuti', 'Kelola cuti, izin, dan persetujuan pegawai.', 'Cuti', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['diajukan', 'disetujui', 'ditolak', 'selesai'],
                'quick_categories' => ['Tahunan', 'Sakit', 'Melahirkan', 'Penting'],
                'form_labels' => ['judul' => 'Nama Pegawai / Pengajuan'],
            ]),

            'attendance-check' => $this->modulePage('Absen Masuk/Pulang', 'Absensi', 'Halaman sederhana untuk catatan absen masuk dan pulang.', 'Absen', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['hadir', 'telat', 'izin', 'belum_absen'],
                'quick_categories' => ['Masuk', 'Pulang', 'WFH', 'Manual'],
            ]),
            'attendance-log' => $this->modulePage('Riwayat Absen', 'Absensi', 'Riwayat absensi pegawai dari waktu ke waktu.', 'Riwayat Absen', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['hadir', 'telat', 'izin', 'mangkir'],
                'quick_categories' => ['Harian', 'Mingguan', 'Bulanan'],
            ]),
            'trip-attendance' => $this->modulePage('Absen Dinas', 'Absensi Dinas', 'Catatan absensi saat pegawai bertugas di luar kantor.', 'Absen Dinas', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['diajukan', 'disetujui', 'selesai', 'ditolak'],
                'quick_categories' => ['Luar Kota', 'Dalam Kota', 'Kunjungan', 'Meeting'],
            ]),
            'trip-data' => $this->modulePage('Data Dinas', 'Dinas', 'Daftar kegiatan dan perjalanan dinas pegawai.', 'Data Dinas', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['direncanakan', 'berjalan', 'selesai', 'arsip'],
                'quick_categories' => ['Visit', 'Meeting', 'Training', 'Survey'],
            ]),

            'overtime-request' => $this->modulePage('Lembur', 'Overtime', 'Pengajuan lembur pegawai.', 'Lembur', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['diajukan', 'disetujui', 'dibayar', 'ditolak'],
                'quick_categories' => ['Weekday', 'Weekend', 'Libur Nasional'],
            ]),
            'overtime-data' => $this->modulePage('Data Lembur', 'Overtime', 'Rekap data lembur yang sudah diajukan.', 'Data Lembur', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['draft', 'review', 'final', 'arsip'],
                'quick_categories' => ['Bulanan', 'Per Divisi', 'Per Pegawai'],
            ]),

            'doctor-visits' => $this->modulePage('Visit Dokter', 'Visit', 'Catatan visit dokter.', 'Visit Dokter', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['dijadwalkan', 'berjalan', 'selesai', 'batal'],
                'quick_categories' => ['RS', 'Klinik', 'Apotek', 'Dokter'],
            ]),
            'visits' => $this->modulePage('Kunjungan', 'Visit', 'Data kunjungan lapangan atau kunjungan kerja.', 'Kunjungan', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['dijadwalkan', 'berjalan', 'selesai', 'batal'],
                'quick_categories' => ['Sales', 'Operasional', 'Audit', 'Partner'],
            ]),
            'assignments' => $this->modulePage('Penugasan', 'Tugas', 'Pembagian tugas dan penugasan pegawai.', 'Penugasan', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['baru', 'berjalan', 'selesai', 'tertunda'],
                'quick_categories' => ['Harian', 'Mingguan', 'Proyek', 'Urgent'],
            ]),
            'meetings' => $this->modulePage('Rapat', 'Meeting', 'Jadwal dan hasil rapat.', 'Rapat', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['dijadwalkan', 'berjalan', 'selesai', 'batal'],
                'quick_categories' => ['Internal', 'Eksternal', 'Review', 'Koordinasi'],
            ]),
            'performance-types' => $this->modulePage('Jenis Kinerja', 'Kinerja', 'Master jenis penilaian kinerja.', 'Jenis Kinerja', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'review', 'arsip'],
                'quick_categories' => ['Individu', 'Tim', 'Bulanan', 'Tahunan'],
            ]),
            'performance-reports' => $this->modulePage('Laporan Kinerja', 'Kinerja', 'Laporan hasil penilaian kinerja.', 'Laporan Kinerja', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['draft', 'review', 'publish', 'arsip'],
                'quick_categories' => ['Bulanan', 'Triwulan', 'Tahunan'],
            ]),
            'performance' => $this->modulePage('Kinerja Pegawai', 'Kinerja', 'Data penilaian kinerja pegawai.', 'Kinerja Pegawai', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'review', 'selesai'],
                'quick_categories' => ['KPI', 'Target', 'Evaluasi'],
            ]),
            'work-reports' => $this->modulePage('Laporan Kerja', 'Kerja', 'Ringkasan laporan kerja harian atau periodik.', 'Laporan Kerja', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['draft', 'review', 'publish', 'arsip'],
                'quick_categories' => ['Harian', 'Mingguan', 'Bulanan'],
            ]),

            'tax' => $this->modulePage('Pajak', 'Keuangan', 'Data pajak pegawai dan komponen pajak.', 'Pajak', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'review', 'final'],
                'quick_categories' => ['PPh21', 'NPWP', 'PTKP'],
            ]),
            'cash-advance' => $this->modulePage('Kasbon', 'Keuangan', 'Pengajuan dan pencatatan kasbon pegawai.', 'Kasbon', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['diajukan', 'disetujui', 'lunas', 'ditolak'],
                'quick_categories' => ['Operasional', 'Perjalanan', 'Mendadak'],
            ]),
            'reimbursements' => $this->modulePage('Reimbursement', 'Keuangan', 'Penggantian biaya operasional pegawai.', 'Reimbursement', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['diajukan', 'verifikasi', 'dibayar', 'ditolak'],
                'quick_categories' => ['Transport', 'Makan', 'ATK', 'Perjalanan'],
            ]),
            'reimbursement-categories' => $this->modulePage('Kategori Reimbursement', 'Keuangan', 'Master kategori reimbursement.', 'Kategori Reimbursement', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'nonaktif'],
                'quick_categories' => ['Transport', 'Makan', 'Hotel', 'Lainnya'],
            ]),
            'finance-requests' => $this->modulePage('Pengajuan Keuangan', 'Keuangan', 'Form dan daftar pengajuan keuangan.', 'Pengajuan Keuangan', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['diajukan', 'review', 'disetujui', 'ditolak'],
                'quick_categories' => ['Budget', 'Pembelian', 'Kasbon', 'Reimburse'],
            ]),
            'tax-status' => $this->modulePage('Status Pajak', 'Keuangan', 'Status pajak untuk pegawai dan payroll.', 'Status Pajak', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'review', 'arsip'],
                'quick_categories' => ['TK0', 'K0', 'K1', 'K2'],
            ]),
            'performance-target' => $this->modulePage('Target Kinerja', 'Target', 'Target kerja pegawai atau tim.', 'Target Kinerja', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['baru', 'berjalan', 'tercapai', 'tertunda'],
                'quick_categories' => ['Bulanan', 'Triwulan', 'Tahunan'],
            ]),
            'target-detail' => $this->modulePage('Detail Target', 'Target', 'Rincian target yang sedang berjalan.', 'Detail Target', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'on-track', 'risk', 'selesai'],
                'quick_categories' => ['Output', 'Timeline', 'PIC'],
            ]),

            'documents' => $this->modulePage('Dokumen Pegawai', 'Dokumen', 'Arsip dokumen pegawai.', 'Dokumen Pegawai', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['aktif', 'review', 'arsip'],
                'quick_categories' => ['KTP', 'Kontrak', 'Ijazah', 'NPWP'],
            ]),
            'social-media' => $this->modulePage('Manajemen Sosial Media', 'Media Sosial', 'Kelola konten dan aktivitas media sosial.', 'Sosial Media', ['Judul', 'Kategori', 'Status', 'Tanggal', 'Keterangan'], [], [
                'statuses' => ['draft', 'review', 'publish', 'arsip'],
                'quick_categories' => ['Instagram', 'TikTok', 'Facebook', 'Campaign'],
            ]),
        ];
    }

    private function manageableSlugs()
    {
        $pages = $this->pages();
        $slugs = [];
        foreach ($pages as $slug => $page) {
            if (!empty($page['manageable'])) {
                $slugs[] = $slug;
            }
        }
        return $slugs;
    }

    private function getPage($slug)
    {
        $pages = $this->pages();
        return $pages[$slug] ?? null;
    }

    private function getEntries($slug)
    {
        if ($slug === 'roles') {
            return RoleManager::getRoles();
        }

        if ($slug === 'divisions' && Database::tableExists('divisions')) {
            return Database::fetchAll('SELECT * FROM divisions ORDER BY id ASC');
        }

        if ($slug === 'documents' && Database::tableExists('document_files')) {
            return Database::fetchAll('SELECT * FROM document_files ORDER BY id DESC');
        }

        $this->ensureModuleTable();
        return Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal DESC, id DESC', ['slug' => $slug]);
    }

    private function countStatuses($entries, $statuses)
    {
        $result = [];
        foreach ($statuses as $status) {
            $result[] = [
                'label' => ucfirst(str_replace('_', ' ', (string) $status)),
                'value' => (string) count(array_filter($entries, function ($row) use ($status) {
                    return strtolower((string) ($row['status'] ?? '')) === strtolower((string) $status);
                })),
            ];
        }
        return $result;
    }

    private function reportsDateDefaults()
    {
        return [
            'start' => '2026-02-28',
            'end' => '2026-03-19',
        ];
    }

    private function buildReportsOverview($startDate, $endDate)
    {
        $summary = [
            'hadir' => 0,
            'check_out' => 0,
            'pengajuan' => 0,
            'rows' => 0,
        ];

        if (!Database::tableExists('mapping_shifts')) {
            return $summary;
        }

        $params = [
            'start' => $startDate,
            'end' => $endDate,
        ];

        if (Database::isSqlite()) {
            $sql = "SELECT
                COUNT(*) AS total_rows,
                SUM(CASE WHEN jam_absen IS NOT NULL AND jam_absen != '' THEN 1 ELSE 0 END) AS hadir,
                SUM(CASE WHEN jam_pulang IS NOT NULL AND jam_pulang != '' THEN 1 ELSE 0 END) AS check_out,
                SUM(CASE WHEN status_pengajuan IS NOT NULL AND status_pengajuan != '' THEN 1 ELSE 0 END) AS pengajuan
                FROM mapping_shifts
                WHERE tanggal BETWEEN :start AND :end";
        } else {
            $sql = "SELECT
                COUNT(*) AS total_rows,
                SUM(CASE WHEN jam_absen IS NOT NULL AND jam_absen != '' THEN 1 ELSE 0 END) AS hadir,
                SUM(CASE WHEN jam_pulang IS NOT NULL AND jam_pulang != '' THEN 1 ELSE 0 END) AS check_out,
                SUM(CASE WHEN status_pengajuan IS NOT NULL AND status_pengajuan != '' THEN 1 ELSE 0 END) AS pengajuan
                FROM mapping_shifts
                WHERE tanggal BETWEEN :start AND :end";
        }

        $row = Database::fetch($sql, $params) ?: [];
        return [
            'hadir' => (int) ($row['hadir'] ?? 0),
            'check_out' => (int) ($row['check_out'] ?? 0),
            'pengajuan' => (int) ($row['pengajuan'] ?? 0),
            'rows' => (int) ($row['total_rows'] ?? 0),
        ];
    }

    private function exportReportsCsv($startDate, $endDate, $overview)
    {

        $exportRows = [
            ['Tanggal Mulai', $startDate],
            ['Tanggal Akhir', $endDate],
            ['Total Baris', (string) ($overview['rows'] ?? 0)],
            ['Check-in Tercatat', (string) ($overview['hadir'] ?? 0)],
            ['Check-out Tercatat', (string) ($overview['check_out'] ?? 0)],
            ['Pengajuan / Catatan', (string) ($overview['pengajuan'] ?? 0)],
        ];

        ExportHelper::downloadExcel(
            'rekap-absensi-' . ($startDate ?: date('Y-m-d')) . '-sampai-' . ($endDate ?: date('Y-m-d')) . '.xlsx',
            'Rekap Absensi',
            ['Label', 'Nilai'],
            $exportRows,
            ['empty_message' => 'Belum ada ringkasan rekap absensi untuk diexport.']
        );
}

    private function tripDataDateDefaults()
    {
        return [
            'start' => date('Y-m-01'),
            'end' => date('Y-m-d'),
        ];
    }

    private function attendanceLogDateDefaults()
    {
        return [
            'start' => date('Y-m-01'),
            'end' => date('Y-m-d'),
        ];
    }

    private function attendanceLogLocations()
    {
        if (!Database::tableExists('lokasis')) {
            return [];
        }

        return Database::fetchAll('SELECT id, nama_lokasi FROM lokasis ORDER BY nama_lokasi ASC');
    }

    private function attendanceLogRows($startDate = '', $endDate = '', $search = '', $locationId = 0)
    {
        if (!Database::tableExists('mapping_shifts')) {
            return [];
        }

        $sql = 'SELECT m.*,
                       u.name AS employee_name,
                       u.foto_karyawan AS employee_photo,
                       r.nama_role AS role_name,
                       s.nama_shift,
                       s.jam_masuk AS shift_masuk,
                       s.jam_keluar AS shift_keluar,
                       l.nama_lokasi AS default_location_name
                FROM mapping_shifts m
                LEFT JOIN users u ON u.id = m.user_id
                LEFT JOIN roles r ON r.id = u.role_id
                LEFT JOIN shifts s ON s.id = m.shift_id
                LEFT JOIN lokasis l ON l.id = u.lokasi_id
                WHERE 1 = 1';

        $params = [];
        if ($locationId > 0) {
            $sql .= ' AND u.lokasi_id = :location_id';
            $params['location_id'] = $locationId;
        }
        if ($search !== '') {
            $sql .= ' AND (u.name LIKE :search OR COALESCE(s.nama_shift, "") LIKE :search OR COALESCE(r.nama_role, "") LIKE :search OR COALESCE(l.nama_lokasi, "") LIKE :search OR COALESCE(m.keterangan_masuk, "") LIKE :search OR COALESCE(m.keterangan_pulang, "") LIKE :search OR COALESCE(m.status_absen, "") LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        if ($startDate !== '') {
            $sql .= ' AND m.tanggal >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND m.tanggal <= :end_date';
            $params['end_date'] = $endDate;
        }
        if (!Auth::isAdmin()) {
            $sql .= ' AND m.user_id = :session_user_id';
            $params['session_user_id'] = (int) ($_SESSION['user']['id'] ?? 0);
        }

        $sql .= ' ORDER BY m.tanggal DESC, m.id DESC';
        $rows = Database::fetchAll($sql, $params);
        if (Database::tableExists('overtime_entries')) {
            $keys = [];
            foreach ($rows as $row) {
                $keys[] = ((int) ($row['user_id'] ?? 0)) . '|' . (string) ($row['tanggal'] ?? '');
            }
            $overtimeRows = Database::fetchAll('SELECT user_id, tanggal FROM overtime_entries');
            $map = [];
            foreach ($overtimeRows as $ot) {
                $map[((int) ($ot['user_id'] ?? 0)) . '|' . (string) ($ot['tanggal'] ?? '')] = true;
            }
            foreach ($rows as &$row) {
                $row['is_overtime'] = !empty($map[((int) ($row['user_id'] ?? 0)) . '|' . (string) ($row['tanggal'] ?? '')]) ? 1 : 0;
            }
            unset($row);
        }
        return $rows;
    }

    private function attendanceLogSummary($entries)
    {
        $summary = [
            'total_days' => 0,
            'check_in' => 0,
            'check_out' => 0,
            'attention' => 0,
        ];

        foreach ($entries as $row) {
            $summary['total_days']++;
            $hasCheckIn = trim((string) ($row['jam_absen'] ?? '')) !== '';
            $hasCheckOut = trim((string) ($row['jam_pulang'] ?? '')) !== '';
            $statusValue = strtolower(trim((string) ($row['status_absen'] ?? '')));
            $needsAttention = !$hasCheckIn || !$hasCheckOut || (int) ($row['telat'] ?? 0) > 0 || (int) ($row['pulang_cepat'] ?? 0) > 0 || in_array($statusValue, ['izin', 'sakit', 'cuti', 'alpha', 'mangkir'], true);

            if ($hasCheckIn) {
                $summary['check_in']++;
            }
            if ($hasCheckOut) {
                $summary['check_out']++;
            }
            if ($needsAttention) {
                $summary['attention']++;
            }
        }

        return $summary;
    }

    private function exportAttendanceLogCsv($entries, $startDate = '', $endDate = '', $search = '', $locationId = 0)
    {

        $exportRows = [];
        foreach ($entries as $index => $row) {
            $exportRows[] = [
                $index + 1,
                trim((string) ($row['employee_name'] ?? '')) ?: '-',
                trim((string) ($row['role_name'] ?? '')) ?: '-',
                trim((string) ($row['nama_shift'] ?? '')) ?: '-',
                trim((string) ($row['tanggal'] ?? '')) ?: '-',
                trim((string) ($row['jam_absen'] ?? '')) ?: '-',
                trim((string) ($row['jam_pulang'] ?? '')) ?: '-',
                (int) ($row['telat'] ?? 0) > 0 ? ((int) $row['telat']) . ' menit' : '-',
                (int) ($row['pulang_cepat'] ?? 0) > 0 ? ((int) $row['pulang_cepat']) . ' menit' : '-',
                trim((string) ($row['default_location_name'] ?? '')) ?: '-',
                trim((string) ($row['status_absen'] ?? '')) ?: '-',
                trim((string) ($row['keterangan_masuk'] ?? '')) ?: '-',
                trim((string) ($row['keterangan_pulang'] ?? '')) ?: '-',
            ];
        }

        ExportHelper::downloadExcel(
            'riwayat-absen-' . date('Ymd-His') . '.xlsx',
            'Riwayat Absensi',
            ['No', 'Nama Pegawai', 'Role', 'Shift', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Telat', 'Pulang Cepat', 'Lokasi', 'Status Absen', 'Keterangan Masuk', 'Keterangan Pulang'],
            $exportRows,
            [
                'meta' => [
                    'Tanggal Mulai' => $startDate !== '' ? $startDate : '-',
                    'Tanggal Akhir' => $endDate !== '' ? $endDate : '-',
                    'Pencarian' => $search !== '' ? $search : 'Semua Data',
                    'Filter Lokasi' => $locationId > 0 ? (string) $locationId : 'Semua Lokasi',
                ],
                'empty_message' => 'Belum ada riwayat absensi untuk filter yang dipilih.',
            ]
        );
}

    private function tripAttendanceRows($search = '', $status = '', $selectedDate = '')
    {
        $this->ensureModuleTable();

        $sql = 'SELECT * FROM module_entries WHERE module_slug = :slug';
        $params = ['slug' => 'trip-attendance'];

        if ($search !== '') {
            $sql .= ' AND (judul LIKE :search OR COALESCE(kategori, "") LIKE :search OR COALESCE(keterangan, "") LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        if ($status !== '') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }
        if ($selectedDate !== '') {
            $sql .= ' AND tanggal = :tanggal';
            $params['tanggal'] = $selectedDate;
        }

        $sql .= ' ORDER BY tanggal DESC, id DESC';
        return Database::fetchAll($sql, $params);
    }

    private function exportTripAttendanceCsv($entries, $search = '', $status = '', $selectedDate = '')
    {

        $exportRows = [];
        foreach ($entries as $index => $row) {
            $timestamp = !empty($row['updated_at']) ? strtotime((string) $row['updated_at']) : (!empty($row['created_at']) ? strtotime((string) $row['created_at']) : false);
            $exportRows[] = [
                $index + 1,
                $row['judul'] ?? '-',
                $row['kategori'] ?? '-',
                ucfirst(str_replace('_', ' ', (string) ($row['status'] ?? '-'))),
                $row['tanggal'] ?? '-',
                $timestamp ? date('H:i', $timestamp) : '-',
                $row['keterangan'] ?? '-',
            ];
        }

        ExportHelper::downloadExcel(
            'absen-dinas-' . date('Ymd-His') . '.xlsx',
            'Data Absen Dinas',
            ['No', 'Nama Pegawai / Tugas', 'Lokasi / Tujuan', 'Status', 'Tanggal', 'Jam Input', 'Keterangan'],
            $exportRows,
            [
                'meta' => [
                    'Pencarian' => $search !== '' ? $search : 'Semua Data',
                    'Status' => $status !== '' ? $status : 'Semua Status',
                    'Tanggal' => $selectedDate !== '' ? $selectedDate : 'Semua Tanggal',
                ],
                'empty_message' => 'Belum ada data absen dinas untuk filter yang dipilih.',
            ]
        );
}

    private function tripDataLocations()
    {
        if (!Database::tableExists('lokasis')) {
            return [];
        }

        return Database::fetchAll('SELECT id, nama_lokasi FROM lokasis ORDER BY nama_lokasi ASC');
    }

    private function tripDataEmployees()
    {
        if (!Database::tableExists('users')) {
            return [];
        }

        return Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
    }

    private function tripDataRows($employeeId = 0, $startDate = '', $endDate = '', $search = '', $locationId = 0)
    {
        if (!Database::tableExists('mapping_shifts')) {
            return [];
        }

        $sql = 'SELECT m.*,
                       u.name AS employee_name,
                       u.foto_karyawan AS employee_photo,
                       r.nama_role AS role_name,
                       s.nama_shift,
                       s.jam_masuk AS shift_masuk,
                       s.jam_keluar AS shift_keluar,
                       l.nama_lokasi AS default_location_name
                FROM mapping_shifts m
                LEFT JOIN users u ON u.id = m.user_id
                LEFT JOIN roles r ON r.id = u.role_id
                LEFT JOIN shifts s ON s.id = m.shift_id
                LEFT JOIN lokasis l ON l.id = u.lokasi_id
                WHERE 1 = 1';

        $params = [];
        if ($employeeId > 0) {
            $sql .= ' AND m.user_id = :employee_id';
            $params['employee_id'] = $employeeId;
        }
        if ($locationId > 0) {
            $sql .= ' AND u.lokasi_id = :location_id';
            $params['location_id'] = $locationId;
        }
        if ($search !== '') {
            $sql .= ' AND (u.name LIKE :search OR COALESCE(r.nama_role, "") LIKE :search OR COALESCE(l.nama_lokasi, "") LIKE :search OR COALESCE(m.keterangan_masuk, "") LIKE :search OR COALESCE(m.keterangan_pulang, "") LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        if ($startDate !== '') {
            $sql .= ' AND m.tanggal >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND m.tanggal <= :end_date';
            $params['end_date'] = $endDate;
        }
        if (!Auth::isAdmin()) {
            $sql .= ' AND m.user_id = :session_user_id';
            $params['session_user_id'] = (int) ($_SESSION['user']['id'] ?? 0);
        }

        $sql .= ' ORDER BY m.tanggal DESC, m.id DESC';
        return Database::fetchAll($sql, $params);
    }

    private function tripTimeLabel($value, $fallback = 'BELUM ABSEN')
    {
        $value = trim((string) $value);
        if ($value === '') {
            return $fallback;
        }

        if (preg_match('/^\d{2}:\d{2}/', $value, $matches)) {
            return $matches[0];
        }

        return $value;
    }

    private function tripDeltaLabel($timeValue, $deltaValue, $fallback = 'BELUM ABSEN', $normalText = 'TEPAT WAKTU')
    {
        if (trim((string) $timeValue) === '') {
            return $fallback;
        }

        $minutes = (int) $deltaValue;
        if ($minutes > 0) {
            return $minutes . ' MENIT';
        }

        return $normalText;
    }

    private function tripLocationLabel($distanceValue, $latitudeValue, $longitudeValue, $fallback = 'BELUM ABSEN')
    {
        $latitudeValue = trim((string) $latitudeValue);
        $longitudeValue = trim((string) $longitudeValue);
        $distanceValue = trim((string) $distanceValue);

        if ($distanceValue !== '' && is_numeric($distanceValue)) {
            $distance = (float) $distanceValue;
            return $distance <= 0 ? 'TEPAT TITIK' : round($distance) . ' M DARI TITIK';
        }

        if ($latitudeValue !== '' && $longitudeValue !== '') {
            return 'GPS TEREKAM';
        }

        return $fallback;
    }

    private function tripDataSummary($rows)
    {
        $summary = [
            'rows' => count($rows),
            'checkin' => 0,
            'checkout' => 0,
            'late' => 0,
            'early' => 0,
            'missing' => 0,
        ];

        foreach ($rows as $row) {
            $hasCheckin = trim((string) ($row['jam_absen'] ?? '')) !== '';
            $hasCheckout = trim((string) ($row['jam_pulang'] ?? '')) !== '';

            if ($hasCheckin) {
                $summary['checkin']++;
            }
            if ($hasCheckout) {
                $summary['checkout']++;
            }
            if ($hasCheckin && (int) ($row['telat'] ?? 0) > 0) {
                $summary['late']++;
            }
            if ($hasCheckout && (int) ($row['pulang_cepat'] ?? 0) > 0) {
                $summary['early']++;
            }
            if (!$hasCheckin || !$hasCheckout) {
                $summary['missing']++;
            }
        }

        return $summary;
    }

    private function exportTripDataCsv($rows, $startDate, $endDate, $employeeId = 0)
    {

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $shiftLabel = trim((string) ($row['nama_shift'] ?? '')) !== ''
                ? trim((string) $row['nama_shift']) . ' (' . ($row['shift_masuk'] ?? '--:--') . ' - ' . ($row['shift_keluar'] ?? '--:--') . ')'
                : '-';

            $exportRows[] = [
                (string) ($index + 1),
                (string) ($row['employee_name'] ?? '-'),
                $shiftLabel,
                (string) ($row['tanggal'] ?? '-'),
                $this->tripTimeLabel($row['jam_absen'] ?? '', 'BELUM ABSEN'),
                $this->tripDeltaLabel($row['jam_absen'] ?? '', $row['telat'] ?? '', 'BELUM ABSEN', 'TEPAT WAKTU'),
                $this->tripLocationLabel($row['jarak_masuk'] ?? '', $row['lat_absen'] ?? '', $row['long_absen'] ?? '', 'BELUM ABSEN'),
                trim((string) ($row['foto_jam_absen'] ?? '')) !== '' ? 'ADA FOTO' : 'BELUM ABSEN',
                $this->tripTimeLabel($row['jam_pulang'] ?? '', 'BELUM PULANG'),
                $this->tripDeltaLabel($row['jam_pulang'] ?? '', $row['pulang_cepat'] ?? '', 'BELUM PULANG', 'TEPAT WAKTU'),
                $this->tripLocationLabel($row['jarak_pulang'] ?? '', $row['lat_pulang'] ?? '', $row['long_pulang'] ?? '', 'BELUM PULANG'),
                trim((string) ($row['foto_jam_pulang'] ?? '')) !== '' ? 'ADA FOTO' : 'BELUM PULANG',
            ];
        }

        ExportHelper::downloadExcel(
            'data-dinas-' . ($startDate ?: date('Y-m-d')) . '-sampai-' . ($endDate ?: date('Y-m-d')) . '.xlsx',
            'Data Dinas',
            ['No', 'Nama Pegawai', 'Shift', 'Tanggal', 'Jam Masuk', 'Telat', 'Lokasi Masuk', 'Foto Masuk', 'Jam Pulang', 'Pulang Cepat', 'Lokasi Pulang', 'Foto Pulang'],
            $exportRows,
            [
                'meta' => [
                    'Filter Pegawai' => $employeeId > 0 ? (string) $employeeId : 'Semua Pegawai',
                    'Tanggal Mulai' => $startDate,
                    'Tanggal Akhir' => $endDate,
                ],
                'empty_message' => 'Belum ada data dinas untuk filter yang dipilih.',
            ]
        );
}


    
private function ensureLeaveTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS leave_requests (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                manager_id INTEGER NULL,
                leave_type VARCHAR(150) NOT NULL,
                start_date DATE NULL,
                end_date DATE NULL,
                reason TEXT NULL,
                photo_path VARCHAR(255) NULL,
                status VARCHAR(50) NULL,
                manager_status VARCHAR(50) NULL,
                manager_note TEXT NULL,
                manager_action_at DATETIME NULL,
                superadmin_status VARCHAR(50) NULL,
                superadmin_note TEXT NULL,
                superadmin_action_at DATETIME NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS leave_requests (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                user_id BIGINT UNSIGNED NOT NULL,
                manager_id BIGINT UNSIGNED NULL,
                leave_type VARCHAR(150) NOT NULL,
                start_date DATE NULL,
                end_date DATE NULL,
                reason TEXT NULL,
                photo_path VARCHAR(255) NULL,
                status VARCHAR(50) NULL,
                manager_status VARCHAR(50) NULL,
                manager_note TEXT NULL,
                manager_action_at DATETIME NULL,
                superadmin_status VARCHAR(50) NULL,
                superadmin_note TEXT NULL,
                superadmin_action_at DATETIME NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                KEY idx_leave_user (user_id),
                KEY idx_leave_manager (manager_id),
                KEY idx_leave_dates (start_date, end_date),
                KEY idx_leave_status (status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        $extraColumns = [
            'manager_id' => Database::isSqlite() ? 'ALTER TABLE leave_requests ADD COLUMN manager_id INTEGER NULL' : 'ALTER TABLE leave_requests ADD COLUMN manager_id BIGINT NULL AFTER user_id',
            'manager_status' => Database::isSqlite() ? 'ALTER TABLE leave_requests ADD COLUMN manager_status TEXT NULL' : 'ALTER TABLE leave_requests ADD COLUMN manager_status VARCHAR(50) NULL AFTER status',
            'manager_note' => Database::isSqlite() ? 'ALTER TABLE leave_requests ADD COLUMN manager_note TEXT NULL' : 'ALTER TABLE leave_requests ADD COLUMN manager_note TEXT NULL AFTER manager_status',
            'manager_action_at' => Database::isSqlite() ? 'ALTER TABLE leave_requests ADD COLUMN manager_action_at TEXT NULL' : 'ALTER TABLE leave_requests ADD COLUMN manager_action_at DATETIME NULL AFTER manager_note',
            'superadmin_status' => Database::isSqlite() ? 'ALTER TABLE leave_requests ADD COLUMN superadmin_status TEXT NULL' : 'ALTER TABLE leave_requests ADD COLUMN superadmin_status VARCHAR(50) NULL AFTER manager_action_at',
            'superadmin_note' => Database::isSqlite() ? 'ALTER TABLE leave_requests ADD COLUMN superadmin_note TEXT NULL' : 'ALTER TABLE leave_requests ADD COLUMN superadmin_note TEXT NULL AFTER superadmin_status',
            'superadmin_action_at' => Database::isSqlite() ? 'ALTER TABLE leave_requests ADD COLUMN superadmin_action_at TEXT NULL' : 'ALTER TABLE leave_requests ADD COLUMN superadmin_action_at DATETIME NULL AFTER superadmin_note',
        ];
        foreach ($extraColumns as $column => $sql) {
            if (!Database::columnExists('leave_requests', $column)) {
                Database::execute($sql);
            }
        }
    }

    private function leaveTypeOptions()
    {
        return ['Cuti Tahunan', 'Izin Masuk', 'Sakit', 'Cuti Melahirkan', 'Keperluan Penting'];
    }

    private function leaveEmployees()
    {
        if (!Database::tableExists('users')) {
            return [];
        }

        $sql = 'SELECT u.id, u.name, u.lokasi_id, u.manager_id, m.name AS manager_name';
        if (Database::tableExists('lokasis')) {
            $sql .= ', l.nama_lokasi';
        }
        $sql .= ' FROM users u LEFT JOIN users m ON m.id = u.manager_id';
        if (Database::tableExists('lokasis')) {
            $sql .= ' LEFT JOIN lokasis l ON l.id = u.lokasi_id';
        }
        $sql .= ' ORDER BY u.name ASC';
        return Database::fetchAll($sql);
    }

    private function canManageAllLeave()
    {
        return Auth::isAdmin() || Auth::hasRole(['hr', 'hrd']);
    }

    private function leaveRows($employeeId = 0, $startDate = '', $endDate = '')
    {
        $this->ensureLeaveTable();
        $sql = 'SELECT lr.*, u.name AS employee_name, m.name AS manager_name, COALESCE(u.lokasi_id, 0) AS lokasi_id FROM leave_requests lr LEFT JOIN users u ON u.id = lr.user_id LEFT JOIN users m ON m.id = lr.manager_id WHERE 1=1';
        $params = [];
        if ($employeeId > 0) {
            $sql .= ' AND lr.user_id = :user_id';
            $params['user_id'] = $employeeId;
        }
        if ($startDate !== '') {
            $sql .= ' AND lr.start_date >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND lr.end_date <= :end_date';
            $params['end_date'] = $endDate;
        }
        if (!$this->canManageAllLeave()) {
            $sessionUserId = (int) ($_SESSION['user']['id'] ?? 0);
            $sql .= ' AND (lr.user_id = :session_user_id OR lr.manager_id = :session_user_id)';
            $params['session_user_id'] = $sessionUserId;
        }
        $sql .= ' ORDER BY lr.start_date DESC, lr.id DESC';
        return Database::fetchAll($sql, $params);
    }

    private function leavePhotoUrl($path)
    {
        if (!$path) {
            return 'assets/profile-avatar.svg';
        }
        return $path;
    }

    public function leaveForm()
    {
        Auth::requireLogin();

        if ($slug === 'overtime-data') {
            (new OvertimeController())->index();
            return;
        }

        if ($slug === 'overtime-request') {
            (new OvertimeController())->request();
            return;
        }
        $page = $this->getPage('leave');
        $employees = $this->leaveEmployees();
        $selectedUserId = 0;
        $lockEmployee = !$this->canManageAllLeave();
        if ($lockEmployee) {
            $selectedUserId = (int) ($_SESSION['user']['id'] ?? 0);
            $employees = array_values(array_filter($employees, function ($employee) use ($selectedUserId) {
                return (int) ($employee['id'] ?? 0) === $selectedUserId;
            }));
        }
        $this->view('pages/leave_form', [
            'title' => 'Formulir Cuti',
            'page' => $page,
            'employees' => $employees,
            'leaveTypes' => $this->leaveTypeOptions(),
            'selectedUserId' => $selectedUserId,
            'lockEmployee' => $lockEmployee,
        ]);
    }

    public function saveLeave()
    {
        Auth::requireLogin();
        $this->ensureLeaveTable();

        $userId = (int) $this->input('user_id', 0);
        if (!$this->canManageAllLeave()) {
            $userId = (int) ($_SESSION['user']['id'] ?? 0);
        }
        $leaveType = trim((string) $this->input('leave_type', ''));
        $startDate = trim((string) $this->input('start_date', ''));
        $endDate = trim((string) $this->input('end_date', ''));
        $reason = trim((string) $this->input('reason', ''));
        $status = 'pending-manager';

        if ($userId <= 0 || $leaveType === '' || $startDate === '' || $endDate === '') {
            flash('error', 'Pegawai, jenis cuti, tanggal mulai, dan tanggal akhir wajib diisi.');
            redirect('leave/form');
        }

        $photoPath = '';
        if (!empty($_FILES['photo']) && (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ((int) $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo((string) ($_FILES['photo']['name'] ?? ''), PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $dir = public_path('uploads/leave');
                    if (!is_dir($dir)) {
                        mkdir($dir, 0777, true);
                    }
                    $filename = 'leave_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
                    $target = $dir . '/' . $filename;
                    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                        $photoPath = 'uploads/leave/' . $filename;
                    }
                }
            }
        }

        $employeeRow = Database::fetch('SELECT id, manager_id FROM users WHERE id = :id LIMIT 1', ['id' => $userId]) ?: [];
        $managerId = (int) ($employeeRow['manager_id'] ?? 0);
        $managerStatus = $managerId > 0 ? 'pending' : 'approved';
        $superadminStatus = $managerId > 0 ? 'pending' : 'pending';
        if ($managerId <= 0) {
            $status = 'pending-superadmin';
        }
        $now = date('Y-m-d H:i:s');
        Database::execute('INSERT INTO leave_requests (user_id, manager_id, leave_type, start_date, end_date, reason, photo_path, status, manager_status, manager_note, manager_action_at, superadmin_status, superadmin_note, superadmin_action_at, created_at, updated_at) VALUES (:user_id, :manager_id, :leave_type, :start_date, :end_date, :reason, :photo_path, :status, :manager_status, :manager_note, :manager_action_at, :superadmin_status, :superadmin_note, :superadmin_action_at, :created_at, :updated_at)', [
            'user_id' => $userId,
            'manager_id' => $managerId ?: null,
            'leave_type' => $leaveType,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => $reason,
            'photo_path' => $photoPath,
            'status' => $status,
            'manager_status' => $managerStatus,
            'manager_note' => null,
            'manager_action_at' => $managerId > 0 ? null : $now,
            'superadmin_status' => $superadminStatus,
            'superadmin_note' => null,
            'superadmin_action_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        flash('success', 'Pengajuan cuti berhasil disimpan dan dikirim ke manager.');
        redirect('leave');
    }


    private function syncApprovedLeaveToAttendance(array $leave)
    {
        if (!Database::tableExists('mapping_shifts')) {
            return;
        }
        $start = strtotime((string) ($leave['start_date'] ?? ''));
        $end = strtotime((string) ($leave['end_date'] ?? ''));
        if (!$start || !$end || $end < $start) {
            return;
        }
        $current = $start;
        while ($current <= $end) {
            $date = date('Y-m-d', $current);
            $existing = Database::fetch('SELECT id FROM mapping_shifts WHERE user_id = :user_id AND tanggal = :tanggal LIMIT 1', [
                'user_id' => (int) ($leave['user_id'] ?? 0),
                'tanggal' => $date,
            ]);
            $payload = [
                'status_absen' => 'izin',
                'keterangan_masuk' => 'Cuti disetujui: ' . trim((string) ($leave['leave_type'] ?? 'Cuti')),
                'keterangan_pulang' => 'Cuti disetujui: ' . trim((string) ($leave['leave_type'] ?? 'Cuti')),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            if ($existing) {
                Database::execute('UPDATE mapping_shifts SET status_absen = :status_absen, keterangan_masuk = :keterangan_masuk, keterangan_pulang = :keterangan_pulang, updated_at = :updated_at WHERE id = :id', $payload + ['id' => $existing['id']]);
            } else {
                Database::execute('INSERT INTO mapping_shifts (user_id, tanggal, status_absen, keterangan_masuk, keterangan_pulang, created_at, updated_at) VALUES (:user_id, :tanggal, :status_absen, :keterangan_masuk, :keterangan_pulang, :created_at, :updated_at)', [
                    'user_id' => (int) ($leave['user_id'] ?? 0),
                    'tanggal' => $date,
                    'status_absen' => $payload['status_absen'],
                    'keterangan_masuk' => $payload['keterangan_masuk'],
                    'keterangan_pulang' => $payload['keterangan_pulang'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => $payload['updated_at'],
                ]);
            }
            $current = strtotime('+1 day', $current);
        }
    }

    public function leaveAction()
    {
        Auth::requireLogin();
        $this->ensureLeaveTable();
        $id = (int) $this->input('id', 0);
        $decision = trim((string) $this->input('decision', ''));
        $note = trim((string) $this->input('note', ''));
        if ($id <= 0 || !in_array($decision, ['approve', 'reject'], true)) {
            flash('error', 'Aksi cuti tidak valid.');
            redirect('leave');
        }
        $leave = Database::fetch('SELECT * FROM leave_requests WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$leave) {
            flash('error', 'Pengajuan cuti tidak ditemukan.');
            redirect('leave');
        }
        $sessionUserId = (int) ($_SESSION['user']['id'] ?? 0);
        $isManager = $sessionUserId > 0 && $sessionUserId === (int) ($leave['manager_id'] ?? 0);
        $isSuperadmin = Auth::isAdmin();
        $now = date('Y-m-d H:i:s');

        if ($isManager && strtolower((string) ($leave['manager_status'] ?? '')) === 'pending') {
            if ($decision === 'reject') {
                Database::execute('UPDATE leave_requests SET manager_status=:manager_status, manager_note=:manager_note, manager_action_at=:manager_action_at, status=:status, updated_at=:updated_at WHERE id=:id', [
                    'manager_status' => 'rejected',
                    'manager_note' => $note,
                    'manager_action_at' => $now,
                    'status' => 'rejected',
                    'updated_at' => $now,
                    'id' => $id,
                ]);
                flash('success', 'Pengajuan cuti ditolak oleh manager.');
                redirect('leave');
            }
            Database::execute('UPDATE leave_requests SET manager_status=:manager_status, manager_note=:manager_note, manager_action_at=:manager_action_at, status=:status, updated_at=:updated_at WHERE id=:id', [
                'manager_status' => 'approved',
                'manager_note' => $note,
                'manager_action_at' => $now,
                'status' => 'pending-superadmin',
                'updated_at' => $now,
                'id' => $id,
            ]);
            flash('success', 'Pengajuan cuti disetujui manager dan diteruskan ke super admin.');
            redirect('leave');
        }

        if ($isSuperadmin && strtolower((string) ($leave['superadmin_status'] ?? '')) !== 'approved') {
            if ($decision === 'reject') {
                Database::execute('UPDATE leave_requests SET superadmin_status=:superadmin_status, superadmin_note=:superadmin_note, superadmin_action_at=:superadmin_action_at, status=:status, updated_at=:updated_at WHERE id=:id', [
                    'superadmin_status' => 'rejected',
                    'superadmin_note' => $note,
                    'superadmin_action_at' => $now,
                    'status' => 'rejected',
                    'updated_at' => $now,
                    'id' => $id,
                ]);
                flash('success', 'Pengajuan cuti ditolak oleh super admin.');
                redirect('leave');
            }
            Database::execute('UPDATE leave_requests SET superadmin_status=:superadmin_status, superadmin_note=:superadmin_note, superadmin_action_at=:superadmin_action_at, status=:status, updated_at=:updated_at WHERE id=:id', [
                'superadmin_status' => 'approved',
                'superadmin_note' => $note,
                'superadmin_action_at' => $now,
                'status' => 'approved',
                'updated_at' => $now,
                'id' => $id,
            ]);
            $leave['status'] = 'approved';
            $this->syncApprovedLeaveToAttendance($leave);
            flash('success', 'Pengajuan cuti disetujui super admin dan otomatis masuk ke data absensi.');
            redirect('leave');
        }

        flash('error', 'Anda tidak berhak memproses pengajuan ini.');
        redirect('leave');
    }
    public function deleteLeave()
    {
        Auth::requireLogin();
        $this->ensureLeaveTable();
        $id = (int) $this->input('id', 0);
        if ($id > 0) {
            Database::execute('DELETE FROM leave_requests WHERE id = :id', ['id' => $id]);
            flash('success', 'Data cuti berhasil dihapus.');
        }
        redirect('leave');
    }

    private function buildNotificationItems($entries)
    {
        if (empty($entries)) {
            return [
                [
                    'title' => 'Pemberitahuan Sakit',
                    'message' => 'Sakit Anda Telah Diterima Oleh Super Admin',
                    'date_label' => '25 FEB 2026, 09.54',
                    'accent' => 'orange',
                    'badge' => 'time',
                    'unread' => true,
                    'action_label' => 'LIHAT DETAIL',
                ],
                [
                    'title' => 'Pemberitahuan Sakit',
                    'message' => 'Sakit Anda Telah Diterima Oleh Super Admin',
                    'date_label' => '24 FEB 2026, 23.49',
                    'accent' => 'orange',
                    'badge' => 'time',
                    'unread' => true,
                    'action_label' => 'LIHAT DETAIL',
                ],
                [
                    'title' => 'Pemberitahuan Cuti',
                    'message' => 'Cuti Tahunan Anda Sedang Diproses Oleh Super Admin',
                    'date_label' => '23 FEB 2026, 14.20',
                    'accent' => 'purple',
                    'badge' => 'check',
                    'unread' => false,
                    'action_label' => 'LIHAT DETAIL',
                ],
                [
                    'title' => 'Reminder Payroll',
                    'message' => 'Payroll Bulan Februari Sudah Siap Untuk Ditinjau.',
                    'date_label' => '22 FEB 2026, 08.10',
                    'accent' => 'blue',
                    'badge' => 'doc',
                    'unread' => false,
                    'action_label' => 'LIHAT DETAIL',
                ],
                [
                    'title' => 'Pengajuan Reimbursement',
                    'message' => 'Pengajuan reimbursement Anda sedang diverifikasi oleh tim finance.',
                    'date_label' => '21 FEB 2026, 16.05',
                    'accent' => 'green',
                    'badge' => 'check',
                    'unread' => true,
                    'action_label' => 'LIHAT DETAIL',
                ],
            ];
        }

        $colorMap = [
            'sakit' => 'orange',
            'cuti' => 'purple',
            'payroll' => 'blue',
            'reimbursement' => 'green',
            'keuangan' => 'green',
            'hr' => 'purple',
            'pengumuman' => 'blue',
            'reminder' => 'orange',
            'sistem' => 'pink',
            'arsip' => 'pink',
            'ditolak' => 'pink',
        ];

        $items = [];
        foreach ($entries as $index => $row) {
            $status = strtolower((string) ($row['status'] ?? 'baru'));
            $category = trim((string) ($row['kategori'] ?? ''));
            $categoryKey = strtolower($category);
            $timestampSource = $row['updated_at'] ?? $row['created_at'] ?? $row['tanggal'] ?? null;
            $timestamp = $timestampSource ? strtotime((string) $timestampSource) : (time() - ($index * 3600 * 5));
            if (!$timestamp) {
                $timestamp = time() - ($index * 3600 * 5);
            }

            $message = trim((string) ($row['keterangan'] ?? ''));
            if ($message === '') {
                if ($category !== '') {
                    $message = ucfirst($category) . ' Anda Telah Diperbarui Oleh Super Admin';
                } else {
                    $message = 'Aktivitas terbaru Anda telah diperbarui oleh Super Admin';
                }
            }

            $accent = $colorMap[$categoryKey] ?? 'purple';
            if (isset($colorMap[$status])) {
                $accent = $colorMap[$status];
            }

            $badge = 'time';
            if (in_array($status, ['disetujui', 'aktif', 'selesai', 'dibayar', 'publish'], true)) {
                $badge = 'check';
            } elseif (in_array($status, ['arsip', 'dibaca'], true)) {
                $badge = 'doc';
            }

            $items[] = [
                'title' => ucfirst((string) ($row['judul'] ?: 'Pemberitahuan')),
                'message' => $message,
                'date_label' => strtoupper(date('d M Y, H.i', $timestamp)),
                'accent' => $accent,
                'badge' => $badge,
                'unread' => !in_array($status, ['dibaca', 'arsip', 'selesai'], true),
                'action_label' => 'LIHAT DETAIL',
            ];
        }

        return $items;
    }


    private function profileDraftPath($userId)
    {
        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $userId);
        if ($safeId === '') {
            $safeId = 'guest';
        }

        $dir = storage_path('profile');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir . '/profile_' . $safeId . '.json';
    }

    private function profileAvatarPath($path)
    {
        $path = trim((string) $path);
        if ($path === '') {
            return asset('assets/profile-avatar.svg');
        }

        if (preg_match('~^(https?:)?//~', $path)) {
            return $path;
        }

        return asset(ltrim(str_replace('\\', '/', $path), '/'));
    }

    private function attendanceCheckPayload()
    {
        $user = Auth::user() ?? [];
        $userId = (int) ($user['id'] ?? 0);
        $today = date('Y-m-d');

        $profile = [
            'name' => trim((string) ($user['name'] ?? 'Super Adminn')) ?: 'Super Adminn',
            'role' => trim((string) ($user['role_name'] ?? (($user['is_admin'] ?? 'user') === 'superadmin' ? 'Super Admin' : 'Staff'))) ?: 'Staff',
            'identifier' => trim((string) ($user['username'] ?? 'admin')) ?: 'admin',
            'department' => strtoupper(trim((string) ($user['role_name'] ?? 'STAFF')) ?: 'STAFF'),
        ];

        $record = null;
        if ($userId > 0 && Database::tableExists('mapping_shifts')) {
            $select = ['m.*'];
            $join = '';
            if (Database::tableExists('shifts')) {
                $select[] = 's.nama_shift';
                $select[] = 's.jam_masuk AS shift_clock_in';
                $select[] = 's.jam_keluar AS shift_clock_out';
                $join .= ' LEFT JOIN shifts s ON s.id = m.shift_id';
            }

            $record = Database::fetch(
                'SELECT ' . implode(', ', $select) . ' FROM mapping_shifts m' . $join . ' WHERE m.user_id = :user_id AND m.tanggal = :tanggal ORDER BY m.id DESC LIMIT 1',
                ['user_id' => $userId, 'tanggal' => $today]
            );
        }

        $location = [
            'name' => 'Lokasi Utama',
            'radius' => '0',
            'lat' => '-',
            'lng' => '-',
        ];

        if ($userId > 0 && Database::tableExists('users') && Database::columnExists('users', 'lokasi_id') && Database::tableExists('lokasis')) {
            $locationRow = Database::fetch(
                'SELECT l.nama_lokasi, l.radius, l.lat_kantor, l.long_kantor FROM users u LEFT JOIN lokasis l ON l.id = u.lokasi_id WHERE u.id = :id LIMIT 1',
                ['id' => $userId]
            );
            if ($locationRow) {
                $location['name'] = trim((string) ($locationRow['nama_lokasi'] ?? '')) ?: $location['name'];
                $location['radius'] = trim((string) ($locationRow['radius'] ?? '')) ?: $location['radius'];
                $location['lat'] = trim((string) ($locationRow['lat_kantor'] ?? '')) ?: $location['lat'];
                $location['lng'] = trim((string) ($locationRow['long_kantor'] ?? '')) ?: $location['lng'];
            }
        } elseif (Database::tableExists('settings')) {
            $settingRow = Database::fetch('SELECT nama_kantor, radius_kantor, lat_kantor, long_kantor FROM settings ORDER BY id ASC LIMIT 1');
            if ($settingRow) {
                $location['name'] = trim((string) ($settingRow['nama_kantor'] ?? '')) ?: $location['name'];
                $location['radius'] = trim((string) ($settingRow['radius_kantor'] ?? '')) ?: $location['radius'];
                $location['lat'] = trim((string) ($settingRow['lat_kantor'] ?? '')) ?: $location['lat'];
                $location['lng'] = trim((string) ($settingRow['long_kantor'] ?? '')) ?: $location['lng'];
            }
        }

        $shiftName = trim((string) ($record['nama_shift'] ?? '')) ?: 'Shift Belum Diatur';
        $shiftClockIn = trim((string) ($record['shift_clock_in'] ?? '')) ?: '--:--';
        $shiftClockOut = trim((string) ($record['shift_clock_out'] ?? '')) ?: '--:--';
        $checkIn = trim((string) ($record['jam_absen'] ?? ''));
        $checkOut = trim((string) ($record['jam_pulang'] ?? ''));

        $attendanceState = 'checkin';
        if ($checkIn !== '' && $checkOut === '') {
            $attendanceState = 'checkout';
        } elseif ($checkIn !== '' && $checkOut !== '') {
            $attendanceState = 'completed';
        }

        $actionRoute = $attendanceState === 'checkout' ? 'attendance/out' : 'attendance/in';
        $actionLabel = $attendanceState === 'completed' ? 'SUDAH ABSEN LENGKAP' : ($attendanceState === 'checkout' ? 'CLK-OUT NOW' : 'CLK-IN NOW');
        $actionTitle = $attendanceState === 'completed' ? 'Absen Hari Ini Lengkap' : ($attendanceState === 'checkout' ? 'Absen Pulang' : 'Absen Masuk');
        $actionDescription = $attendanceState === 'completed'
            ? 'Data masuk dan pulang hari ini sudah lengkap. Kamu masih bisa cek riwayat atau input koreksi bila diperlukan.'
            : ($attendanceState === 'checkout'
                ? 'Jam masuk sudah terekam. Lanjutkan absen pulang setelah pekerjaan selesai dan lokasi valid.'
                : 'Silakan lengkapi data absen untuk mulai bekerja. Selfie dan lokasi akan dicek saat proses check-in.');

        $hasFaceCapture = !empty($record['foto_jam_absen']) || !empty($record['foto_jam_pulang']);
        $radiusLocked = trim((string) ($record['lock_location'] ?? '')) !== '';

        return [
            'attendanceProfile' => $profile,
            'attendanceRecord' => $record ?: [],
            'attendanceLocation' => $location,
            'attendanceShift' => [
                'name' => $shiftName,
                'clock_in' => $shiftClockIn,
                'clock_out' => $shiftClockOut,
            ],
            'attendanceState' => $attendanceState,
            'attendanceActionRoute' => $actionRoute,
            'attendanceActionLabel' => $actionLabel,
            'attendanceActionTitle' => $actionTitle,
            'attendanceActionDescription' => $actionDescription,
            'attendanceRequirements' => [
                ['label' => 'Wajah terdeteksi jelas', 'ok' => $hasFaceCapture],
                ['label' => 'Tepat di dalam radius lokasi', 'ok' => $radiusLocked],
                ['label' => 'Koneksi internet stabil', 'ok' => true],
            ],
        ];
    }

    private function getProfileData()
    {
        $user = Auth::user() ?? [];
        $userId = $user['id'] ?? 'guest';
        $profile = [
            'name' => $user['name'] ?? 'Super Adminn',
            'email' => $user['email'] ?? 'admin@gmail.com',
            'phone' => $user['telepon'] ?? '08988531672',
            'username' => $user['username'] ?? 'admin',
            'office_location' => 'Head Office',
            'address' => $user['alamat'] ?? '',
            'department' => $user['role_name'] ?? 'TEKNOLOGI INFORMASI',
            'position' => $user['role_name'] ?? 'Super Admin',
            'avatar' => 'assets/profile-avatar.svg',
        ];

        if (!empty($user['id']) && Database::tableExists('users')) {
            $select = [
                'u.id',
                'u.name',
                'u.email',
                'u.telepon',
                'u.username',
                'u.alamat',
                'u.foto_karyawan',
            ];

            if (Database::columnExists('users', 'division_id') && Database::tableExists('divisions')) {
                $select[] = 'd.nama_divisi';
            }
            if (Database::columnExists('users', 'jabatan_id') && Database::tableExists('jabatans')) {
                $select[] = 'j.nama_jabatan';
            }
            if (Database::columnExists('users', 'lokasi_id') && Database::tableExists('lokasis')) {
                $select[] = 'l.nama_lokasi';
            }
            if (Database::columnExists('users', 'role_id') && Database::tableExists('roles')) {
                $select[] = 'r.nama_role AS role_name';
            }

            $sql = 'SELECT ' . implode(', ', $select) . ' FROM users u';
            if (Database::columnExists('users', 'division_id') && Database::tableExists('divisions')) {
                $sql .= ' LEFT JOIN divisions d ON d.id = u.division_id';
            }
            if (Database::columnExists('users', 'jabatan_id') && Database::tableExists('jabatans')) {
                $sql .= ' LEFT JOIN jabatans j ON j.id = u.jabatan_id';
            }
            if (Database::columnExists('users', 'lokasi_id') && Database::tableExists('lokasis')) {
                $sql .= ' LEFT JOIN lokasis l ON l.id = u.lokasi_id';
            }
            if (Database::columnExists('users', 'role_id') && Database::tableExists('roles')) {
                $sql .= ' LEFT JOIN roles r ON r.id = u.role_id';
            }
            $sql .= ' WHERE u.id = :id LIMIT 1';

            $row = Database::fetch($sql, ['id' => $user['id']]);
            if ($row) {
                $profile['name'] = $row['name'] ?: $profile['name'];
                $profile['email'] = $row['email'] ?: $profile['email'];
                $profile['phone'] = $row['telepon'] ?: $profile['phone'];
                $profile['username'] = $row['username'] ?: $profile['username'];
                $profile['address'] = $row['alamat'] ?: $profile['address'];
                $profile['department'] = ($row['nama_divisi'] ?? '') ?: (($row['role_name'] ?? '') ?: $profile['department']);
                $profile['position'] = ($row['nama_jabatan'] ?? '') ?: (($row['role_name'] ?? '') ?: $profile['position']);
                $profile['office_location'] = ($row['nama_lokasi'] ?? '') ?: $profile['office_location'];
                if (!empty($row['foto_karyawan'])) {
                    $profile['avatar'] = $row['foto_karyawan'];
                }
            }
        }

        $draftPath = $this->profileDraftPath($userId);
        if (is_file($draftPath)) {
            $draft = json_decode((string) file_get_contents($draftPath), true);
            if (is_array($draft)) {
                $profile = array_merge($profile, array_filter($draft, function ($value) {
                    return $value !== null && $value !== '';
                }));
            }
        }

        $profile['avatar_url'] = $this->profileAvatarPath($profile['avatar'] ?? '');
        $profile['department_label'] = strtoupper((string) ($profile['department'] ?: 'TEKNOLOGI INFORMASI'));
        return $profile;
    }

    public function saveProfile()
    {
        Auth::requireLogin();
        $user = Auth::user() ?? [];
        $userId = $user['id'] ?? 'guest';

        $profile = [
            'name' => trim((string) $this->input('name', '')),
            'email' => trim((string) $this->input('email', '')),
            'phone' => trim((string) $this->input('phone', '')),
            'username' => trim((string) $this->input('username', '')),
            'office_location' => trim((string) $this->input('office_location', '')),
            'address' => trim((string) $this->input('address', '')),
            'department' => trim((string) $this->input('department', '')),
            'position' => trim((string) $this->input('position', '')),
        ];

        if ($profile['name'] === '') {
            flash('error', 'Nama pegawai wajib diisi.');
            redirect('profile');
        }

        if ($profile['username'] === '') {
            flash('error', 'Username wajib diisi.');
            redirect('profile');
        }

        if ($profile['email'] !== '' && !filter_var($profile['email'], FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Format email tidak valid.');
            redirect('profile');
        }

        $existing = $this->getProfileData();
        $profile['avatar'] = $existing['avatar'] ?? 'assets/profile-avatar.svg';

        if (!empty($_FILES['photo']) && (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ((int) $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                flash('error', 'Upload foto gagal. Silakan coba lagi.');
                redirect('profile');
            }

            $tmp = $_FILES['photo']['tmp_name'] ?? '';
            $name = $_FILES['photo']['name'] ?? 'profile';
            $ext = strtolower(pathinfo((string) $name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (!in_array($ext, $allowed, true)) {
                flash('error', 'Format foto harus JPG, PNG, WEBP, atau GIF.');
                redirect('profile');
            }

            $dir = public_path('uploads/profiles');
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }
            $filename = 'profile_' . preg_replace('/[^A-Za-z0-9_-]/', '', (string) $userId) . '_' . time() . '.' . $ext;
            $target = $dir . '/' . $filename;
            if (!move_uploaded_file($tmp, $target)) {
                flash('error', 'Foto gagal disimpan ke server.');
                redirect('profile');
            }
            $profile['avatar'] = 'uploads/profiles/' . $filename;
        }

        $draftPath = $this->profileDraftPath($userId);
        file_put_contents($draftPath, json_encode($profile, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if (!empty($user['id']) && Database::tableExists('users')) {
            $sets = [];
            $params = ['id' => $user['id']];
            $map = [
                'name' => 'name',
                'email' => 'email',
                'phone' => 'telepon',
                'username' => 'username',
                'address' => 'alamat',
            ];
            foreach ($map as $inputKey => $column) {
                if (Database::columnExists('users', $column)) {
                    $sets[] = $column . ' = :' . $inputKey;
                    $params[$inputKey] = $profile[$inputKey];
                }
            }
            if (!empty($profile['avatar']) && Database::columnExists('users', 'foto_karyawan')) {
                $sets[] = 'foto_karyawan = :avatar';
                $params['avatar'] = $profile['avatar'];
            }
            if (Database::columnExists('users', 'updated_at')) {
                $sets[] = 'updated_at = :updated_at';
                $params['updated_at'] = date('Y-m-d H:i:s');
            }
            if ($sets) {
                Database::execute('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = :id', $params);
            }
        }

        $_SESSION['user']['name'] = $profile['name'];
        $_SESSION['user']['email'] = $profile['email'];
        $_SESSION['user']['telepon'] = $profile['phone'];
        $_SESSION['user']['username'] = $profile['username'];
        $_SESSION['user']['alamat'] = $profile['address'];

        flash('success', 'Profil berhasil diperbarui.');
        redirect('profile');
    }

    public function saveEntry()
    {
        Auth::requireAdmin();
        $this->ensureModuleTable();
        $slug = $this->input('slug');
        if (!in_array($slug, $this->manageableSlugs(), true)) {
            flash('error', 'Modul tidak valid.');
            redirect('dashboard');
        }

        $id = (int) $this->input('id', 0);
        $judul = $this->input('judul');
        $kategori = $this->input('kategori');
        $status = $this->input('status', 'draft');
        $tanggal = $this->input('tanggal', date('Y-m-d'));
        $keterangan = $this->input('keterangan');

        if ($judul === '') {
            flash('error', 'Judul / nama data wajib diisi.');
            redirect($slug);
        }

        if ($slug === 'roles') {
            $permissions = isset($_POST['permissions']) && is_array($_POST['permissions']) ? $_POST['permissions'] : [];
            try {
                RoleManager::saveRole($id, $judul, $keterangan, $status, $permissions);
                flash('success', $id > 0 ? 'Role berhasil diperbarui.' : 'Role baru berhasil ditambahkan dan halaman otomatis dibuat.');
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
            }
            redirect('roles');
        }

        if ($slug === 'divisions' && Database::tableExists('divisions')) {
            $payload = [
                'kode_divisi' => $kategori,
                'nama_divisi' => $judul,
                'keterangan' => $keterangan,
                'status' => $status,
            ];

            if ($id > 0) {
                Database::execute('UPDATE divisions SET kode_divisi=:kode_divisi, nama_divisi=:nama_divisi, keterangan=:keterangan, status=:status, updated_at=:updated_at WHERE id=:id', $payload + [
                    'updated_at' => date('Y-m-d H:i:s'),
                    'id' => $id,
                ]);
                flash('success', 'Data divisi berhasil diperbarui.');
            } else {
                Database::execute('INSERT INTO divisions (kode_divisi, nama_divisi, keterangan, status, created_at, updated_at) VALUES (:kode_divisi, :nama_divisi, :keterangan, :status, :created_at, :updated_at)', $payload + [
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                flash('success', 'Data divisi berhasil ditambahkan.');
            }
            redirect('divisions');
        }

        $params = [
            'module_slug' => $slug,
            'judul' => $judul,
            'kategori' => $kategori,
            'status' => $status,
            'tanggal' => $tanggal,
            'keterangan' => $keterangan,
        ];

        if ($id > 0) {
            Database::execute('UPDATE module_entries SET judul=:judul, kategori=:kategori, status=:status, tanggal=:tanggal, keterangan=:keterangan, updated_at=:updated_at WHERE id=:id AND module_slug=:module_slug', $params + [
                'id' => $id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            flash('success', 'Data berhasil diperbarui.');
        } else {
            Database::execute('INSERT INTO module_entries (module_slug, judul, kategori, status, tanggal, keterangan, created_at, updated_at) VALUES (:module_slug, :judul, :kategori, :status, :tanggal, :keterangan, :created_at, :updated_at)', $params + [
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            flash('success', 'Data berhasil ditambahkan.');
        }

        redirect($slug);
    }

    public function deleteEntry()
    {
        Auth::requireAdmin();
        $slug = $this->input('slug');
        $id = (int) $this->input('id', 0);
        if (!$slug || !in_array($slug, $this->manageableSlugs(), true) || $id <= 0) {
            flash('error', 'Permintaan hapus tidak valid.');
            redirect('dashboard');
        }

        if ($slug === 'roles') {
            try {
                RoleManager::deleteRole($id);
                flash('success', 'Role berhasil dihapus.');
            } catch (Throwable $e) {
                flash('error', $e->getMessage());
            }
            redirect('roles');
        }

        if ($slug === 'divisions' && Database::tableExists('divisions')) {
            Database::execute('DELETE FROM divisions WHERE id = :id', ['id' => $id]);
            flash('success', 'Data divisi berhasil dihapus.');
            redirect('divisions');
        }

        Database::execute('DELETE FROM module_entries WHERE id = :id AND module_slug = :slug', [
            'id' => $id,
            'slug' => $slug,
        ]);
        flash('success', 'Data berhasil dihapus.');
        redirect($slug);
    }

    public function roleForm()
    {
        Auth::requireAdmin();
        $this->view('pages/role_form', [
            'title' => 'Tambah Role',
            'permissionCatalog' => RoleManager::permissionCatalog(),
            'selectedPermissions' => [],
        ]);
    }



    private function ensureTaxStatusTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS tax_status_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                status_name VARCHAR(100) NOT NULL,
                ptkp_value INTEGER NOT NULL DEFAULT 0,
                status_label VARCHAR(20) NOT NULL DEFAULT 'Aktif',
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS tax_status_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            status_name VARCHAR(100) NOT NULL,
            ptkp_value BIGINT NOT NULL DEFAULT 0,
            status_label VARCHAR(20) NOT NULL DEFAULT 'Aktif',
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_tax_status_name (status_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function seedTaxStatusRows()
    {
        $this->ensureTaxStatusTable();
        $exists = Database::fetch('SELECT id FROM tax_status_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }

        $seedRows = [
            ['status_name' => 'K/I/3', 'ptkp_value' => 126000000, 'status_label' => 'Non-Aktif'],
            ['status_name' => 'K/I/2', 'ptkp_value' => 121500000, 'status_label' => 'Aktif'],
            ['status_name' => 'K/I/1', 'ptkp_value' => 117000000, 'status_label' => 'Aktif'],
            ['status_name' => 'K/I/0', 'ptkp_value' => 112500000, 'status_label' => 'Aktif'],
            ['status_name' => 'K/3', 'ptkp_value' => 72000000, 'status_label' => 'Aktif'],
            ['status_name' => 'K/2', 'ptkp_value' => 67500000, 'status_label' => 'Aktif'],
            ['status_name' => 'K/1', 'ptkp_value' => 63000000, 'status_label' => 'Aktif'],
            ['status_name' => 'K/0', 'ptkp_value' => 58500000, 'status_label' => 'Aktif'],
            ['status_name' => 'TK/3', 'ptkp_value' => 67500000, 'status_label' => 'Aktif'],
            ['status_name' => 'TK/2', 'ptkp_value' => 63000000, 'status_label' => 'Aktif'],
            ['status_name' => 'TK/1', 'ptkp_value' => 58500000, 'status_label' => 'Aktif'],
            ['status_name' => 'TK/0', 'ptkp_value' => 54000000, 'status_label' => 'Aktif'],
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($seedRows as $row) {
            Database::execute(
                'INSERT INTO tax_status_entries (status_name, ptkp_value, status_label, created_at, updated_at) VALUES (:status_name, :ptkp_value, :status_label, :created_at, :updated_at)',
                [
                    'status_name' => $row['status_name'],
                    'ptkp_value' => $row['ptkp_value'],
                    'status_label' => $row['status_label'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function taxStatusRows($search = '')
    {
        $this->ensureTaxStatusTable();
        $this->seedTaxStatusRows();

        $sql = 'SELECT * FROM tax_status_entries WHERE 1 = 1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND status_name LIKE :search';
            $params['search'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY id ASC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $label = trim((string) ($row['status_label'] ?? 'Aktif'));
            if ($label === '') {
                $label = 'Aktif';
            }
            $row['status_badge'] = strcasecmp($label, 'aktif') === 0 ? 'AKTIF' : 'NON-AKTIF';
            $row['status_class'] = strcasecmp($label, 'aktif') === 0 ? 'active' : 'inactive';
            $row['ptkp_formatted'] = 'Rp ' . number_format((int) ($row['ptkp_value'] ?? 0), 0, ',', '.');
        }
        unset($row);
        return $rows;
    }

    public function saveTaxStatus()
    {
        Auth::requireLogin();
        $this->ensureTaxStatusTable();

        $id = (int) $this->input('id', 0);
        $statusName = trim((string) $this->input('status_name', ''));
        $ptkpRaw = trim((string) $this->input('ptkp_value', '0'));
        $statusLabel = trim((string) $this->input('status_label', 'Aktif'));
        $statusLabel = strcasecmp($statusLabel, 'non-aktif') === 0 ? 'Non-Aktif' : 'Aktif';
        $ptkpValue = (int) preg_replace('/[^0-9]/', '', $ptkpRaw);

        if ($statusName === '') {
            flash('error', 'Nama status wajib diisi.');
            redirect('tax-status' . ($id > 0 ? '&modal=edit&edit=' . $id : '&modal=add'));
        }

        $now = date('Y-m-d H:i:s');
        if ($id > 0) {
            Database::execute(
                'UPDATE tax_status_entries SET status_name = :status_name, ptkp_value = :ptkp_value, status_label = :status_label, updated_at = :updated_at WHERE id = :id',
                [
                    'id' => $id,
                    'status_name' => $statusName,
                    'ptkp_value' => $ptkpValue,
                    'status_label' => $statusLabel,
                    'updated_at' => $now,
                ]
            );
            flash('success', 'Status pajak berhasil diperbarui.');
        } else {
            Database::execute(
                'INSERT INTO tax_status_entries (status_name, ptkp_value, status_label, created_at, updated_at) VALUES (:status_name, :ptkp_value, :status_label, :created_at, :updated_at)',
                [
                    'status_name' => $statusName,
                    'ptkp_value' => $ptkpValue,
                    'status_label' => $statusLabel,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            flash('success', 'Status pajak berhasil ditambahkan.');
        }

        redirect('tax-status');
    }

    public function deleteTaxStatus()
    {
        Auth::requireLogin();
        $this->ensureTaxStatusTable();
        $id = (int) $this->input('id', 0);
        if ($id > 0) {
            Database::execute('DELETE FROM tax_status_entries WHERE id = :id', ['id' => $id]);
            flash('success', 'Status pajak berhasil dihapus.');
        }
        redirect('tax-status');
    }



    private function ensurePerformanceTypesTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS performance_type_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                performance_name VARCHAR(255) NOT NULL,
                weight_score INTEGER NOT NULL DEFAULT 0,
                detail_information TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS performance_type_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            performance_name VARCHAR(255) NOT NULL,
            weight_score INT NOT NULL DEFAULT 0,
            detail_information TEXT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_performance_type_name (performance_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function migratePerformanceTypesFromModuleEntries()
    {
        $this->ensurePerformanceTypesTable();
        if (!Database::tableExists('module_entries')) {
            return;
        }
        $exists = Database::fetch('SELECT id FROM performance_type_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }
        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY id ASC', ['slug' => 'performance-types']);
        foreach ($legacyRows as $row) {
            $name = trim((string) ($row['judul'] ?? ''));
            if ($name === '') {
                continue;
            }
            $weightRaw = trim((string) ($row['kategori'] ?? '0'));
            if ($weightRaw === '') {
                $weightRaw = '0';
            }
            $weight = (int) str_replace(['+', ' '], ['', ''], $weightRaw);
            $detail = trim((string) ($row['keterangan'] ?? ''));
            $createdAt = trim((string) ($row['created_at'] ?? '')) ?: date('Y-m-d H:i:s');
            $updatedAt = trim((string) ($row['updated_at'] ?? '')) ?: $createdAt;
            Database::execute(
                'INSERT INTO performance_type_entries (performance_name, weight_score, detail_information, created_at, updated_at)
                 VALUES (:performance_name, :weight_score, :detail_information, :created_at, :updated_at)',
                [
                    'performance_name' => $name,
                    'weight_score' => $weight,
                    'detail_information' => $detail,
                    'created_at' => $createdAt,
                    'updated_at' => $updatedAt,
                ]
            );
        }
    }

    private function performanceTypeRows($search = '')
    {
        $this->ensurePerformanceTypesTable();
        $this->migratePerformanceTypesFromModuleEntries();

        $sql = 'SELECT * FROM performance_type_entries WHERE 1 = 1';
        $params = [];
        if ($search !== '') {
            $like = '%' . $search . '%';
            $sql .= ' AND (performance_name LIKE :search OR detail_information LIKE :search)';
            $params['search'] = $like;
        }
        $sql .= ' ORDER BY id ASC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $weight = (int) ($row['weight_score'] ?? 0);
            $row['weight_value'] = $weight;
            $row['weight_label'] = ($weight > 0 ? '+' : '') . $weight;
            $row['weight_class'] = $weight >= 0 ? 'positive' : 'negative';
            $detail = trim((string) ($row['detail_information'] ?? ''));
            $row['detail_preview'] = $detail !== '' ? $detail : '-';
        }
        unset($row);
        return $rows;
    }

    public function savePerformanceType()
    {
        Auth::requireLogin();
        $this->ensurePerformanceTypesTable();

        $id = (int) $this->input('id', 0);
        $performanceName = trim((string) $this->input('performance_name', ''));
        $weightRaw = trim((string) $this->input('weight_score', '0'));
        $detail = trim((string) $this->input('detail_information', ''));
        $weight = (int) str_replace(['+', ' '], ['', ''], $weightRaw);

        if ($performanceName === '') {
            flash('error', 'Nama kinerja wajib diisi.');
            redirect('performance-types' . ($id > 0 ? '&modal=edit&edit=' . $id : '&modal=add'));
        }

        $now = date('Y-m-d H:i:s');
        if ($id > 0) {
            Database::execute(
                'UPDATE performance_type_entries SET performance_name = :performance_name, weight_score = :weight_score, detail_information = :detail_information, updated_at = :updated_at WHERE id = :id',
                [
                    'id' => $id,
                    'performance_name' => $performanceName,
                    'weight_score' => $weight,
                    'detail_information' => $detail,
                    'updated_at' => $now,
                ]
            );
            flash('success', 'Jenis kinerja berhasil diperbarui.');
        } else {
            Database::execute(
                'INSERT INTO performance_type_entries (performance_name, weight_score, detail_information, created_at, updated_at)
                 VALUES (:performance_name, :weight_score, :detail_information, :created_at, :updated_at)',
                [
                    'performance_name' => $performanceName,
                    'weight_score' => $weight,
                    'detail_information' => $detail,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
            flash('success', 'Jenis kinerja berhasil ditambahkan.');
        }

        redirect('performance-types');
    }

    public function deletePerformanceType()
    {
        Auth::requireLogin();
        $this->ensurePerformanceTypesTable();
        $id = (int) $this->input('id', 0);
        if ($id > 0) {
            Database::execute('DELETE FROM performance_type_entries WHERE id = :id', ['id' => $id]);
            flash('success', 'Jenis kinerja berhasil dihapus.');
        }
        redirect('performance-types');
    }


    private function ensurePerformanceReportsTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS performance_report_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                employee_name VARCHAR(255) NOT NULL,
                report_date DATE NOT NULL,
                performance_type VARCHAR(255) NOT NULL,
                weight_score INTEGER NOT NULL DEFAULT 0,
                running_score INTEGER NOT NULL DEFAULT 0,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS performance_report_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            employee_name VARCHAR(255) NOT NULL,
            report_date DATE NOT NULL,
            performance_type VARCHAR(255) NOT NULL,
            weight_score INT NOT NULL DEFAULT 0,
            running_score INT NOT NULL DEFAULT 0,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_performance_report_date (report_date),
            KEY idx_performance_report_employee (employee_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function seedPerformanceReports()
    {
        $this->ensurePerformanceReportsTable();
        $exists = Database::fetch('SELECT id FROM performance_report_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }

        $userNames = [];
        if (Database::tableExists('users')) {
            $userRows = Database::fetchAll('SELECT name FROM users ORDER BY name ASC LIMIT 10');
            foreach ($userRows as $row) {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name !== '') {
                    $userNames[] = $name;
                }
            }
        }

        if (!$userNames) {
            $userNames = [
                'Dhifan Muhammad',
                'Ardiansyah',
                'Bintang Ridwan Firdaus',
                'Iftikhar Riqqah',
                'Feby Riani Feresha',
                'Irenius Efren',
                'Rizcha Martalia Rinno Putri',
                'Dwi Tantri Amanda',
                'Maysaroh',
                'Elit Mutamimi Rahman',
            ];
        }

        $types = [];
        if (Database::tableExists('performance_type_entries')) {
            $typeRows = Database::fetchAll('SELECT performance_name, weight_score FROM performance_type_entries ORDER BY id ASC LIMIT 10');
            foreach ($typeRows as $row) {
                $name = trim((string) ($row['performance_name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $types[] = [
                    'name' => $name,
                    'weight' => (int) ($row['weight_score'] ?? 0),
                ];
            }
        }

        if (!$types) {
            $types = [
                ['name' => 'Pulang tepat waktu', 'weight' => 10],
                ['name' => 'Pulang tepat waktu', 'weight' => 10],
                ['name' => 'Pulang Sebelum waktunya', 'weight' => -5],
                ['name' => 'Pulang tepat waktu', 'weight' => 10],
                ['name' => 'Pulang tepat waktu', 'weight' => 10],
                ['name' => 'Pulang tepat waktu', 'weight' => 10],
                ['name' => 'Pulang Sebelum waktunya', 'weight' => -5],
                ['name' => 'Pulang Sebelum waktunya', 'weight' => -5],
                ['name' => 'Pulang tepat waktu', 'weight' => 10],
                ['name' => 'Pulang tepat waktu', 'weight' => 10],
            ];
        }

        $scores = [30, 925, 965, 530, 1220, 1175, 25, 60, 140, 570];
        $dates = ['2026-02-24','2026-02-24','2026-02-24','2026-02-24','2026-02-24','2026-02-24','2026-02-24','2026-02-24','2026-02-24','2026-02-24'];
        $now = date('Y-m-d H:i:s');
        $count = max(count($userNames), 10);

        for ($i = 0; $i < $count; $i++) {
            $employeeName = $userNames[$i % count($userNames)];
            $type = $types[$i % count($types)];
            Database::execute(
                'INSERT INTO performance_report_entries (employee_name, report_date, performance_type, weight_score, running_score, created_at, updated_at)
                 VALUES (:employee_name, :report_date, :performance_type, :weight_score, :running_score, :created_at, :updated_at)',
                [
                    'employee_name' => $employeeName,
                    'report_date' => $dates[$i % count($dates)],
                    'performance_type' => $type['name'],
                    'weight_score' => (int) $type['weight'],
                    'running_score' => $scores[$i % count($scores)],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function performanceReportRows($startDate = '', $endDate = '', $search = '', $page = 1, $perPage = 10)
    {
        $this->ensurePerformanceReportsTable();
        $this->seedPerformanceReports();

        $conditions = ['1 = 1'];
        $params = [];
        if ($startDate !== '') {
            $conditions[] = 'report_date >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $conditions[] = 'report_date <= :end_date';
            $params['end_date'] = $endDate;
        }
        if ($search !== '') {
            $conditions[] = '(employee_name LIKE :search OR performance_type LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $where = implode(' AND ', $conditions);
        $totalRow = Database::fetch('SELECT COUNT(*) AS total FROM performance_report_entries WHERE ' . $where, $params);
        $total = (int) ($totalRow['total'] ?? 0);
        $page = max(1, (int) $page);
        $perPage = max(1, (int) $perPage);
        $pages = max(1, (int) ceil($total / $perPage));
        if ($page > $pages) {
            $page = $pages;
        }
        $offset = ($page - 1) * $perPage;

        $driver = Database::driver();
        $sql = 'SELECT * FROM performance_report_entries WHERE ' . $where . ' ORDER BY report_date DESC, id ASC';
        if ($driver === 'sqlite') {
            $sql .= ' LIMIT ' . (int) $perPage . ' OFFSET ' . (int) $offset;
            $rows = Database::fetchAll($sql, $params);
        } else {
            $sql .= ' LIMIT ' . (int) $offset . ', ' . (int) $perPage;
            $rows = Database::fetchAll($sql, $params);
        }

        foreach ($rows as &$row) {
            $weight = (int) ($row['weight_score'] ?? 0);
            $row['weight_label'] = ($weight > 0 ? '+' : '') . $weight;
            $row['weight_class'] = $weight >= 0 ? 'positive' : 'negative';
            $row['running_score_label'] = (string) ((int) ($row['running_score'] ?? 0));
            $row['report_date_label'] = trim((string) ($row['report_date'] ?? '')) !== '' ? date('j/n/Y', strtotime((string) $row['report_date'])) : '-';
        }
        unset($row);

        $from = $total > 0 ? $offset + 1 : 0;
        $to = $total > 0 ? min($offset + count($rows), $total) : 0;

        return [
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'per_page' => $perPage,
            'from' => $from,
            'to' => $to,
        ];
    }


    private function ensurePerformanceEmployeesTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS performance_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                employee_name VARCHAR(255) NOT NULL,
                performance_score INTEGER NOT NULL DEFAULT 0,
                performance_status VARCHAR(100) NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS performance_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            employee_name VARCHAR(255) NOT NULL,
            performance_score INT NOT NULL DEFAULT 0,
            performance_status VARCHAR(100) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_performance_entries_name (employee_name),
            KEY idx_performance_entries_score (performance_score)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function seedPerformanceEmployees()
    {
        $this->ensurePerformanceEmployeesTable();
        $exists = Database::fetch('SELECT id FROM performance_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $rows = [
            ['Aning Aprilia Karindra', 350, ''],
            ['Ardiansyah', 925, ''],
            ["Askiya’ul Khatimah", 655, ''],
            ['Bintang Ridwan Firdaus', 965, ''],
            ['Cut Putri Nurul Husna', 715, ''],
            ['Devalbar', 0, 'Kinerja Buruk'],
            ['Dhifan Muhammad', 30, 'Kinerja Cukup'],
            ['Dr. Felya Sandra P. Effend', 285, ''],
            ['Dr. Patrick', -90, 'Kinerja Buruk'],
            ['Dwi Tantri Amanda', 60, 'Kinerja Cukup'],
            ['Elit Mutamimi Rahman', 570, ''],
            ['Erliyana Widiyastuti', 1410, ''],
            ['Feby Riani Feresha', 1220, ''],
        ];

        foreach ($rows as $row) {
            Database::execute(
                'INSERT INTO performance_entries (employee_name, performance_score, performance_status, created_at, updated_at) VALUES (:employee_name, :performance_score, :performance_status, :created_at, :updated_at)',
                [
                    'employee_name' => $row[0],
                    'performance_score' => $row[1],
                    'performance_status' => $row[2],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function performanceEmployeeRows($search = '')
    {
        $this->ensurePerformanceEmployeesTable();
        $this->seedPerformanceEmployees();

        $params = [];
        $sql = 'SELECT * FROM performance_entries WHERE 1 = 1';
        if ($search !== '') {
            $sql .= ' AND employee_name LIKE :search';
            $params['search'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY id ASC';
        $rows = Database::fetchAll($sql, $params);

        foreach ($rows as &$row) {
            $score = (int) ($row['performance_score'] ?? 0);
            $row['score_label'] = (string) $score;
            if ($score < 0) {
                $row['score_class'] = 'negative';
            } elseif ($score <= 60) {
                $row['score_class'] = 'warning';
            } else {
                $row['score_class'] = 'positive';
            }

            $status = trim((string) ($row['performance_status'] ?? ''));
            if ($status === '') {
                $row['status_class'] = '';
            } elseif (stripos($status, 'buruk') !== false) {
                $row['status_class'] = 'danger';
            } else {
                $row['status_class'] = 'success';
            }
        }
        unset($row);

        return $rows;
    }

    private function ensureWorkReportsTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS work_report_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                employee_name VARCHAR(255) NOT NULL,
                report_date DATE NOT NULL,
                general_information TEXT NULL,
                completed_work TEXT NULL,
                unfinished_work TEXT NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS work_report_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            employee_name VARCHAR(255) NOT NULL,
            report_date DATE NOT NULL,
            general_information TEXT NULL,
            completed_work TEXT NULL,
            unfinished_work TEXT NULL,
            notes TEXT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_work_report_employee (employee_name),
            KEY idx_work_report_date (report_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function seedWorkReports()
    {
        $this->ensureWorkReportsTable();
        $exists = Database::fetch('SELECT id FROM work_report_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $rows = [
            ['Super Admin', '2025-10-27', 'Pekerjaan Umum', 'Pekerjaan Umum', 'Pekerjaan Umum', 'Pekerjaan Umum'],
            ['Dhifan Muhammad', '2025-10-28', 'Follow up operasional', 'Menyelesaikan laporan harian', 'Review target besok', 'Pekerjaan tersusun dengan baik'],
            ['Ardiansyah', '2025-10-29', 'Koordinasi tim', 'Meeting internal dan update checklist', 'Validasi data lapangan', 'Perlu sinkronisasi lanjutan'],
        ];

        foreach ($rows as $row) {
            Database::execute(
                'INSERT INTO work_report_entries (employee_name, report_date, general_information, completed_work, unfinished_work, notes, created_at, updated_at) VALUES (:employee_name, :report_date, :general_information, :completed_work, :unfinished_work, :notes, :created_at, :updated_at)',
                [
                    'employee_name' => $row[0],
                    'report_date' => $row[1],
                    'general_information' => $row[2],
                    'completed_work' => $row[3],
                    'unfinished_work' => $row[4],
                    'notes' => $row[5],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function workReportRows($search = '')
    {
        $this->ensureWorkReportsTable();
        $this->seedWorkReports();

        $params = [];
        $sql = 'SELECT * FROM work_report_entries WHERE 1 = 1';
        if ($search !== '') {
            $sql .= ' AND (employee_name LIKE :search OR general_information LIKE :search OR completed_work LIKE :search OR unfinished_work LIKE :search OR notes LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY report_date DESC, id ASC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $label = trim((string) ($row['report_date'] ?? ''));
            $row['report_date_label'] = $label !== '' ? date('j F Y', strtotime($label)) : '-';
            $row['general_information_preview'] = trim((string) ($row['general_information'] ?? '')) ?: '-';
            $row['completed_work_preview'] = trim((string) ($row['completed_work'] ?? '')) ?: '-';
            $row['unfinished_work_preview'] = trim((string) ($row['unfinished_work'] ?? '')) ?: '-';
            $row['notes_preview'] = trim((string) ($row['notes'] ?? '')) ?: '-';
        }
        unset($row);
        return $rows;
    }

    private function ensureAssignmentTasksTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS assignment_tasks (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                employee_id INTEGER NULL,
                employee_name VARCHAR(255) NULL,
                task_number VARCHAR(100) NOT NULL,
                task_date DATE NOT NULL,
                task_title VARCHAR(255) NOT NULL,
                task_description TEXT NULL,
                progress INTEGER NOT NULL DEFAULT 0,
                status VARCHAR(50) NOT NULL DEFAULT 'in progress',
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS assignment_tasks (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            employee_id BIGINT UNSIGNED NULL,
            employee_name VARCHAR(255) NULL,
            task_number VARCHAR(100) NOT NULL,
            task_date DATE NOT NULL,
            task_title VARCHAR(255) NOT NULL,
            task_description TEXT NULL,
            progress INT NOT NULL DEFAULT 0,
            status VARCHAR(50) NOT NULL DEFAULT 'in progress',
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            KEY idx_assignment_task_date (task_date),
            KEY idx_assignment_employee (employee_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function migrateAssignmentsFromModuleEntries()
    {
        $this->ensureAssignmentTasksTable();
        if (!Database::tableExists('module_entries')) {
            return;
        }
        $exists = Database::fetch('SELECT id FROM assignment_tasks ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }
        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal ASC, id ASC', ['slug' => 'assignments']);
        foreach ($legacyRows as $index => $row) {
            $now = date('Y-m-d H:i:s');
            $taskNumber = trim((string) ($row['kategori'] ?? ''));
            if ($taskNumber === '') {
                $taskNumber = 'PK-' . date('Y', strtotime((string) ($row['tanggal'] ?? $now))) . '-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            }
            Database::execute(
                'INSERT INTO assignment_tasks (employee_name, task_number, task_date, task_title, task_description, progress, status, created_at, updated_at)
                 VALUES (:employee_name, :task_number, :task_date, :task_title, :task_description, :progress, :status, :created_at, :updated_at)',
                [
                    'employee_name' => 'Testing',
                    'task_number' => $taskNumber,
                    'task_date' => $row['tanggal'] ?: date('Y-m-d'),
                    'task_title' => $row['judul'] ?: 'Penugasan',
                    'task_description' => $row['keterangan'] ?: '-',
                    'progress' => 0,
                    'status' => strtolower(trim((string) ($row['status'] ?? 'in progress'))),
                    'created_at' => $row['created_at'] ?: $now,
                    'updated_at' => $row['updated_at'] ?: $now,
                ]
            );
        }
    }

    private function assignmentEmployees()
    {
        if (!Database::tableExists('users')) {
            return [];
        }
        return Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
    }

    private function assignmentRows($startDate = '', $endDate = '')
    {
        $this->ensureAssignmentTasksTable();
        $this->migrateAssignmentsFromModuleEntries();

        $sql = 'SELECT a.*, u.name AS linked_employee_name
                FROM assignment_tasks a
                LEFT JOIN users u ON u.id = a.employee_id
                WHERE 1 = 1';
        $params = [];
        if ($startDate !== '') {
            $sql .= ' AND a.task_date >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND a.task_date <= :end_date';
            $params['end_date'] = $endDate;
        }
        $sql .= ' ORDER BY a.task_date DESC, a.id DESC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $row['employee_display'] = trim((string) ($row['linked_employee_name'] ?? '')) ?: (trim((string) ($row['employee_name'] ?? '')) ?: '-');
            $row['status_label'] = strtoupper(str_replace('_', ' ', (string) ($row['status'] ?? 'in progress')));
            $row['progress_value'] = max(0, min(100, (int) ($row['progress'] ?? 0)));
        }
        unset($row);
        return $rows;
    }

    public function saveAssignmentTask()
    {
        Auth::requireLogin();
        $this->ensureAssignmentTasksTable();

        $id = (int) $this->input('id', 0);
        $employeeId = (int) $this->input('employee_id', 0);
        $employeeName = '';
        if ($employeeId > 0 && Database::tableExists('users')) {
            $employee = Database::fetch('SELECT id, name FROM users WHERE id = :id LIMIT 1', ['id' => $employeeId]);
            if ($employee) {
                $employeeName = trim((string) ($employee['name'] ?? ''));
            }
        }
        if ($employeeName === '') {
            $employeeName = trim((string) $this->input('employee_name', ''));
        }

        $taskNumber = trim((string) $this->input('task_number', ''));
        $taskDate = trim((string) $this->input('task_date', ''));
        $taskTitle = trim((string) $this->input('task_title', ''));
        $taskDescription = trim((string) $this->input('task_description', ''));
        $progress = (int) $this->input('progress', 0);
        $status = strtolower(trim((string) $this->input('status', 'in progress')));

        if ($employeeName === '' || $taskNumber === '' || $taskDate === '' || $taskTitle === '') {
            flash('error', 'Karyawan, nomor penugasan, tanggal, dan judul tugas wajib diisi.');
            redirect('assignments&modal=add');
        }

        $now = date('Y-m-d H:i:s');
        $payload = [
            'employee_id' => $employeeId > 0 ? $employeeId : null,
            'employee_name' => $employeeName,
            'task_number' => $taskNumber,
            'task_date' => $taskDate,
            'task_title' => $taskTitle,
            'task_description' => $taskDescription,
            'progress' => max(0, min(100, $progress)),
            'status' => $status !== '' ? $status : 'in progress',
            'updated_at' => $now,
        ];

        if ($id > 0) {
            $payload['id'] = $id;
            Database::execute(
                'UPDATE assignment_tasks SET employee_id = :employee_id, employee_name = :employee_name, task_number = :task_number, task_date = :task_date, task_title = :task_title, task_description = :task_description, progress = :progress, status = :status, updated_at = :updated_at WHERE id = :id',
                $payload
            );
            flash('success', 'Penugasan berhasil diperbarui.');
        } else {
            $payload['created_at'] = $now;
            Database::execute(
                'INSERT INTO assignment_tasks (employee_id, employee_name, task_number, task_date, task_title, task_description, progress, status, created_at, updated_at)
                 VALUES (:employee_id, :employee_name, :task_number, :task_date, :task_title, :task_description, :progress, :status, :created_at, :updated_at)',
                $payload
            );
            flash('success', 'Penugasan baru berhasil disimpan.');
        }

        redirect('assignments');
    }

    public function deleteAssignmentTask()
    {
        Auth::requireLogin();
        $this->ensureAssignmentTasksTable();
        $id = (int) $this->input('id', 0);
        if ($id > 0) {
            Database::execute('DELETE FROM assignment_tasks WHERE id = :id', ['id' => $id]);
            flash('success', 'Penugasan berhasil dihapus.');
        }
        redirect('assignments');
    }


    private function ensureMeetingsTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS meeting_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                meeting_name VARCHAR(255) NOT NULL,
                meeting_date DATE NOT NULL,
                start_time VARCHAR(10) NULL,
                end_time VARCHAR(10) NULL,
                location VARCHAR(255) NULL,
                meeting_type VARCHAR(60) NULL,
                event_category VARCHAR(120) NULL,
                repeat_monthly INTEGER NOT NULL DEFAULT 0,
                participants_text TEXT NULL,
                participant_ids TEXT NULL,
                detail_text TEXT NULL,
                notulen_text TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS meeting_entries (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                meeting_name VARCHAR(255) NOT NULL,
                meeting_date DATE NOT NULL,
                start_time VARCHAR(10) NULL,
                end_time VARCHAR(10) NULL,
                location VARCHAR(255) NULL,
                meeting_type VARCHAR(60) NULL,
                event_category VARCHAR(120) NULL,
                repeat_monthly TINYINT(1) NOT NULL DEFAULT 0,
                participants_text TEXT NULL,
                participant_ids TEXT NULL,
                detail_text TEXT NULL,
                notulen_text TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                PRIMARY KEY (id),
                KEY idx_meeting_date (meeting_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        $extraColumns = [
            'event_category' => Database::isSqlite()
                ? 'ALTER TABLE meeting_entries ADD COLUMN event_category VARCHAR(120) NULL'
                : 'ALTER TABLE meeting_entries ADD COLUMN event_category VARCHAR(120) NULL AFTER meeting_type',
            'repeat_monthly' => Database::isSqlite()
                ? 'ALTER TABLE meeting_entries ADD COLUMN repeat_monthly INTEGER NOT NULL DEFAULT 0'
                : 'ALTER TABLE meeting_entries ADD COLUMN repeat_monthly TINYINT(1) NOT NULL DEFAULT 0 AFTER event_category',
        ];

        foreach ($extraColumns as $column => $sql) {
            if (!Database::columnExists('meeting_entries', $column)) {
                Database::execute($sql);
            }
        }
    }

    private function migrateMeetingsFromModuleEntries()
    {
        $this->ensureMeetingsTable();
        if (!Database::tableExists('module_entries')) {
            return;
        }
        $exists = Database::fetch('SELECT id FROM meeting_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }

        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal ASC, id ASC', ['slug' => 'meetings']);
        foreach ($legacyRows as $row) {
            $now = date('Y-m-d H:i:s');
            Database::execute(
                'INSERT INTO meeting_entries (meeting_name, meeting_date, start_time, end_time, location, meeting_type, event_category, repeat_monthly, participants_text, participant_ids, detail_text, notulen_text, created_at, updated_at)
                 VALUES (:meeting_name, :meeting_date, :start_time, :end_time, :location, :meeting_type, :event_category, :repeat_monthly, :participants_text, :participant_ids, :detail_text, :notulen_text, :created_at, :updated_at)',
                [
                    'meeting_name' => trim((string) ($row['judul'] ?? '')) ?: 'Event Bulanan',
                    'meeting_date' => trim((string) ($row['tanggal'] ?? '')) ?: date('Y-m-d'),
                    'start_time' => '08:00',
                    'end_time' => '09:00',
                    'location' => trim((string) ($row['kategori'] ?? '')) ?: '-',
                    'meeting_type' => strtolower(trim((string) ($row['status'] ?? 'offline'))) ?: 'offline',
                    'event_category' => 'Event',
                    'repeat_monthly' => 0,
                    'participants_text' => '-',
                    'participant_ids' => '',
                    'detail_text' => trim((string) ($row['keterangan'] ?? '')),
                    'notulen_text' => trim((string) ($row['keterangan'] ?? '')),
                    'created_at' => $row['created_at'] ?: $now,
                    'updated_at' => $row['updated_at'] ?: $now,
                ]
            );
        }
    }

    private function meetingEmployees()
    {
        if (!Database::tableExists('users')) {
            return [];
        }
        return Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
    }

    private function formatMeetingRow(array $row, $calendarDate = null)
    {
        $row['meeting_type_label'] = strtoupper(trim((string) ($row['meeting_type'] ?? 'offline')));
        $row['participants_preview'] = trim((string) ($row['participants_text'] ?? '')) ?: '-';
        $row['notulen_preview'] = trim((string) ($row['notulen_text'] ?? '')) ?: '-';
        $row['event_category_label'] = trim((string) ($row['event_category'] ?? '')) ?: 'Event';
        $row['repeat_monthly'] = (int) ($row['repeat_monthly'] ?? 0);
        $row['is_recurring_label'] = $row['repeat_monthly'] ? 'Bulanan' : 'Sekali';
        $row['calendar_date'] = $calendarDate ?: (string) ($row['meeting_date'] ?? '');
        return $row;
    }

    private function meetingRows($startDate = '', $endDate = '')
    {
        $this->ensureMeetingsTable();
        $this->migrateMeetingsFromModuleEntries();

        $sql = 'SELECT * FROM meeting_entries WHERE 1 = 1';
        $params = [];
        if ($startDate !== '') {
            $sql .= ' AND meeting_date >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND meeting_date <= :end_date';
            $params['end_date'] = $endDate;
        }
        $sql .= ' ORDER BY meeting_date DESC, start_time ASC, id DESC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $row = $this->formatMeetingRow($row);
        }
        unset($row);
        return $rows;
    }

    private function meetingCalendarRows($calendarMonth)
    {
        $this->ensureMeetingsTable();
        $this->migrateMeetingsFromModuleEntries();

        if (!preg_match('/^\d{4}-\d{2}$/', $calendarMonth)) {
            $calendarMonth = date('Y-m');
        }
        $monthStart = $calendarMonth . '-01';
        $monthEnd = date('Y-m-t', strtotime($monthStart));
        $lastDay = (int) date('t', strtotime($monthStart));
        $rows = Database::fetchAll('SELECT * FROM meeting_entries ORDER BY meeting_date ASC, start_time ASC, id ASC');
        $calendarRows = [];
        foreach ($rows as $row) {
            $baseDate = (string) ($row['meeting_date'] ?? '');
            if ($baseDate === '') {
                continue;
            }
            $targetDate = $baseDate;
            if ((int) ($row['repeat_monthly'] ?? 0) === 1) {
                $baseDay = (int) date('d', strtotime($baseDate));
                if ($baseDay <= 0) {
                    continue;
                }
                $targetDate = sprintf('%s-%02d', $calendarMonth, min($baseDay, $lastDay));
            }
            if ($targetDate < $monthStart || $targetDate > $monthEnd) {
                continue;
            }
            $calendarRows[] = $this->formatMeetingRow($row, $targetDate);
        }

        usort($calendarRows, function ($a, $b) {
            $left = ($a['calendar_date'] ?? '') . ' ' . ($a['start_time'] ?? '');
            $right = ($b['calendar_date'] ?? '') . ' ' . ($b['start_time'] ?? '');
            return strcmp($left, $right);
        });

        return $calendarRows;
    }

    private function meetingTypeOptions()
    {
        return [
            'offline' => 'Offline',
            'online' => 'Online',
            'hybrid' => 'Hybrid',
        ];
    }

    public function saveMeeting()
    {
        Auth::requireLogin();
        $this->ensureMeetingsTable();

        $id = (int) $this->input('id', 0);
        $meetingName = trim((string) $this->input('meeting_name', ''));
        $meetingDate = trim((string) $this->input('meeting_date', ''));
        $startTime = trim((string) $this->input('start_time', ''));
        $endTime = trim((string) $this->input('end_time', ''));
        $location = trim((string) $this->input('location', ''));
        $meetingType = strtolower(trim((string) $this->input('meeting_type', 'offline')));
        $eventCategory = trim((string) $this->input('event_category', ''));
        $repeatMonthly = isset($_POST['repeat_monthly']) ? 1 : 0;
        $detailText = trim((string) $this->input('detail_text', ''));
        $participantIds = isset($_POST['participant_ids']) ? (array) $_POST['participant_ids'] : [];
        $participantIds = array_values(array_filter(array_map('intval', $participantIds), function ($id) { return $id > 0; }));

        if ($meetingName === '' || $meetingDate === '') {
            flash('error', 'Nama pertemuan dan tanggal wajib diisi.');
            redirect('meetings&create=1' . ($id > 0 ? '&edit=' . $id : ''));
        }

        $participantsText = '';
        if ($participantIds && Database::tableExists('users')) {
            $placeholders = implode(',', array_fill(0, count($participantIds), '?'));
            $names = Database::fetchAll('SELECT name FROM users WHERE id IN (' . $placeholders . ') ORDER BY name ASC', $participantIds);
            $participantsText = implode(', ', array_map(function ($row) { return (string) ($row['name'] ?? ''); }, $names));
        }
        if ($participantsText === '') {
            $participantsText = '-';
        }

        $now = date('Y-m-d H:i:s');
        $payload = [
            'meeting_name' => $meetingName,
            'meeting_date' => $meetingDate,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'location' => $location,
            'meeting_type' => $meetingType !== '' ? $meetingType : 'offline',
            'event_category' => $eventCategory !== '' ? $eventCategory : 'Event',
            'repeat_monthly' => $repeatMonthly,
            'participants_text' => $participantsText,
            'participant_ids' => implode(',', $participantIds),
            'detail_text' => $detailText,
            'notulen_text' => $detailText,
            'updated_at' => $now,
        ];

        if ($id > 0) {
            $payload['id'] = $id;
            Database::execute(
                'UPDATE meeting_entries SET meeting_name = :meeting_name, meeting_date = :meeting_date, start_time = :start_time, end_time = :end_time, location = :location, meeting_type = :meeting_type, event_category = :event_category, repeat_monthly = :repeat_monthly, participants_text = :participants_text, participant_ids = :participant_ids, detail_text = :detail_text, notulen_text = :notulen_text, updated_at = :updated_at WHERE id = :id',
                $payload
            );
            flash('success', 'Rapat berhasil diperbarui.');
        } else {
            $payload['created_at'] = $now;
            Database::execute(
                'INSERT INTO meeting_entries (meeting_name, meeting_date, start_time, end_time, location, meeting_type, event_category, repeat_monthly, participants_text, participant_ids, detail_text, notulen_text, created_at, updated_at)
                 VALUES (:meeting_name, :meeting_date, :start_time, :end_time, :location, :meeting_type, :event_category, :repeat_monthly, :participants_text, :participant_ids, :detail_text, :notulen_text, :created_at, :updated_at)',
                $payload
            );
            flash('success', 'Rapat berhasil ditambahkan.');
        }

        redirect('meetings');
    }

    public function deleteMeeting()
    {
        Auth::requireLogin();
        $this->ensureMeetingsTable();
        $id = (int) $this->input('id', 0);
        if ($id > 0) {
            Database::execute('DELETE FROM meeting_entries WHERE id = :id', ['id' => $id]);
            flash('success', 'Rapat berhasil dihapus.');
        }
        redirect('meetings');
    }



    private function ensureVisitEntriesTable()
    {
        if (Database::isSqlite()) {
            Database::execute('CREATE TABLE IF NOT EXISTS visit_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                employee_id INTEGER NULL,
                employee_name VARCHAR(150) NOT NULL,
                visit_date DATE NOT NULL,
                visit_in_at VARCHAR(40) NULL,
                visit_out_at VARCHAR(40) NULL,
                notes TEXT NULL,
                photo_path VARCHAR(255) NULL,
                latitude VARCHAR(50) NULL,
                longitude VARCHAR(50) NULL,
                status VARCHAR(50) NOT NULL DEFAULT "berlangsung",
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL
            )');
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS visit_entries (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                employee_id INT NULL,
                employee_name VARCHAR(150) NOT NULL,
                visit_date DATE NOT NULL,
                visit_in_at VARCHAR(40) NULL,
                visit_out_at VARCHAR(40) NULL,
                notes TEXT NULL,
                photo_path VARCHAR(255) NULL,
                latitude VARCHAR(50) NULL,
                longitude VARCHAR(50) NULL,
                status VARCHAR(50) NOT NULL DEFAULT 'berlangsung',
                created_at DATETIME NOT NULL,
                updated_at DATETIME NOT NULL,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }

        $row = Database::fetch('SELECT COUNT(*) AS total FROM visit_entries');
        $total = (int) ($row['total'] ?? 0);
        if ($total > 0 || !Database::tableExists('module_entries')) {
            return;
        }

        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal DESC, id DESC', ['slug' => 'visits']);
        foreach ($legacyRows as $legacy) {
            $visitDate = trim((string) ($legacy['tanggal'] ?? '')) ?: date('Y-m-d');
            $createdAt = trim((string) ($legacy['created_at'] ?? '')) ?: date('Y-m-d H:i:s');
            Database::execute('INSERT INTO visit_entries (employee_id, employee_name, visit_date, visit_in_at, visit_out_at, notes, photo_path, latitude, longitude, status, created_at, updated_at)
                VALUES (:employee_id, :employee_name, :visit_date, :visit_in_at, :visit_out_at, :notes, :photo_path, :latitude, :longitude, :status, :created_at, :updated_at)', [
                'employee_id' => null,
                'employee_name' => trim((string) ($legacy['judul'] ?? '')) ?: 'Pegawai',
                'visit_date' => $visitDate,
                'visit_in_at' => $createdAt !== '' ? gmdate('Y-m-d\TH:i:s.000\Z', strtotime($createdAt)) : null,
                'visit_out_at' => null,
                'notes' => trim((string) ($legacy['keterangan'] ?? '')),
                'photo_path' => null,
                'latitude' => null,
                'longitude' => null,
                'status' => trim((string) ($legacy['status'] ?? '')) ?: 'berlangsung',
                'created_at' => $createdAt,
                'updated_at' => trim((string) ($legacy['updated_at'] ?? '')) ?: $createdAt,
            ]);
        }
    }

    private function visitEmployees()
    {
        if (!Database::tableExists('users')) {
            return [];
        }

        $nameColumn = Database::columnExists('users', 'nama') ? 'nama' : (Database::columnExists('users', 'name') ? 'name' : 'username');
        $rows = Database::fetchAll("SELECT id, {$nameColumn} AS label FROM users ORDER BY {$nameColumn} ASC");
        return array_values(array_filter(array_map(function ($row) {
            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '') {
                return null;
            }
            return [
                'id' => (int) ($row['id'] ?? 0),
                'label' => $label,
            ];
        }, $rows)));
    }

    private function visitRows($employeeId = 0, $startDate = '', $endDate = '')
    {
        $this->ensureVisitEntriesTable();
        $sql = 'SELECT * FROM visit_entries WHERE 1=1';
        $params = [];

        if ($employeeId > 0) {
            $sql .= ' AND employee_id = :employee_id';
            $params['employee_id'] = $employeeId;
        }
        if ($startDate !== '') {
            $sql .= ' AND visit_date >= :start_date';
            $params['start_date'] = $startDate;
        }
        if ($endDate !== '') {
            $sql .= ' AND visit_date <= :end_date';
            $params['end_date'] = $endDate;
        }

        $sql .= ' ORDER BY visit_date DESC, id DESC';
        return Database::fetchAll($sql, $params);
    }

    private function visitUploadPath($originalName)
    {
        $dir = public_path('uploads/visits');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $ext = strtolower(pathinfo((string) $originalName, PATHINFO_EXTENSION));
        if ($ext === '') {
            $ext = 'jpg';
        }
        return 'uploads/visits/visit_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    }

    public function saveVisit()
    {
        Auth::requireAdmin();
        $this->ensureVisitEntriesTable();

        $employeeId = (int) ($_POST['employee_id'] ?? 0);
        $employees = $this->visitEmployees();
        $employeeName = '';
        foreach ($employees as $employee) {
            if ((int) $employee['id'] === $employeeId) {
                $employeeName = (string) $employee['label'];
                break;
            }
        }

        if ($employeeName === '') {
            flash('error', 'Silakan pilih nama karyawan.');
            redirect('visits&create=1');
        }

        $notes = trim((string) ($_POST['notes'] ?? ''));
        $latitude = trim((string) ($_POST['latitude'] ?? ''));
        $longitude = trim((string) ($_POST['longitude'] ?? ''));
        $photoPath = '';

        if (!empty($_FILES['photo']['name']) && (int) ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo((string) $_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed, true)) {
                flash('error', 'Format foto harus JPG, PNG, atau WEBP.');
                redirect('visits&create=1');
            }
            $photoPath = $this->visitUploadPath((string) $_FILES['photo']['name']);
            $target = public_path($photoPath);
            if (!@move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
                flash('error', 'Foto kunjungan gagal diunggah.');
                redirect('visits&create=1');
            }
        }

        $now = date('Y-m-d H:i:s');
        Database::execute('INSERT INTO visit_entries (employee_id, employee_name, visit_date, visit_in_at, visit_out_at, notes, photo_path, latitude, longitude, status, created_at, updated_at)
            VALUES (:employee_id, :employee_name, :visit_date, :visit_in_at, :visit_out_at, :notes, :photo_path, :latitude, :longitude, :status, :created_at, :updated_at)', [
            'employee_id' => $employeeId,
            'employee_name' => $employeeName,
            'visit_date' => date('Y-m-d'),
            'visit_in_at' => gmdate('Y-m-d\TH:i:s.000\Z'),
            'visit_out_at' => null,
            'notes' => $notes,
            'photo_path' => $photoPath !== '' ? $photoPath : null,
            'latitude' => $latitude !== '' ? $latitude : null,
            'longitude' => $longitude !== '' ? $longitude : null,
            'status' => 'berlangsung',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        flash('success', 'Data kunjungan berhasil ditambahkan.');
        redirect('visits');
    }

    private function exportVisitsCsv($rows, $employeeId = 0, $startDate = '', $endDate = '')
    {

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $exportRows[] = [
                $index + 1,
                $row['employee_name'] ?? '-',
                $row['visit_date'] ?? '-',
                $row['visit_in_at'] ?? '-',
                $row['visit_out_at'] ?? '-',
                $row['status'] ?? '-',
                $row['notes'] ?? '-',
            ];
        }

        ExportHelper::downloadExcel(
            'kunjungan-' . date('Ymd-His') . '.xlsx',
            'Data Kunjungan',
            ['No', 'Nama', 'Tanggal', 'Visit In', 'Visit Out', 'Status', 'Keterangan'],
            $exportRows,
            [
                'meta' => [
                    'Filter Pegawai' => $employeeId > 0 ? (string) $employeeId : 'Semua Pegawai',
                    'Tanggal Mulai' => $startDate !== '' ? $startDate : '-',
                    'Tanggal Akhir' => $endDate !== '' ? $endDate : '-',
                ],
                'empty_message' => 'Belum ada data kunjungan untuk filter yang dipilih.',
            ]
        );
}



    private function ensureReimbursementTable()
    {
        if (Database::tableExists('reimbursement_entries')) {
            return;
        }

        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS reimbursement_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                submission_number VARCHAR(60) NOT NULL,
                employee_id INTEGER NULL,
                employee_name VARCHAR(150) NOT NULL,
                reimbursement_date DATE NOT NULL,
                event_name VARCHAR(190) NULL,
                category_name VARCHAR(150) NULL,
                status VARCHAR(50) NOT NULL DEFAULT 'menunggu approval',
                amount_per_unit INTEGER NOT NULL DEFAULT 0,
                qty INTEGER NOT NULL DEFAULT 1,
                total_amount INTEGER NOT NULL DEFAULT 0,
                partner_names TEXT NULL,
                remaining_amount INTEGER NOT NULL DEFAULT 0,
                file_path VARCHAR(255) NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS reimbursement_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            submission_number VARCHAR(60) NOT NULL,
            employee_id BIGINT UNSIGNED NULL,
            employee_name VARCHAR(150) NOT NULL,
            reimbursement_date DATE NOT NULL,
            event_name VARCHAR(190) NULL,
            category_name VARCHAR(150) NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'menunggu approval',
            amount_per_unit INT NOT NULL DEFAULT 0,
            qty INT NOT NULL DEFAULT 1,
            total_amount INT NOT NULL DEFAULT 0,
            partner_names TEXT NULL,
            remaining_amount INT NOT NULL DEFAULT 0,
            file_path VARCHAR(255) NULL,
            notes TEXT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_reimbursement_date (reimbursement_date),
            KEY idx_reimbursement_employee (employee_id),
            KEY idx_reimbursement_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function migrateReimbursementsFromModuleEntries()
    {
        $this->ensureReimbursementTable();
        if (!Database::tableExists('module_entries')) {
            return;
        }

        $exists = Database::fetch('SELECT id FROM reimbursement_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }

        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal DESC, id DESC', ['slug' => 'reimbursements']);
        foreach ($legacyRows as $index => $row) {
            $now = date('Y-m-d H:i:s');
            $qty = 1;
            $amount = 0;
            $total = $amount * $qty;
            Database::execute(
                'INSERT INTO reimbursement_entries (submission_number, employee_name, reimbursement_date, event_name, category_name, status, amount_per_unit, qty, total_amount, partner_names, remaining_amount, file_path, notes, created_at, updated_at)
                 VALUES (:submission_number, :employee_name, :reimbursement_date, :event_name, :category_name, :status, :amount_per_unit, :qty, :total_amount, :partner_names, :remaining_amount, :file_path, :notes, :created_at, :updated_at)',
                [
                    'submission_number' => 'RB-' . date('Y') . '-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                    'employee_name' => trim((string) ($row['judul'] ?? '')) ?: 'Pegawai',
                    'reimbursement_date' => trim((string) ($row['tanggal'] ?? '')) ?: date('Y-m-d'),
                    'event_name' => trim((string) ($row['kategori'] ?? '')),
                    'category_name' => trim((string) ($row['kategori'] ?? '')),
                    'status' => strtolower(trim((string) ($row['status'] ?? 'menunggu approval'))) ?: 'menunggu approval',
                    'amount_per_unit' => $amount,
                    'qty' => $qty,
                    'total_amount' => $total,
                    'partner_names' => '',
                    'remaining_amount' => $total,
                    'file_path' => null,
                    'notes' => trim((string) ($row['keterangan'] ?? '')),
                    'created_at' => $row['created_at'] ?: $now,
                    'updated_at' => $row['updated_at'] ?: $now,
                ]
            );
        }
    }

    private function reimbursementEmployees()
    {
        if (!Database::tableExists('users')) {
            return [];
        }
        return Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
    }

    private function reimbursementCategoryOptions()
    {
        $options = [];
        if (Database::tableExists('reimbursement_category_entries')) {
            $rows = Database::fetchAll('SELECT category_name, status FROM reimbursement_category_entries ORDER BY category_name ASC');
            foreach ($rows as $row) {
                $status = strtolower(trim((string) ($row['status'] ?? 'aktif')));
                if ($status === 'non-aktif' || $status === 'nonaktif' || $status === 'inactive') {
                    continue;
                }
                $name = trim((string) ($row['category_name'] ?? ''));
                if ($name !== '') {
                    $options[] = $name;
                }
            }
        }
        if (!$options) {
            $options = [
                'Transport',
                'Makan & Minum',
                'Akomodasi',
                'Operasional',
                'Pelatihan',
                'Lain-lain',
            ];
        }
        return array_values(array_unique($options));
    }

    private function reimbursementRows($search = '')
    {
        $this->ensureReimbursementTable();
        $this->migrateReimbursementsFromModuleEntries();

        $sql = 'SELECT * FROM reimbursement_entries WHERE 1 = 1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (LOWER(employee_name) LIKE :search OR LOWER(event_name) LIKE :search OR LOWER(category_name) LIKE :search)';
            $params['search'] = '%' . strtolower($search) . '%';
        }
        $sql .= ' ORDER BY reimbursement_date DESC, id DESC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $row['amount_label'] = 'Rp ' . number_format((int) ($row['amount_per_unit'] ?? 0), 0, ',', '.');
            $row['total_label'] = 'Rp ' . number_format((int) ($row['total_amount'] ?? 0), 0, ',', '.');
            $row['remaining_label'] = 'Rp ' . number_format((int) ($row['remaining_amount'] ?? 0), 0, ',', '.');
            $status = strtolower(trim((string) ($row['status'] ?? 'menunggu approval')));
            $statusMap = [
                'menunggu approval' => 'Menunggu Approval',
                'disetujui' => 'Disetujui',
                'ditolak' => 'Ditolak',
                'dibayar' => 'Dibayar',
            ];
            $row['status_label'] = $statusMap[$status] ?? ucwords($status);
        }
        unset($row);
        return $rows;
    }

    private function reimbursementSummary($rows)
    {
        $summary = [
            'total_reimbursement' => 0,
            'total_sisa' => 0,
            'waiting_approval' => 0,
        ];
        foreach ($rows as $row) {
            $summary['total_reimbursement'] += (int) ($row['total_amount'] ?? 0);
            $summary['total_sisa'] += (int) ($row['remaining_amount'] ?? 0);
            if (strtolower(trim((string) ($row['status'] ?? ''))) === 'menunggu approval') {
                $summary['waiting_approval']++;
            }
        }
        return $summary;
    }

    private function exportReimbursementCsv($rows)
    {

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $exportRows[] = [
                $index + 1,
                $row['reimbursement_date'] ?? '-',
                $row['employee_name'] ?? '-',
                $row['event_name'] ?? '-',
                $row['category_name'] ?? '-',
                $row['status_label'] ?? '-',
                $row['amount_label'] ?? 'Rp 0',
                $row['qty'] ?? 0,
                $row['total_label'] ?? 'Rp 0',
                $row['partner_names'] ?? '-',
                $row['remaining_label'] ?? 'Rp 0',
                $row['file_path'] ?? '-',
            ];
        }

        ExportHelper::downloadExcel(
            'reimbursement-' . date('Ymd-His') . '.xlsx',
            'Data Reimbursement',
            ['No', 'Tanggal', 'Nama', 'Event', 'Kategori', 'Status', 'Jumlah', 'Qty', 'Total', 'Partner', 'Sisa', 'File'],
            $exportRows,
            ['empty_message' => 'Belum ada data reimbursement untuk diexport.']
        );
}

    private function reimbursementUploadRelativePath($extension)
    {
        $dir = public_path('uploads/reimbursements');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        return 'uploads/reimbursements/reimbursement_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    }

    public function saveReimbursement()
    {
        Auth::requireLogin();
        $this->ensureReimbursementTable();

        $employeeId = (int) $this->input('employee_id', 0);
        $employeeName = trim((string) $this->input('employee_name', ''));
        if ($employeeId > 0 && Database::tableExists('users')) {
            $employee = Database::fetch('SELECT id, name FROM users WHERE id = :id LIMIT 1', ['id' => $employeeId]);
            if ($employee) {
                $employeeName = trim((string) ($employee['name'] ?? ''));
            }
        }
        $reimbursementDate = trim((string) $this->input('reimbursement_date', ''));
        $categoryName = trim((string) $this->input('category_name', ''));
        $eventName = trim((string) $this->input('event_name', ''));
        $amountPerUnit = (int) preg_replace('/[^0-9]/', '', (string) $this->input('amount_per_unit', '0'));
        $qty = max(1, (int) preg_replace('/[^0-9]/', '', (string) $this->input('qty', '1')));
        $notes = trim((string) $this->input('notes', ''));
        $status = strtolower(trim((string) $this->input('status', 'menunggu approval')));
        $partnerNames = array_filter(array_map('trim', (array) ($_POST['partners'] ?? [])));
        if (!$partnerNames) {
            $partnerRaw = trim((string) $this->input('partner_names', ''));
            if ($partnerRaw !== '') {
                $partnerNames = array_filter(array_map('trim', preg_split('/[,
]+/', $partnerRaw)));
            }
        }
        $partnerNamesText = implode(', ', $partnerNames);

        if ($employeeName === '' || $reimbursementDate === '' || $categoryName === '') {
            flash('error', 'Nama pegawai, tanggal, dan kategori wajib diisi.');
            redirect('reimbursements&create=1');
        }

        $filePath = null;
        if (!empty($_FILES['attachment']['name'] ?? '')) {
            $name = (string) $_FILES['attachment']['name'];
            $tmp = (string) ($_FILES['attachment']['tmp_name'] ?? '');
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($ext, $allowed, true) || $tmp === '' || !is_uploaded_file($tmp)) {
                flash('error', 'Lampiran harus berupa PDF, JPG, JPEG, atau PNG.');
                redirect('reimbursements&create=1');
            }
            $relative = $this->reimbursementUploadRelativePath($ext);
            $target = public_path($relative);
            if (!@move_uploaded_file($tmp, $target)) {
                flash('error', 'Lampiran bukti gagal diupload.');
                redirect('reimbursements&create=1');
            }
            $filePath = $relative;
        }

        $totalAmount = $amountPerUnit * $qty;
        $remainingAmount = $totalAmount;
        $lastIdRow = Database::fetch('SELECT id FROM reimbursement_entries ORDER BY id DESC LIMIT 1');
        $nextNumber = (int) ($lastIdRow['id'] ?? 0) + 1;
        $submissionNumber = 'RB-' . date('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        $now = date('Y-m-d H:i:s');

        Database::execute(
            'INSERT INTO reimbursement_entries (submission_number, employee_id, employee_name, reimbursement_date, event_name, category_name, status, amount_per_unit, qty, total_amount, partner_names, remaining_amount, file_path, notes, created_at, updated_at)
             VALUES (:submission_number, :employee_id, :employee_name, :reimbursement_date, :event_name, :category_name, :status, :amount_per_unit, :qty, :total_amount, :partner_names, :remaining_amount, :file_path, :notes, :created_at, :updated_at)',
            [
                'submission_number' => $submissionNumber,
                'employee_id' => $employeeId > 0 ? $employeeId : null,
                'employee_name' => $employeeName,
                'reimbursement_date' => $reimbursementDate,
                'event_name' => $eventName,
                'category_name' => $categoryName,
                'status' => in_array($status, ['menunggu approval', 'disetujui', 'ditolak', 'dibayar'], true) ? $status : 'menunggu approval',
                'amount_per_unit' => $amountPerUnit,
                'qty' => $qty,
                'total_amount' => $totalAmount,
                'partner_names' => $partnerNamesText,
                'remaining_amount' => $remainingAmount,
                'file_path' => $filePath,
                'notes' => $notes,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        flash('success', 'Pengajuan reimbursement berhasil disimpan.');
        redirect('reimbursements');
    }

    private function ensureCashAdvanceTable()
    {
        if (Database::tableExists('cash_advance_entries')) {
            return;
        }

        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS cash_advance_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                employee_id INTEGER NULL,
                employee_name VARCHAR(150) NOT NULL,
                advance_date DATE NOT NULL,
                amount INTEGER NOT NULL DEFAULT 0,
                purpose_text TEXT NULL,
                status VARCHAR(50) NOT NULL DEFAULT 'diajukan',
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
            return;
        }

        Database::execute("CREATE TABLE IF NOT EXISTS cash_advance_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            employee_id BIGINT UNSIGNED NULL,
            employee_name VARCHAR(150) NOT NULL,
            advance_date DATE NOT NULL,
            amount INT NOT NULL DEFAULT 0,
            purpose_text TEXT NULL,
            status VARCHAR(50) NOT NULL DEFAULT 'diajukan',
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_cash_advance_date (advance_date),
            KEY idx_cash_advance_status (status),
            KEY idx_cash_advance_employee (employee_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    private function migrateCashAdvanceFromModuleEntries()
    {
        $this->ensureCashAdvanceTable();
        if (!Database::tableExists('module_entries')) {
            return;
        }

        $exists = Database::fetch('SELECT id FROM cash_advance_entries ORDER BY id ASC LIMIT 1');
        if ($exists) {
            return;
        }

        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal ASC, id ASC', ['slug' => 'cash-advance']);
        foreach ($legacyRows as $row) {
            $now = date('Y-m-d H:i:s');
            Database::execute(
                'INSERT INTO cash_advance_entries (employee_name, advance_date, amount, purpose_text, status, created_at, updated_at)
                 VALUES (:employee_name, :advance_date, :amount, :purpose_text, :status, :created_at, :updated_at)',
                [
                    'employee_name' => trim((string) ($row['judul'] ?? '')) ?: 'Pegawai',
                    'advance_date' => trim((string) ($row['tanggal'] ?? '')) ?: date('Y-m-d'),
                    'amount' => 0,
                    'purpose_text' => trim((string) ($row['keterangan'] ?? '')),
                    'status' => strtolower(trim((string) ($row['status'] ?? 'diajukan'))) ?: 'diajukan',
                    'created_at' => $row['created_at'] ?: $now,
                    'updated_at' => $row['updated_at'] ?: $now,
                ]
            );
        }
    }

    private function cashAdvanceEmployees()
    {
        if (!Database::tableExists('users')) {
            return [];
        }

        return Database::fetchAll('SELECT id, name FROM users ORDER BY name ASC');
    }

    private function cashAdvanceRows($search = '', $status = '')
    {
        $this->ensureCashAdvanceTable();
        $this->migrateCashAdvanceFromModuleEntries();

        $sql = 'SELECT * FROM cash_advance_entries WHERE 1 = 1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND LOWER(employee_name) LIKE :search';
            $params['search'] = '%' . strtolower($search) . '%';
        }

        if ($status !== '' && $status !== 'all') {
            $sql .= ' AND LOWER(status) = :status';
            $params['status'] = strtolower($status);
        }

        $sql .= ' ORDER BY advance_date DESC, id DESC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $row['amount_label'] = 'Rp ' . number_format((int) ($row['amount'] ?? 0), 0, ',', '.');
            $statusValue = strtolower(trim((string) ($row['status'] ?? 'diajukan')));
            $statusMap = [
                'diajukan' => 'Diajukan',
                'disetujui' => 'Disetujui',
                'lunas' => 'Lunas',
                'ditolak' => 'Ditolak',
            ];
            $row['status_label'] = $statusMap[$statusValue] ?? ucfirst($statusValue);
        }
        unset($row);
        return $rows;
    }

    private function cashAdvanceStatusOptions()
    {
        return [
            'all' => 'Semua Status',
            'diajukan' => 'Diajukan',
            'disetujui' => 'Disetujui',
            'lunas' => 'Lunas',
            'ditolak' => 'Ditolak',
        ];
    }

    private function exportCashAdvanceCsv($rows)
    {

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $exportRows[] = [
                $index + 1,
                $row['employee_name'] ?? '-',
                $row['advance_date'] ?? '-',
                $row['amount_label'] ?? 'Rp 0',
                $row['purpose_text'] ?? '-',
                $row['status_label'] ?? '-',
            ];
        }

        ExportHelper::downloadExcel(
            'kasbon-' . date('Ymd-His') . '.xlsx',
            'Data Kasbon',
            ['No', 'Nama', 'Tanggal', 'Total', 'Keperluan', 'Status'],
            $exportRows,
            ['empty_message' => 'Belum ada data kasbon untuk diexport.']
        );
}

    public function saveCashAdvance()
    {
        Auth::requireLogin();
        $this->ensureCashAdvanceTable();

        $employeeId = (int) $this->input('employee_id', 0);
        $advanceDate = trim((string) $this->input('advance_date', ''));
        $amountRaw = preg_replace('/[^0-9]/', '', (string) $this->input('amount', '0'));
        $amount = (int) $amountRaw;
        $purposeText = trim((string) $this->input('purpose_text', ''));
        $status = strtolower(trim((string) $this->input('status', 'diajukan')));
        $employeeName = trim((string) $this->input('employee_name', ''));

        if ($employeeId > 0 && Database::tableExists('users')) {
            $employee = Database::fetch('SELECT id, name FROM users WHERE id = :id LIMIT 1', ['id' => $employeeId]);
            if ($employee) {
                $employeeName = trim((string) ($employee['name'] ?? ''));
            }
        }

        if ($employeeName === '' || $advanceDate === '' || $amount <= 0) {
            flash('error', 'Nama pegawai, tanggal, dan nominal wajib diisi dengan benar.');
            redirect('cash-advance&create=1');
        }

        $now = date('Y-m-d H:i:s');
        Database::execute(
            'INSERT INTO cash_advance_entries (employee_id, employee_name, advance_date, amount, purpose_text, status, created_at, updated_at)
             VALUES (:employee_id, :employee_name, :advance_date, :amount, :purpose_text, :status, :created_at, :updated_at)',
            [
                'employee_id' => $employeeId > 0 ? $employeeId : null,
                'employee_name' => $employeeName,
                'advance_date' => $advanceDate,
                'amount' => $amount,
                'purpose_text' => $purposeText,
                'status' => in_array($status, ['diajukan', 'disetujui', 'lunas', 'ditolak'], true) ? $status : 'diajukan',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        flash('success', 'Data kasbon berhasil disimpan.');
        redirect('cash-advance');
    }

    private function taxMonthOptions()
    {
        return [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];
    }

    private function taxMonthTokens($month)
    {
        $month = trim((string) $month);
        if ($month === '') {
            return [];
        }

        $map = $this->taxMonthOptions();
        $normalized = null;
        if (isset($map[$month])) {
            $normalized = $month;
        } elseif (ctype_digit($month)) {
            $normalized = str_pad($month, 2, '0', STR_PAD_LEFT);
        } else {
            foreach ($map as $num => $label) {
                if (strtolower($label) === strtolower($month)) {
                    $normalized = $num;
                    break;
                }
            }
        }

        if ($normalized === null || !isset($map[$normalized])) {
            return [$month];
        }

        $english = [
            '01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April',
            '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August',
            '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December',
        ];

        return array_values(array_unique([
            $normalized,
            ltrim($normalized, '0'),
            $map[$normalized],
            $english[$normalized],
            strtolower($map[$normalized]),
            strtolower($english[$normalized]),
        ]));
    }

    private function taxStatusPtkpLabel($statusId)
    {
        $map = [
            1 => 'TK0',
            2 => 'K0',
            3 => 'K1',
            4 => 'K2',
            5 => 'K3',
            6 => 'TK1',
            7 => 'TK2',
            8 => 'TK3',
        ];
        return $map[(int) $statusId] ?? 'TK0';
    }

    private function taxRows($month = '', $year = '', $search = '', $page = 1, $perPage = 10)
    {
        if (!Database::tableExists('payrolls') || !Database::tableExists('users')) {
            return [
                'rows' => [],
                'total' => 0,
                'page' => 1,
                'per_page' => $perPage,
                'last_page' => 1,
            ];
        }

        $page = max(1, (int) $page);
        $perPage = max(1, (int) $perPage);
        $params = [];
        $conditions = ['1 = 1'];

        $monthTokens = $this->taxMonthTokens($month);
        if ($monthTokens) {
            $monthParts = [];
            foreach ($monthTokens as $index => $token) {
                $key = 'month_' . $index;
                $monthParts[] = 'LOWER(CAST(p.bulan AS CHAR)) = LOWER(:' . $key . ')';
                $params[$key] = $token;
            }
            $conditions[] = '(' . implode(' OR ', $monthParts) . ')';
        }

        if ($year !== '') {
            $conditions[] = 'CAST(p.tahun AS CHAR) = :tax_year';
            $params['tax_year'] = (string) $year;
        }

        if ($search !== '') {
            $conditions[] = '(u.name LIKE :search OR COALESCE(u.username, "") LIKE :search OR COALESCE(u.email, "") LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $where = implode(' AND ', $conditions);
        $totalRow = Database::fetch('SELECT COUNT(*) AS total FROM payrolls p LEFT JOIN users u ON u.id = p.user_id WHERE ' . $where, $params);
        $total = (int) ($totalRow['total'] ?? 0);
        $lastPage = max(1, (int) ceil($total / $perPage));
        if ($page > $lastPage) {
            $page = $lastPage;
        }
        $offset = ($page - 1) * $perPage;

        $orderSql = Database::isSqlite()
            ? ' ORDER BY CAST(p.tahun AS INTEGER) DESC, p.id DESC'
            : ' ORDER BY p.tahun+0 DESC, p.id DESC';

        $sql = 'SELECT p.*, u.name AS employee_name, u.username, u.email, u.npwp, u.status_pajak_id
                FROM payrolls p
                LEFT JOIN users u ON u.id = p.user_id
                WHERE ' . $where . $orderSql . ' LIMIT ' . (int) $perPage . ' OFFSET ' . (int) $offset;
        $rows = Database::fetchAll($sql, $params);

        $monthMap = $this->taxMonthOptions();
        foreach ($rows as &$row) {
            $bulan = trim((string) ($row['bulan'] ?? ''));
            if (isset($monthMap[str_pad($bulan, 2, '0', STR_PAD_LEFT)])) {
                $bulan = $monthMap[str_pad($bulan, 2, '0', STR_PAD_LEFT)];
            }
            $bruto = (float) ($row['total_penjumlahan'] ?? 0);
            if ($bruto <= 0) {
                $bruto = (float) ($row['gaji_pokok'] ?? 0);
            }
            $nettoSebulan = (float) ($row['grand_total'] ?? 0);
            if ($nettoSebulan <= 0) {
                $nettoSebulan = max(0, $bruto - (float) ($row['total_pengurangan'] ?? 0));
            }
            $nettoSetahun = $nettoSebulan * 12;
            $taxStatus = trim((string) ($row['npwp'] ?? '')) !== '' ? 'NPWP' : 'NON NPWP';
            $ptkp = $this->taxStatusPtkpLabel($row['status_pajak_id'] ?? 0);
            $pph21 = max(0, round($nettoSetahun * 0.05 / 12));

            $row['employee_name'] = trim((string) ($row['employee_name'] ?? '')) ?: 'Pegawai';
            $row['bulan_label'] = $bulan !== '' ? $bulan : '-';
            $row['tahun_label'] = trim((string) ($row['tahun'] ?? '')) ?: '-';
            $row['tax_status_label'] = $taxStatus;
            $row['gross_income'] = $bruto;
            $row['net_income_month'] = $nettoSebulan;
            $row['net_income_year'] = $nettoSetahun;
            $row['ptkp_label'] = $ptkp;
            $row['pph21_amount'] = $pph21;
        }
        unset($row);

        return [
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'last_page' => $lastPage,
        ];
    }

    private function taxYearOptions()
    {
        $years = [];
        if (Database::tableExists('payrolls')) {
            foreach (Database::fetchAll('SELECT DISTINCT tahun FROM payrolls WHERE tahun IS NOT NULL AND tahun != "" ORDER BY tahun DESC') as $row) {
                $label = trim((string) ($row['tahun'] ?? ''));
                if ($label !== '') {
                    $years[] = $label;
                }
            }
        }
        $current = date('Y');
        for ($y = (int) $current + 1; $y >= (int) $current - 3; $y--) {
            $years[] = (string) $y;
        }
        $years = array_values(array_unique($years));
        rsort($years, SORT_NATURAL);
        return $years;
    }

    private function exportTaxCsv(array $rows)
    {

        $exportRows = [];
        foreach ($rows as $index => $row) {
            $exportRows[] = [
                $index + 1,
                $row['employee_name'] ?? '-',
                $row['bulan_label'] ?? '-',
                $row['tahun_label'] ?? '-',
                $row['tax_status_label'] ?? '-',
                $row['gross_income'] ?? 0,
                $row['net_income_month'] ?? 0,
                $row['net_income_year'] ?? 0,
                $row['ptkp_label'] ?? '-',
                $row['pph21_amount'] ?? 0,
            ];
        }

        ExportHelper::downloadExcel(
            'pajak-export-' . date('Ymd-His') . '.xlsx',
            'Data Pajak',
            ['No', 'Nama Pegawai', 'Bulan', 'Tahun', 'Status Pajak', 'Penghasilan Bruto', 'Penghasilan Netto Sebulan', 'Penghasilan Netto Setahun', 'PTKP', 'PPh21'],
            $exportRows,
            ['empty_message' => 'Belum ada data pajak untuk diexport.']
        );
}

    private function ensureFinanceRequestEntriesTable()
    {
        if (Database::tableExists('finance_request_entries')) {
            return;
        }

        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS finance_request_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                request_number VARCHAR(80) NULL,
                employee_id INTEGER NULL,
                employee_name VARCHAR(150) NULL,
                request_date DATE NULL,
                item_name VARCHAR(180) NULL,
                items_count INTEGER NOT NULL DEFAULT 1,
                total_amount REAL NOT NULL DEFAULT 0,
                status VARCHAR(50) NOT NULL DEFAULT 'Diajukan',
                notes TEXT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS finance_request_entries (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                request_number VARCHAR(80) NULL,
                employee_id INT NULL,
                employee_name VARCHAR(150) NULL,
                request_date DATE NULL,
                item_name VARCHAR(180) NULL,
                items_count INT NOT NULL DEFAULT 1,
                total_amount DECIMAL(18,2) NOT NULL DEFAULT 0,
                status VARCHAR(50) NOT NULL DEFAULT 'Diajukan',
                notes TEXT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        if (Database::tableExists('module_entries')) {
            $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal DESC, id DESC', ['slug' => 'finance-requests']);
            foreach ($legacyRows as $row) {
                Database::execute('INSERT INTO finance_request_entries (request_number, employee_name, request_date, item_name, items_count, total_amount, status, notes) VALUES (:request_number, :employee_name, :request_date, :item_name, :items_count, :total_amount, :status, :notes)', [
                    'request_number' => $row['judul'] ?: ('PK-' . str_pad((string) ($row['id'] ?? 0), 5, '0', STR_PAD_LEFT)),
                    'employee_name' => $row['kategori'] ?: 'Super Admin',
                    'request_date' => $row['tanggal'] ?: date('Y-m-d'),
                    'item_name' => $row['judul'] ?: 'Pengajuan Keuangan',
                    'items_count' => 1,
                    'total_amount' => 0,
                    'status' => $row['status'] ?: 'Diajukan',
                    'notes' => $row['keterangan'] ?: '',
                ]);
            }
        }
    }

    private function financeRequestUserNameColumn()
    {
        foreach (['name', 'nama', 'full_name', 'username'] as $column) {
            if (Database::columnExists('users', $column)) {
                return $column;
            }
        }

        return null;
    }

    private function financeRequestEmployees()
    {
        if (Database::tableExists('users')) {
            $nameColumn = $this->financeRequestUserNameColumn();
            if ($nameColumn) {
                $rows = Database::fetchAll('SELECT id, ' . $nameColumn . ' AS employee_name FROM users ORDER BY ' . $nameColumn . ' ASC');
                if ($rows) {
                    return array_map(function ($row) {
                        return [
                            'id' => (int) ($row['id'] ?? 0),
                            'employee_name' => trim((string) ($row['employee_name'] ?? '')),
                        ];
                    }, $rows);
                }
            }
        }

        return [['id' => 0, 'employee_name' => 'Super Admin']];
    }

    private function financeRequestStatusOptions()
    {
        return ['all' => 'Semua Status', 'Diajukan' => 'Diajukan', 'Review' => 'Review', 'Disetujui' => 'Disetujui', 'Ditolak' => 'Ditolak'];
    }

    private function financeRequestRows($search = '', $status = 'all')
    {
        $this->ensureFinanceRequestEntriesTable();
        $sql = 'SELECT * FROM finance_request_entries WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (request_number LIKE :q OR employee_name LIKE :q OR item_name LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        if ($status !== '' && strtolower($status) !== 'all') {
            $sql .= ' AND LOWER(status) = LOWER(:status)';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY request_date DESC, id DESC';
        $rows = Database::fetchAll($sql, $params);
        if (!$rows) {
            return [];
        }
        return array_map(function ($row) {
            $row['items_count'] = (int) ($row['items_count'] ?? 0);
            $row['total_amount'] = (float) ($row['total_amount'] ?? 0);
            return $row;
        }, $rows);
    }


    private function ensureTargetDetailTable()
    {
        if (Database::tableExists('performance_target_detail_entries')) {
            return;
        }

        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS performance_target_detail_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                target_number VARCHAR(100) NOT NULL,
                employee_name VARCHAR(150) NULL,
                job_title VARCHAR(150) NULL,
                target_title VARCHAR(190) NULL,
                personal_target DECIMAL(18,2) NULL DEFAULT 0,
                sales_amount DECIMAL(18,2) NULL DEFAULT 0,
                remaining_amount DECIMAL(18,2) NULL DEFAULT 0,
                remaining_percent DECIMAL(10,2) NULL DEFAULT 0,
                achieved_percent DECIMAL(10,2) NULL DEFAULT 0,
                grade_value VARCHAR(20) NULL DEFAULT 'P',
                bonus_personal DECIMAL(18,2) NULL DEFAULT 0,
                bonus_team DECIMAL(18,2) NULL DEFAULT 0,
                bonus_jackpot DECIMAL(18,2) NULL DEFAULT 0,
                start_date DATE NULL,
                end_date DATE NULL,
                notes TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS performance_target_detail_entries (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                target_number VARCHAR(100) NOT NULL,
                employee_name VARCHAR(150) NULL,
                job_title VARCHAR(150) NULL,
                target_title VARCHAR(190) NULL,
                personal_target DECIMAL(18,2) NULL DEFAULT 0,
                sales_amount DECIMAL(18,2) NULL DEFAULT 0,
                remaining_amount DECIMAL(18,2) NULL DEFAULT 0,
                remaining_percent DECIMAL(10,2) NULL DEFAULT 0,
                achieved_percent DECIMAL(10,2) NULL DEFAULT 0,
                grade_value VARCHAR(20) NULL DEFAULT 'P',
                bonus_personal DECIMAL(18,2) NULL DEFAULT 0,
                bonus_team DECIMAL(18,2) NULL DEFAULT 0,
                bonus_jackpot DECIMAL(18,2) NULL DEFAULT 0,
                start_date DATE NULL,
                end_date DATE NULL,
                notes LONGTEXT NULL,
                created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_target_detail_dates (start_date, end_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    private function seedTargetDetailRows()
    {
        $this->ensureTargetDetailTable();
        $countRow = Database::fetch('SELECT COUNT(*) AS total FROM performance_target_detail_entries');
        if ((int) ($countRow['total'] ?? 0) > 0) {
            return;
        }

        $samples = [
            [
                'target_number' => 'tj/100',
                'employee_name' => 'Devalbar',
                'job_title' => 'Dokter',
                'target_title' => '-',
                'personal_target' => 100,
                'sales_amount' => 0,
                'remaining_amount' => 100,
                'remaining_percent' => 100,
                'achieved_percent' => 0,
                'grade_value' => 'P',
                'bonus_personal' => 0,
                'bonus_team' => 0,
                'bonus_jackpot' => 0,
                'start_date' => '2026-03-01',
                'end_date' => '2026-03-13',
                'notes' => '',
            ],
            [
                'target_number' => 'tj/100',
                'employee_name' => 'testingff',
                'job_title' => 'Content creator',
                'target_title' => '-',
                'personal_target' => 5000,
                'sales_amount' => 0,
                'remaining_amount' => 5000,
                'remaining_percent' => 100,
                'achieved_percent' => 0,
                'grade_value' => 'P',
                'bonus_personal' => 0,
                'bonus_team' => 0,
                'bonus_jackpot' => 0,
                'start_date' => '2026-03-01',
                'end_date' => '2026-03-13',
                'notes' => '',
            ],
        ];

        foreach ($samples as $row) {
            Database::execute('INSERT INTO performance_target_detail_entries (target_number, employee_name, job_title, target_title, personal_target, sales_amount, remaining_amount, remaining_percent, achieved_percent, grade_value, bonus_personal, bonus_team, bonus_jackpot, start_date, end_date, notes, created_at, updated_at) VALUES (:target_number, :employee_name, :job_title, :target_title, :personal_target, :sales_amount, :remaining_amount, :remaining_percent, :achieved_percent, :grade_value, :bonus_personal, :bonus_team, :bonus_jackpot, :start_date, :end_date, :notes, :created_at, :updated_at)', [
                'target_number' => $row['target_number'],
                'employee_name' => $row['employee_name'],
                'job_title' => $row['job_title'],
                'target_title' => $row['target_title'],
                'personal_target' => $row['personal_target'],
                'sales_amount' => $row['sales_amount'],
                'remaining_amount' => $row['remaining_amount'],
                'remaining_percent' => $row['remaining_percent'],
                'achieved_percent' => $row['achieved_percent'],
                'grade_value' => $row['grade_value'],
                'bonus_personal' => $row['bonus_personal'],
                'bonus_team' => $row['bonus_team'],
                'bonus_jackpot' => $row['bonus_jackpot'],
                'start_date' => $row['start_date'],
                'end_date' => $row['end_date'],
                'notes' => $row['notes'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function performanceTargetMasterOptions()
    {
        $this->ensurePerformanceTargetTable();
        $this->seedPerformanceTargets();
        $rows = Database::fetchAll('SELECT target_number, team_bonus, jackpot_value, start_date, end_date FROM performance_target_entries ORDER BY id ASC');
        if (!$rows) {
            return [];
        }
        return array_map(function ($row) {
            return [
                'target_number' => trim((string) ($row['target_number'] ?? '')),
                'team_bonus' => (float) ($row['team_bonus'] ?? 0),
                'jackpot_value' => (float) ($row['jackpot_value'] ?? 0),
                'start_date' => (string) ($row['start_date'] ?? ''),
                'end_date' => (string) ($row['end_date'] ?? ''),
            ];
        }, $rows);
    }

    private function targetDetailRows($search = '')
    {
        $this->ensureTargetDetailTable();
        $this->seedTargetDetailRows();

        $sql = 'SELECT * FROM performance_target_detail_entries WHERE 1 = 1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (employee_name LIKE :q OR target_number LIKE :q OR target_title LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY id ASC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $row['employee_name'] = trim((string) ($row['employee_name'] ?? '')) ?: '-';
            $row['job_title'] = trim((string) ($row['job_title'] ?? '')) ?: '-';
            $row['target_title'] = trim((string) ($row['target_title'] ?? '')) ?: '—';
            $row['target_number'] = trim((string) ($row['target_number'] ?? '')) ?: '-';
            $row['personal_target_label'] = 'Rp ' . number_format((float) ($row['personal_target'] ?? 0), 0, ',', '.');
            $row['sales_amount_label'] = 'Rp ' . number_format((float) ($row['sales_amount'] ?? 0), 0, ',', '.');
            $row['remaining_amount_label'] = 'Rp ' . number_format((float) ($row['remaining_amount'] ?? 0), 0, ',', '.');
            $row['remaining_percent_label'] = number_format((float) ($row['remaining_percent'] ?? 0), 2, ',', '.') . '%';
            $row['achieved_percent_label'] = number_format((float) ($row['achieved_percent'] ?? 0), 2, ',', '.') . '%';
            $row['employee_initial'] = strtoupper(substr($row['employee_name'], 0, 1));
            $row['grade_value'] = trim((string) ($row['grade_value'] ?? 'P')) ?: 'P';
            $row['start_date_label'] = !empty($row['start_date']) ? date('j/n/Y', strtotime((string) $row['start_date'])) : '-';
            $row['end_date_label'] = !empty($row['end_date']) ? date('j/n/Y', strtotime((string) $row['end_date'])) : '-';
        }
        unset($row);
        return $rows;
    }

    public function saveTargetDetail()
    {
        Auth::requireLogin();
        $this->ensureTargetDetailTable();

        $employeeName = trim((string) ($_POST['employee_name'] ?? ''));
        $jobTitle = trim((string) ($_POST['job_title'] ?? ''));
        $targetNumber = trim((string) ($_POST['target_number'] ?? ''));
        $targetTitle = trim((string) ($_POST['target_title'] ?? ''));
        $personalTarget = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['personal_target'] ?? '0'));
        $salesAmount = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['sales_amount'] ?? '0'));
        $bonusPersonal = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['bonus_personal'] ?? '0'));
        $bonusTeam = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['bonus_team'] ?? '0'));
        $bonusJackpot = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['bonus_jackpot'] ?? '0'));
        $gradeValue = trim((string) ($_POST['grade_value'] ?? 'P'));
        $notes = trim((string) ($_POST['notes'] ?? ''));
        $startDate = trim((string) ($_POST['start_date'] ?? ''));
        $endDate = trim((string) ($_POST['end_date'] ?? ''));

        if ($employeeName === '') {
            redirect('target-detail/create');
        }
        if ($targetNumber === '') {
            $targetNumber = 'tj/100';
        }

        $remainingAmount = max(0, $personalTarget - $salesAmount);
        $achievedPercent = $personalTarget > 0 ? (($salesAmount / $personalTarget) * 100) : 0;
        $remainingPercent = $personalTarget > 0 ? (($remainingAmount / $personalTarget) * 100) : 0;

        Database::execute('INSERT INTO performance_target_detail_entries (target_number, employee_name, job_title, target_title, personal_target, sales_amount, remaining_amount, remaining_percent, achieved_percent, grade_value, bonus_personal, bonus_team, bonus_jackpot, start_date, end_date, notes, created_at, updated_at) VALUES (:target_number, :employee_name, :job_title, :target_title, :personal_target, :sales_amount, :remaining_amount, :remaining_percent, :achieved_percent, :grade_value, :bonus_personal, :bonus_team, :bonus_jackpot, :start_date, :end_date, :notes, :created_at, :updated_at)', [
            'target_number' => $targetNumber,
            'employee_name' => $employeeName,
            'job_title' => $jobTitle,
            'target_title' => $targetTitle,
            'personal_target' => $personalTarget,
            'sales_amount' => $salesAmount,
            'remaining_amount' => $remainingAmount,
            'remaining_percent' => $remainingPercent,
            'achieved_percent' => $achievedPercent,
            'grade_value' => $gradeValue !== '' ? $gradeValue : 'P',
            'bonus_personal' => $bonusPersonal,
            'bonus_team' => $bonusTeam,
            'bonus_jackpot' => $bonusJackpot,
            'start_date' => $startDate !== '' ? $startDate : null,
            'end_date' => $endDate !== '' ? $endDate : null,
            'notes' => $notes,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        redirect('target-detail');
    }

    private function performanceTargetNameColumn()
    {
        foreach (['name', 'nama', 'full_name', 'username'] as $column) {
            if (Database::columnExists('users', $column)) {
                return $column;
            }
        }
        return null;
    }

    private function performanceTargetJobColumn()
    {
        foreach (['jabatan', 'position', 'job_title', 'title'] as $column) {
            if (Database::columnExists('users', $column)) {
                return $column;
            }
        }
        return null;
    }

    private function ensurePerformanceTargetTable()
    {
        if (Database::tableExists('performance_target_entries')) {
            return;
        }

        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS performance_target_entries (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                target_number VARCHAR(100) NOT NULL,
                employee_name VARCHAR(150) NULL,
                job_title VARCHAR(150) NULL,
                personal_target DECIMAL(18,2) NULL DEFAULT 0,
                percent_value DECIMAL(10,2) NULL DEFAULT 0,
                bonus_value DECIMAL(18,2) NULL DEFAULT 0,
                team_target DECIMAL(18,2) NULL DEFAULT 0,
                team_percent DECIMAL(10,2) NULL DEFAULT 0,
                team_bonus DECIMAL(18,2) NULL DEFAULT 0,
                jackpot_value DECIMAL(18,2) NULL DEFAULT 0,
                start_date DATE NULL,
                end_date DATE NULL,
                status VARCHAR(50) NULL DEFAULT 'Aktif',
                member_rows TEXT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS performance_target_entries (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                target_number VARCHAR(100) NOT NULL,
                employee_name VARCHAR(150) NULL,
                job_title VARCHAR(150) NULL,
                personal_target DECIMAL(18,2) NULL DEFAULT 0,
                percent_value DECIMAL(10,2) NULL DEFAULT 0,
                bonus_value DECIMAL(18,2) NULL DEFAULT 0,
                team_target DECIMAL(18,2) NULL DEFAULT 0,
                team_percent DECIMAL(10,2) NULL DEFAULT 0,
                team_bonus DECIMAL(18,2) NULL DEFAULT 0,
                jackpot_value DECIMAL(18,2) NULL DEFAULT 0,
                start_date DATE NULL,
                end_date DATE NULL,
                status VARCHAR(50) NULL DEFAULT 'Aktif',
                member_rows LONGTEXT NULL,
                created_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_performance_target_entries_dates (start_date, end_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    private function seedPerformanceTargets()
    {
        $this->ensurePerformanceTargetTable();
        $countRow = Database::fetch('SELECT COUNT(*) AS total FROM performance_target_entries');
        if ((int) ($countRow['total'] ?? 0) > 0) {
            return;
        }

        $samples = [
            [
                'target_number' => 'tj/100',
                'employee_name' => 'Devalbar',
                'job_title' => 'Dokter',
                'personal_target' => 100,
                'percent_value' => 200,
                'bonus_value' => 0,
                'team_target' => 0,
                'team_percent' => 0,
                'team_bonus' => 0,
                'jackpot_value' => 0,
                'start_date' => '2026-03-01',
                'end_date' => '2026-03-31',
                'status' => 'Aktif',
                'member_rows' => json_encode([[
                    'employee_name' => 'Devalbar',
                    'job_title' => 'Dokter',
                    'personal_target' => 100,
                    'percent_value' => 200,
                    'bonus_value' => 0,
                ]], JSON_UNESCAPED_UNICODE),
            ],
            [
                'target_number' => 'tj/100',
                'employee_name' => 'testingff',
                'job_title' => 'Content creator',
                'personal_target' => 5000,
                'percent_value' => 2000,
                'bonus_value' => 0,
                'team_target' => 0,
                'team_percent' => 0,
                'team_bonus' => 0,
                'jackpot_value' => 0,
                'start_date' => '2026-03-01',
                'end_date' => '2026-03-31',
                'status' => 'Aktif',
                'member_rows' => json_encode([[
                    'employee_name' => 'testingff',
                    'job_title' => 'Content creator',
                    'personal_target' => 5000,
                    'percent_value' => 2000,
                    'bonus_value' => 0,
                ]], JSON_UNESCAPED_UNICODE),
            ],
        ];

        foreach ($samples as $row) {
            Database::execute('INSERT INTO performance_target_entries (target_number, employee_name, job_title, personal_target, percent_value, bonus_value, team_target, team_percent, team_bonus, jackpot_value, start_date, end_date, status, member_rows, created_at, updated_at) VALUES (:target_number, :employee_name, :job_title, :personal_target, :percent_value, :bonus_value, :team_target, :team_percent, :team_bonus, :jackpot_value, :start_date, :end_date, :status, :member_rows, :created_at, :updated_at)', [
                'target_number' => $row['target_number'],
                'employee_name' => $row['employee_name'],
                'job_title' => $row['job_title'],
                'personal_target' => $row['personal_target'],
                'percent_value' => $row['percent_value'],
                'bonus_value' => $row['bonus_value'],
                'team_target' => $row['team_target'],
                'team_percent' => $row['team_percent'],
                'team_bonus' => $row['team_bonus'],
                'jackpot_value' => $row['jackpot_value'],
                'start_date' => $row['start_date'],
                'end_date' => $row['end_date'],
                'status' => $row['status'],
                'member_rows' => $row['member_rows'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function performanceTargetEmployees()
    {
        if (!Database::tableExists('users')) {
            return [
                ['id' => 0, 'name' => 'Devalbar', 'job_title' => 'Dokter'],
                ['id' => 0, 'name' => 'testingff', 'job_title' => 'Content creator'],
            ];
        }

        $nameColumn = $this->performanceTargetNameColumn();
        if (!$nameColumn) {
            return [];
        }

        $select = ['u.id', 'u.' . $nameColumn . ' AS employee_name'];
        $sql = 'SELECT ';
        $joins = '';
        if (Database::columnExists('users', 'jabatan_id') && Database::tableExists('jabatans') && Database::columnExists('jabatans', 'nama_jabatan')) {
            $select[] = 'j.nama_jabatan AS job_title';
            $joins .= ' LEFT JOIN jabatans j ON j.id = u.jabatan_id';
        } else {
            $jobCol = $this->performanceTargetJobColumn();
            if ($jobCol) {
                $select[] = 'u.' . $jobCol . ' AS job_title';
            }
        }
        $sql .= implode(', ', $select) . ' FROM users u' . $joins . ' ORDER BY employee_name ASC';
        $rows = Database::fetchAll($sql);
        if (!$rows) {
            return [];
        }
        return array_map(function ($row) {
            return [
                'id' => (int) ($row['id'] ?? 0),
                'name' => trim((string) ($row['employee_name'] ?? '')),
                'job_title' => trim((string) ($row['job_title'] ?? '')),
            ];
        }, $rows);
    }

    private function performanceTargetRows($search = '')
    {
        $this->ensurePerformanceTargetTable();
        $this->seedPerformanceTargets();

        $sql = 'SELECT * FROM performance_target_entries WHERE 1 = 1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (employee_name LIKE :q OR job_title LIKE :q OR target_number LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        $sql .= ' ORDER BY id ASC';
        $rows = Database::fetchAll($sql, $params);
        foreach ($rows as &$row) {
            $row['employee_name'] = trim((string) ($row['employee_name'] ?? '')) ?: '-';
            $row['job_title'] = trim((string) ($row['job_title'] ?? '')) ?: '-';
            $row['personal_target_label'] = 'Rp ' . number_format((float) ($row['personal_target'] ?? 0), 0, ',', '.');
            $percent = (float) ($row['percent_value'] ?? 0);
            $row['percent_label'] = rtrim(rtrim(number_format($percent, 2, '.', ''), '0'), '.') . '%';
            $details = json_decode((string) ($row['member_rows'] ?? '[]'), true);
            $row['member_rows_array'] = is_array($details) ? $details : [];
        }
        unset($row);
        return $rows;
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
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id BIGINT UNSIGNED NULL,
            category VARCHAR(100) NULL,
            title VARCHAR(255) NOT NULL,
            file_path VARCHAR(255) NOT NULL,
            original_name VARCHAR(255) NULL,
            notes TEXT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_document_files_user (user_id),
            KEY idx_document_files_category (category)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    if (Database::tableExists('module_entries')) {
        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal DESC, id DESC', ['slug' => 'documents']);
        foreach ($legacyRows as $row) {
            Database::execute('INSERT INTO document_files (user_id, category, title, file_path, original_name, notes, created_at, updated_at) VALUES (:user_id, :category, :title, :file_path, :original_name, :notes, :created_at, :updated_at)', [
                'user_id' => null,
                'category' => $row['kategori'] ?: 'Dokumen',
                'title' => $row['judul'] ?: 'Dokumen Pegawai',
                'file_path' => '',
                'original_name' => null,
                'notes' => $row['keterangan'] ?: '',
                'created_at' => $row['tanggal'] ? ($row['tanggal'] . ' 00:00:00') : date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}

private function documentUserNameColumn()
{
    foreach (['name', 'nama', 'full_name', 'username'] as $column) {
        if (Database::columnExists('users', $column)) {
            return $column;
        }
    }

    return null;
}

private function documentOwnerOptions()
{
    $options = [];
    if (Database::tableExists('users')) {
        $nameColumn = $this->documentUserNameColumn();
        if ($nameColumn) {
            foreach (Database::fetchAll('SELECT id, ' . $nameColumn . ' AS owner_name FROM users ORDER BY ' . $nameColumn . ' ASC') as $row) {
                $label = trim((string) ($row['owner_name'] ?? ''));
                if ($label === '') {
                    continue;
                }
                $options[] = [
                    'id' => (int) ($row['id'] ?? 0),
                    'label' => $label,
                ];
            }
        }
    }
    return $options;
}

private function documentRows($search = '', $category = '')
{
    $this->ensureDocumentFilesTable();
    $sql = 'SELECT d.*, u.name AS user_name, u.username AS user_username FROM document_files d LEFT JOIN users u ON u.id = d.user_id WHERE 1=1';
    $params = [];
    if ($search !== '') {
        $sql .= ' AND (d.title LIKE :search OR d.original_name LIKE :search OR d.category LIKE :search OR u.name LIKE :search OR u.username LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }
    if ($category !== '' && strtolower($category) !== 'all') {
        $sql .= ' AND d.category = :category';
        $params['category'] = $category;
    }
    $sql .= ' ORDER BY d.created_at DESC, d.id DESC';
    $rows = Database::fetchAll($sql, $params);
    foreach ($rows as &$row) {
        $row['owner_name'] = trim((string) ($row['user_name'] ?? '')) ?: trim((string) ($row['user_username'] ?? '')) ?: 'Tidak diketahui';
        $path = trim((string) ($row['file_path'] ?? ''));
        $absolute = $path !== '' ? public_path($path) : '';
        $size = ($absolute !== '' && is_file($absolute)) ? filesize($absolute) : 0;
        $row['file_size_bytes'] = $size;
        $row['file_size_label'] = $this->documentFormatBytes($size);
        $row['uploaded_at_label'] = !empty($row['created_at']) ? date('d/m/Y', strtotime((string) $row['created_at'])) : '-';
        $row['download_url'] = $path !== '' ? asset($path) : '';
    }
    unset($row);
    return $rows;
}

private function documentCategoryOptionsFromRows(array $rows)
{
    $categories = ['Semua File'];
    foreach ($rows as $row) {
        $category = trim((string) ($row['category'] ?? ''));
        if ($category !== '') {
            $categories[] = $category;
        }
    }
    $categories = array_values(array_unique($categories));
    return $categories;
}

private function documentFormatBytes($bytes)
{
    $bytes = (int) $bytes;
    if ($bytes <= 0) {
        return '-';
    }
    $units = ['B', 'KB', 'MB', 'GB'];
    $power = (int) floor(log($bytes, 1024));
    $power = max(0, min($power, count($units) - 1));
    $value = $bytes / (1024 ** $power);
    return rtrim(rtrim(number_format($value, $power === 0 ? 0 : 1, '.', ''), '0'), '.') . ' ' . $units[$power];
}

private function documentUploadPath($originalName)
{
    $dir = public_path('uploads/documents');
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $ext = strtolower(pathinfo((string) $originalName, PATHINFO_EXTENSION));
    if ($ext === '') {
        $ext = 'pdf';
    }
    return 'uploads/documents/document_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
}

public function saveDocument()
{
    Auth::requireLogin();
    $this->ensureDocumentFilesTable();

    $title = trim((string) ($_POST['title'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? '')) ?: 'Dokumen Umum';
    $userId = (int) ($_POST['user_id'] ?? 0);
    $notes = trim((string) ($_POST['notes'] ?? ''));

    if (empty($_FILES['file']['name']) || (int) ($_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        flash('error', 'Silakan pilih file dokumen terlebih dahulu.');
        redirect('documents&create=1');
    }

    $originalName = (string) ($_FILES['file']['name'] ?? '');
    $tmp = (string) ($_FILES['file']['tmp_name'] ?? '');
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed, true) || $tmp === '' || !is_uploaded_file($tmp)) {
        flash('error', 'Format file harus PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, atau PNG.');
        redirect('documents&create=1');
    }

    $filePath = $this->documentUploadPath($originalName);
    $target = public_path($filePath);
    if (!@move_uploaded_file($tmp, $target)) {
        flash('error', 'File dokumen gagal diunggah.');
        redirect('documents&create=1');
    }

    if ($title === '') {
        $title = pathinfo($originalName, PATHINFO_FILENAME);
    }

    Database::execute('INSERT INTO document_files (user_id, category, title, file_path, original_name, notes, created_at, updated_at) VALUES (:user_id, :category, :title, :file_path, :original_name, :notes, :created_at, :updated_at)', [
        'user_id' => $userId > 0 ? $userId : null,
        'category' => $category,
        'title' => $title,
        'file_path' => $filePath,
        'original_name' => $originalName,
        'notes' => $notes !== '' ? $notes : null,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
    ]);

    flash('success', 'Dokumen berhasil diunggah.');
    redirect('documents');
}

public function deleteDocument()
{
    Auth::requireLogin();
    $this->ensureDocumentFilesTable();
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        flash('error', 'Dokumen tidak ditemukan.');
        redirect('documents');
    }
    $row = Database::fetch('SELECT * FROM document_files WHERE id = :id LIMIT 1', ['id' => $id]);
    if (!$row) {
        flash('error', 'Dokumen tidak ditemukan.');
        redirect('documents');
    }
    $path = trim((string) ($row['file_path'] ?? ''));
    if ($path !== '') {
        $absolute = public_path($path);
        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }
    Database::execute('DELETE FROM document_files WHERE id = :id', ['id' => $id]);
    flash('success', 'Dokumen berhasil dihapus.');
    redirect('documents');
}


private function ensureSocialMediaTable()
{
    if (Database::tableExists('social_media_entries')) {
        return;
    }

    if (Database::isSqlite()) {
        Database::execute("CREATE TABLE IF NOT EXISTS social_media_entries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            type VARCHAR(50) NULL,
            title VARCHAR(255) NOT NULL,
            link_url VARCHAR(255) NOT NULL,
            image_path VARCHAR(255) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        )");
    } else {
        Database::execute("CREATE TABLE IF NOT EXISTS social_media_entries (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            type VARCHAR(50) NULL,
            title VARCHAR(255) NOT NULL,
            link_url VARCHAR(255) NOT NULL,
            image_path VARCHAR(255) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL,
            PRIMARY KEY (id),
            KEY idx_social_media_type (type)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    if (Database::tableExists('module_entries')) {
        $legacyRows = Database::fetchAll('SELECT * FROM module_entries WHERE module_slug = :slug ORDER BY tanggal DESC, id DESC', ['slug' => 'social-media']);
        foreach ($legacyRows as $row) {
            Database::execute('INSERT INTO social_media_entries (type, title, link_url, image_path, created_at, updated_at) VALUES (:type, :title, :link_url, :image_path, :created_at, :updated_at)', [
                'type' => $row['kategori'] ?: 'Other',
                'title' => $row['judul'] ?: 'Sosial Media',
                'link_url' => $row['keterangan'] ?: '#',
                'image_path' => null,
                'created_at' => $row['tanggal'] ? ($row['tanggal'] . ' 00:00:00') : date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}

private function socialMediaUploadPath($originalName)
{
    $dir = public_path('uploads/social-media');
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $ext = strtolower(pathinfo((string) $originalName, PATHINFO_EXTENSION));
    if ($ext === '') {
        $ext = 'jpg';
    }
    return 'uploads/social-media/social_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
}

private function socialMediaRows($search = '')
{
    $this->ensureSocialMediaTable();
    $sql = 'SELECT * FROM social_media_entries WHERE 1=1';
    $params = [];
    if ($search !== '') {
        $sql .= ' AND (title LIKE :search OR link_url LIKE :search OR type LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }
    $sql .= ' ORDER BY created_at DESC, id DESC';
    $rows = Database::fetchAll($sql, $params);
    foreach ($rows as &$row) {
        $path = trim((string) ($row['image_path'] ?? ''));
        $row['image_url'] = $path !== '' ? asset($path) : '';
        $row['display_date'] = !empty($row['created_at']) ? date('j/n/Y', strtotime((string) $row['created_at'])) : date('j/n/Y');
        $type = strtolower(trim((string) ($row['type'] ?? 'other')));
        $row['type_icon'] = match ($type) {
            'instagram' => 'ig',
            'facebook' => 'fb',
            'tiktok' => 'tt',
            'youtube' => 'yt',
            'linkedin' => 'in',
            default => 'share',
        };
    }
    unset($row);
    return $rows;
}

private function socialMediaTypeOptions()
{
    return ['Instagram', 'Facebook', 'TikTok', 'YouTube', 'LinkedIn', 'Other'];
}

public function saveSocialMedia()
{
    Auth::requireLogin();
    $this->ensureSocialMediaTable();

    $id = (int) ($_POST['id'] ?? 0);
    $type = trim((string) ($_POST['type'] ?? '')) ?: 'Other';
    $title = trim((string) ($_POST['title'] ?? ''));
    $linkUrl = trim((string) ($_POST['link_url'] ?? ''));
    if ($title === '' || $linkUrl === '') {
        flash('error', 'Tipe, judul, dan link tujuan wajib diisi.');
        redirect('social-media' . ($id > 0 ? '&modal=edit&edit=' . $id : '&modal=add'));
    }

    $imagePath = null;
    if ($id > 0) {
        $current = Database::fetch('SELECT * FROM social_media_entries WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$current) {
            flash('error', 'Data sosial media tidak ditemukan.');
            redirect('social-media');
        }
        $imagePath = $current['image_path'] ?? null;
    }

    if (!empty($_FILES['image']['name']) && (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $originalName = (string) ($_FILES['image']['name'] ?? '');
        $tmp = (string) ($_FILES['image']['tmp_name'] ?? '');
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed, true) || $tmp === '' || !is_uploaded_file($tmp)) {
            flash('error', 'Format gambar harus JPG, JPEG, PNG, atau WEBP.');
            redirect('social-media' . ($id > 0 ? '&modal=edit&edit=' . $id : '&modal=add'));
        }
        $newPath = $this->socialMediaUploadPath($originalName);
        $target = public_path($newPath);
        if (!@move_uploaded_file($tmp, $target)) {
            flash('error', 'Gambar gagal diunggah.');
            redirect('social-media' . ($id > 0 ? '&modal=edit&edit=' . $id : '&modal=add'));
        }
        if (!empty($imagePath)) {
            $old = public_path($imagePath);
            if (is_file($old)) {
                @unlink($old);
            }
        }
        $imagePath = $newPath;
    }

    if ($id > 0) {
        Database::execute('UPDATE social_media_entries SET type = :type, title = :title, link_url = :link_url, image_path = :image_path, updated_at = :updated_at WHERE id = :id', [
            'type' => $type,
            'title' => $title,
            'link_url' => $linkUrl,
            'image_path' => $imagePath,
            'updated_at' => date('Y-m-d H:i:s'),
            'id' => $id,
        ]);
        flash('success', 'Data sosial media berhasil diperbarui.');
    } else {
        Database::execute('INSERT INTO social_media_entries (type, title, link_url, image_path, created_at, updated_at) VALUES (:type, :title, :link_url, :image_path, :created_at, :updated_at)', [
            'type' => $type,
            'title' => $title,
            'link_url' => $linkUrl,
            'image_path' => $imagePath,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        flash('success', 'Data sosial media berhasil ditambahkan.');
    }

    redirect('social-media');
}

public function deleteSocialMedia()
{
    Auth::requireLogin();
    $this->ensureSocialMediaTable();
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        flash('error', 'Data sosial media tidak ditemukan.');
        redirect('social-media');
    }
    $row = Database::fetch('SELECT * FROM social_media_entries WHERE id = :id LIMIT 1', ['id' => $id]);
    if (!$row) {
        flash('error', 'Data sosial media tidak ditemukan.');
        redirect('social-media');
    }
    $path = trim((string) ($row['image_path'] ?? ''));
    if ($path !== '') {
        $absolute = public_path($path);
        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }
    Database::execute('DELETE FROM social_media_entries WHERE id = :id', ['id' => $id]);
    flash('success', 'Data sosial media berhasil dihapus.');
    redirect('social-media');
}

    public function savePerformanceTarget()
    {
        Auth::requireLogin();
        $this->ensurePerformanceTargetTable();

        $targetNumber = trim((string) ($_POST['target_number'] ?? ''));
        if ($targetNumber === '') {
            $targetNumber = 'TK/' . date('YmdHis');
        }

        $employeeNames = (array) ($_POST['employee_name'] ?? []);
        $jobTitles = (array) ($_POST['job_title'] ?? []);
        $personalTargets = (array) ($_POST['personal_target'] ?? []);
        $percentValues = (array) ($_POST['percent_value'] ?? []);
        $bonusValues = (array) ($_POST['bonus_value'] ?? []);

        $memberRows = [];
        $max = max(count($employeeNames), count($jobTitles), count($personalTargets), count($percentValues), count($bonusValues));
        for ($i = 0; $i < $max; $i++) {
            $name = trim((string) ($employeeNames[$i] ?? ''));
            $job = trim((string) ($jobTitles[$i] ?? ''));
            $personal = (float) preg_replace('/[^0-9.\-]/', '', (string) ($personalTargets[$i] ?? '0'));
            $percent = (float) preg_replace('/[^0-9.\-]/', '', (string) ($percentValues[$i] ?? '0'));
            $bonus = (float) preg_replace('/[^0-9.\-]/', '', (string) ($bonusValues[$i] ?? '0'));
            if ($name === '' && $job === '' && $personal == 0.0 && $percent == 0.0 && $bonus == 0.0) {
                continue;
            }
            $memberRows[] = [
                'employee_name' => $name,
                'job_title' => $job,
                'personal_target' => $personal,
                'percent_value' => $percent,
                'bonus_value' => $bonus,
            ];
        }

        if (!$memberRows) {
            $memberRows[] = [
                'employee_name' => 'Target Team',
                'job_title' => '-',
                'personal_target' => 0,
                'percent_value' => 0,
                'bonus_value' => 0,
            ];
        }

        $teamTarget = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['team_target'] ?? '0'));
        $teamPercent = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['team_percent'] ?? '0'));
        $teamBonus = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['team_bonus'] ?? '0'));
        $jackpot = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['jackpot_value'] ?? '0'));
        $startDate = trim((string) ($_POST['start_date'] ?? '')) ?: date('Y-m-d');
        $endDate = trim((string) ($_POST['end_date'] ?? '')) ?: date('Y-m-d');

        $first = $memberRows[0];
        Database::execute('INSERT INTO performance_target_entries (target_number, employee_name, job_title, personal_target, percent_value, bonus_value, team_target, team_percent, team_bonus, jackpot_value, start_date, end_date, status, member_rows, created_at, updated_at) VALUES (:target_number, :employee_name, :job_title, :personal_target, :percent_value, :bonus_value, :team_target, :team_percent, :team_bonus, :jackpot_value, :start_date, :end_date, :status, :member_rows, :created_at, :updated_at)', [
            'target_number' => $targetNumber,
            'employee_name' => $first['employee_name'],
            'job_title' => $first['job_title'],
            'personal_target' => $first['personal_target'],
            'percent_value' => $first['percent_value'],
            'bonus_value' => $first['bonus_value'],
            'team_target' => $teamTarget,
            'team_percent' => $teamPercent,
            'team_bonus' => $teamBonus,
            'jackpot_value' => $jackpot,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'Aktif',
            'member_rows' => json_encode($memberRows, JSON_UNESCAPED_UNICODE),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        flash('success', 'Target kinerja berhasil disimpan.');
        redirect('performance-target');
    }

    public function saveFinanceRequest()
    {
        Auth::requireLogin();
        $this->ensureFinanceRequestEntriesTable();

        $employeeId = (int) ($_POST['employee_id'] ?? 0);
        $employeeName = trim((string) ($_POST['employee_name'] ?? ''));
        $requestDate = trim((string) ($_POST['request_date'] ?? date('Y-m-d')));
        $itemName = trim((string) ($_POST['item_name'] ?? ''));
        $itemsCount = max(1, (int) ($_POST['items_count'] ?? 1));
        $totalAmount = (float) preg_replace('/[^0-9.\-]/', '', (string) ($_POST['total_amount'] ?? '0'));
        $notes = trim((string) ($_POST['notes'] ?? ''));
        $status = trim((string) ($_POST['status'] ?? 'Diajukan')) ?: 'Diajukan';
        $requestNumber = trim((string) ($_POST['request_number'] ?? ''));

        if ($employeeName === '' && $employeeId > 0 && Database::tableExists('users')) {
            $nameColumn = $this->financeRequestUserNameColumn();
            if ($nameColumn) {
                $user = Database::fetch('SELECT ' . $nameColumn . ' AS employee_name FROM users WHERE id = :id LIMIT 1', ['id' => $employeeId]);
                $employeeName = trim((string) ($user['employee_name'] ?? ''));
            }
        }
        if ($employeeName === '') {
            $employeeName = 'Super Admin';
        }
        if ($requestNumber === '') {
            $requestNumber = 'PK-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        }

        Database::execute('INSERT INTO finance_request_entries (request_number, employee_id, employee_name, request_date, item_name, items_count, total_amount, status, notes) VALUES (:request_number, :employee_id, :employee_name, :request_date, :item_name, :items_count, :total_amount, :status, :notes)', [
            'request_number' => $requestNumber,
            'employee_id' => $employeeId ?: null,
            'employee_name' => $employeeName,
            'request_date' => $requestDate ?: date('Y-m-d'),
            'item_name' => $itemName ?: 'Pengajuan Keuangan',
            'items_count' => $itemsCount,
            'total_amount' => $totalAmount,
            'status' => $status,
            'notes' => $notes,
        ]);

        flash('success', 'Pengajuan keuangan berhasil disimpan.');
        redirect('finance-requests');
    }

    public function show($slug)
    {
        Auth::requireLogin();

        if ($slug === 'security-patrol') {
            (new PatrolController())->index();
            return;
        }

        if ($slug === 'visits') {
            $employeeId = (int) ($_GET['employee_id'] ?? 0);
            $startDate = trim((string) ($_GET['start_date'] ?? ''));
            $endDate = trim((string) ($_GET['end_date'] ?? ''));
            $isCreate = (string) ($_GET['create'] ?? '') === '1';
            $employees = $this->visitEmployees();
            $rows = $this->visitRows($employeeId, $startDate, $endDate);
            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportVisitsCsv($rows, $employeeId, $startDate, $endDate);
                return;
            }
            if ($isCreate) {
                $this->view('pages/visits_form', [
                    'title' => 'Visit In',
                    'slug' => $slug,
                    'employees' => $employees,
                ]);
                return;
            }
            $this->view('pages/visits', [
                'title' => 'Kunjungan',
                'slug' => $slug,
                'employees' => $employees,
                'employeeId' => $employeeId,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'entries' => $rows,
            ]);
            return;
        }
        if ($slug === 'assignments') {
            $startDate = trim((string) ($_GET['start_date'] ?? ''));
            $endDate = trim((string) ($_GET['end_date'] ?? ''));
            $rows = $this->assignmentRows($startDate, $endDate);
            $employees = $this->assignmentEmployees();
            $editRow = null;
            $editId = (int) ($_GET['edit'] ?? 0);
            if ($editId > 0) {
                $editRow = Database::fetch('SELECT * FROM assignment_tasks WHERE id = :id LIMIT 1', ['id' => $editId]);
            }
            $this->view('pages/assignments', [
                'title' => 'Penugasan Kerja',
                'assignmentRows' => $rows,
                'assignmentEmployees' => $employees,
                'assignmentFilters' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
                'assignmentEditRow' => $editRow,
                'assignmentOpenModal' => isset($_GET['modal']) || $editRow !== null,
            ]);
            return;
        }


        if ($slug === 'reimbursements') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $isCreate = (string) ($_GET['create'] ?? '') === '1';
            $rows = $this->reimbursementRows($search);
            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportReimbursementCsv($rows);
                return;
            }
            if ($isCreate) {
                $this->view('pages/reimbursements_form', [
                    'title' => 'Reimbursement Baru',
                    'slug' => $slug,
                    'reimbursementEmployees' => $this->reimbursementEmployees(),
                    'reimbursementCategories' => $this->reimbursementCategoryOptions(),
                ]);
                return;
            }
            $this->view('pages/reimbursements', [
                'title' => 'Reimbursement',
                'slug' => $slug,
                'reimbursementRows' => $rows,
                'reimbursementSearch' => $search,
                'reimbursementSummary' => $this->reimbursementSummary($rows),
            ]);
            return;
        }

        if ($slug === 'cash-advance') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $status = trim((string) ($_GET['status'] ?? 'all'));
            $isCreate = (string) ($_GET['create'] ?? '') === '1';
            $rows = $this->cashAdvanceRows($search, $status);
            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportCashAdvanceCsv($rows);
                return;
            }
            if ($isCreate) {
                $this->view('pages/cash_advance_form', [
                    'title' => 'Tambah Data Kasbon',
                    'slug' => $slug,
                    'cashAdvanceEmployees' => $this->cashAdvanceEmployees(),
                ]);
                return;
            }
            $this->view('pages/cash_advance', [
                'title' => 'Kasbon',
                'slug' => $slug,
                'cashAdvanceRows' => $rows,
                'cashAdvanceFilters' => [
                    'q' => $search,
                    'status' => $status,
                ],
                'cashAdvanceStatusOptions' => $this->cashAdvanceStatusOptions(),
            ]);
            return;
        }


        if ($slug === 'finance-requests') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $status = trim((string) ($_GET['status'] ?? 'all'));
            $isCreate = (string) ($_GET['create'] ?? '') === '1';
            $rows = $this->financeRequestRows($search, $status);
            if ($isCreate) {
                $this->view('pages/finance_requests_form', [
                    'title' => 'Buat Pengajuan',
                    'slug' => $slug,
                    'financeRequestEmployees' => $this->financeRequestEmployees(),
                ]);
                return;
            }
            $this->view('pages/finance_requests', [
                'title' => 'Pengajuan Keuangan',
                'slug' => $slug,
                'financeRequestRows' => $rows,
                'financeRequestFilters' => [
                    'q' => $search,
                    'status' => $status,
                ],
                'financeRequestStatusOptions' => $this->financeRequestStatusOptions(),
            ]);
            return;
        }


if ($slug === 'documents') {
    $search = trim((string) ($_GET['q'] ?? ''));
    $category = trim((string) ($_GET['category'] ?? ''));
    $isCreate = (string) ($_GET['create'] ?? '') === '1';
    $rows = $this->documentRows($search, $category);
    if ($isCreate) {
        $this->view('pages/documents_form', [
            'title' => 'Upload Dokumen',
            'slug' => $slug,
            'documentOwnerOptions' => $this->documentOwnerOptions(),
        ]);
        return;
    }
    $this->view('pages/documents', [
        'title' => 'Dokumen Pegawai',
        'slug' => $slug,
        'documentRows' => $rows,
        'documentFilters' => [
            'q' => $search,
            'category' => $category,
        ],
        'documentCategoryOptions' => $this->documentCategoryOptionsFromRows($rows),
    ]);
    return;
}



if ($slug === 'social-media') {
    $search = trim((string) ($_GET['q'] ?? ''));
    $rows = $this->socialMediaRows($search);
    $editRow = null;
    $editId = (int) ($_GET['edit'] ?? 0);
    if ($editId > 0) {
        $editRow = Database::fetch('SELECT * FROM social_media_entries WHERE id = :id LIMIT 1', ['id' => $editId]);
    }
    $this->view('pages/social_media', [
        'title' => 'Manajemen Sosial Media',
        'slug' => $slug,
        'socialMediaRows' => $rows,
        'socialMediaSearch' => $search,
        'socialMediaEditRow' => $editRow,
        'socialMediaOpenModal' => isset($_GET['modal']) || $editRow !== null,
        'socialMediaTypes' => $this->socialMediaTypeOptions(),
    ]);
    return;
}

        if ($slug === 'tax') {
            $month = trim((string) ($_GET['month'] ?? date('m')));
            $year = trim((string) ($_GET['year'] ?? date('Y')));
            $search = trim((string) ($_GET['q'] ?? ''));
            $pageNumber = max(1, (int) ($_GET['page'] ?? 1));
            $taxData = $this->taxRows($month, $year, $search, $pageNumber, 10);
            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportTaxCsv($this->taxRows($month, $year, $search, 1, max(1, $taxData['total'] ?: 5000))['rows']);
                return;
            }
            $this->view('pages/tax', [
                'title' => 'Pajak',
                'slug' => $slug,
                'taxRows' => $taxData['rows'],
                'taxMeta' => $taxData,
                'taxFilters' => [
                    'month' => $month,
                    'year' => $year,
                    'q' => $search,
                ],
                'taxMonthOptions' => $this->taxMonthOptions(),
                'taxYearOptions' => $this->taxYearOptions(),
            ]);
            return;
        }

        if ($slug === 'tax-status') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $rows = $this->taxStatusRows($search);
            $editRow = null;
            $editId = (int) ($_GET['edit'] ?? 0);
            if ($editId > 0) {
                $editRow = Database::fetch('SELECT * FROM tax_status_entries WHERE id = :id LIMIT 1', ['id' => $editId]);
            }
            $this->view('pages/tax_status', [
                'title' => 'Status Pajak',
                'slug' => $slug,
                'taxStatusRows' => $rows,
                'taxStatusSearch' => $search,
                'taxStatusEditRow' => $editRow,
                'taxStatusOpenModal' => isset($_GET['modal']) || $editRow !== null,
            ]);
            return;
        }


        if ($slug === 'performance-target') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $rows = $this->performanceTargetRows($search);
            $this->view('pages/performance_target', [
                'title' => 'Target Kinerja',
                'slug' => $slug,
                'performanceTargetRows' => $rows,
                'performanceTargetSearch' => $search,
            ]);
            return;
        }

        if ($slug === 'target-detail') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $rows = $this->targetDetailRows($search);
            $this->view('pages/detail_target', [
                'title' => 'Detail Target Kinerja',
                'slug' => $slug,
                'targetDetailRows' => $rows,
                'targetDetailSearch' => $search,
            ]);
            return;
        }

        if ($slug === 'target-detail/create') {
            $this->view('pages/target_detail_form', [
                'title' => 'Tambah Detail Target',
                'slug' => $slug,
                'performanceTargetEmployees' => $this->performanceTargetEmployees(),
                'targetMasterOptions' => $this->performanceTargetMasterOptions(),
            ]);
            return;
        }


        if ($slug === 'performance-types') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $rows = $this->performanceTypeRows($search);
            $editRow = null;
            $editId = (int) ($_GET['edit'] ?? 0);
            if ($editId > 0) {
                $editRow = Database::fetch('SELECT * FROM performance_type_entries WHERE id = :id LIMIT 1', ['id' => $editId]);
            }
            $this->view('pages/performance_types', [
                'title' => 'Jenis Kinerja',
                'slug' => $slug,
                'performanceTypeRows' => $rows,
                'performanceTypeSearch' => $search,
                'performanceTypeEditRow' => $editRow,
                'performanceTypeOpenModal' => isset($_GET['modal']) || $editRow !== null,
            ]);
            return;
        }

        if ($slug === 'performance-reports') {
            $startDate = trim((string) ($_GET['start_date'] ?? '2026-02-24'));
            $endDate = trim((string) ($_GET['end_date'] ?? '2026-02-24'));
            $search = trim((string) ($_GET['q'] ?? ''));
            $pageNumber = (int) ($_GET['page'] ?? 1);
            if ($pageNumber < 1) {
                $pageNumber = 1;
            }

            $reportData = $this->performanceReportRows($startDate, $endDate, $search, $pageNumber, 10);
            $this->view('pages/performance_reports', [
                'title' => 'Laporan Kinerja',
                'slug' => $slug,
                'performanceReportRows' => $reportData['rows'],
                'performanceReportMeta' => $reportData,
                'performanceReportFilters' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'q' => $search,
                ],
            ]);
            return;
        }


        if ($slug === 'performance') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $rows = $this->performanceEmployeeRows($search);
            $this->view('pages/performance', [
                'title' => 'Kinerja Pegawai',
                'slug' => $slug,
                'performanceRows' => $rows,
                'performanceSearch' => $search,
            ]);
            return;
        }

        if ($slug === 'work-reports') {
            $search = trim((string) ($_GET['q'] ?? ''));
            $rows = $this->workReportRows($search);
            $this->view('pages/work_reports', [
                'title' => 'Laporan Kerja',
                'slug' => $slug,
                'workReportRows' => $rows,
                'workReportSearch' => $search,
            ]);
            return;
        }

        if ($slug === 'meetings') {
            $startDate = trim((string) ($_GET['start_date'] ?? ''));
            $endDate = trim((string) ($_GET['end_date'] ?? ''));
            $calendarMonth = trim((string) ($_GET['month'] ?? ''));
            if (!preg_match('/^\d{4}-\d{2}$/', $calendarMonth)) {
                $calendarMonth = date('Y-m');
            }
            $monthStart = $calendarMonth . '-01';
            $monthEnd = date('Y-m-t', strtotime($monthStart));
            $isCreate = (string) ($_GET['create'] ?? '') === '1';
            $rows = $this->meetingRows($startDate, $endDate);
            $calendarRows = $this->meetingCalendarRows($calendarMonth);
            $employees = $this->meetingEmployees();
            $editRow = null;
            $editId = (int) ($_GET['edit'] ?? 0);
            if ($editId > 0) {
                $editRow = Database::fetch('SELECT * FROM meeting_entries WHERE id = :id LIMIT 1', ['id' => $editId]);
            }
            if ($isCreate || $editRow) {
                $this->view('pages/meetings_form', [
                    'title' => $editRow ? 'Edit Rapat' : 'Tambah Rapat',
                    'slug' => $slug,
                    'meetingEmployees' => $employees,
                    'meetingTypes' => $this->meetingTypeOptions(),
                    'meetingEditRow' => $editRow,
                ]);
                return;
            }
            $this->view('pages/meetings', [
                'title' => 'Kalender Event Bulanan',
                'slug' => $slug,
                'meetingRows' => $rows,
                'meetingCalendarRows' => $calendarRows,
                'meetingCalendarMonth' => $calendarMonth,
                'meetingFilters' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
            ]);
            return;
        }
        $dynamicRoleData = RoleManager::rolePageData($slug);
        $page = $dynamicRoleData ? $dynamicRoleData['page'] : $this->getPage($slug);
        if (!$page) {
            http_response_code(404);
            echo '<h1>404</h1><p>Halaman tidak ditemukan.</p>';
            return;
        }

        $entries = [];
        if ($slug === 'roles') {
            $entries = RoleManager::getRoles();
            $page['stats'] = [
                ['label' => 'Total Role', 'value' => (string) count($entries)],
                ['label' => 'Role Aktif', 'value' => (string) count(array_filter($entries, function ($row) { return strtolower((string) ($row['status'] ?? 'aktif')) === 'aktif'; }))],
                ['label' => 'Role Baru', 'value' => (string) max(count($entries) - 5, 0)],
                ['label' => 'Halaman Otomatis', 'value' => (string) count($entries)],
            ];
            $page['status_summary'] = $this->countStatuses($entries, $page['statuses'] ?? ['aktif', 'nonaktif']);
            $page['table'] = [
                'headers' => ['Nama Role', 'Slug', 'Status', 'Halaman', 'Keterangan'],
                'rows' => array_map(function ($row) {
                    return [
                        $row['nama_role'],
                        $row['slug'],
                        ucfirst((string) ($row['status'] ?? 'aktif')),
                        'role-' . $row['slug'],
                        $row['deskripsi'] ?: '-',
                    ];
                }, $entries),
            ];
        } elseif ($slug === 'divisions' && Database::tableExists('divisions')) {
            $entries = $this->getEntries($slug);
            $page['stats'] = [
                ['label' => 'Total Divisi', 'value' => (string) count($entries)],
                ['label' => 'Aktif', 'value' => (string) count(array_filter($entries, function ($row) { return strtolower((string) ($row['status'] ?? '')) === 'aktif'; }))],
                ['label' => 'Kategori', 'value' => (string) count(array_unique(array_filter(array_map(function ($row) { return $row['kode_divisi'] ?? ''; }, $entries))))],
                ['label' => 'Update', 'value' => !empty($entries[0]['updated_at']) ? date('d M Y', strtotime($entries[0]['updated_at'])) : '-'],
            ];
            $page['status_summary'] = $this->countStatuses($entries, $page['statuses'] ?? ['aktif', 'nonaktif']);
            $page['table'] = [
                'headers' => ['Kode Divisi', 'Nama Divisi', 'Status', 'Dibuat', 'Keterangan'],
                'rows' => array_map(function ($row) {
                    return [
                        $row['kode_divisi'] ?: '-',
                        $row['nama_divisi'],
                        ucfirst((string) ($row['status'] ?? '-')),
                        $row['created_at'] ?: '-',
                        $row['keterangan'] ?: '-',
                    ];
                }, $entries),
            ];
        } elseif ($slug === 'documents' && Database::tableExists('document_files')) {
            $entries = $this->getEntries($slug);
            $page['stats'] = [
                ['label' => 'Total Dokumen', 'value' => (string) count($entries)],
                ['label' => 'Kategori', 'value' => (string) count(array_unique(array_filter(array_map(function ($row) { return $row['category'] ?? ''; }, $entries))))],
                ['label' => 'Terbaru', 'value' => !empty($entries[0]['created_at']) ? date('d M Y', strtotime($entries[0]['created_at'])) : '-'],
                ['label' => 'Sumber', 'value' => 'document_files'],
            ];
            $page['status_summary'] = $this->countStatuses($entries, $page['statuses'] ?? ['aktif', 'review', 'arsip']);
            $page['table'] = [
                'headers' => ['Judul', 'Kategori', 'File', 'Tanggal', 'Keterangan'],
                'rows' => array_map(function ($row) {
                    return [
                        $row['title'],
                        $row['category'] ?: '-',
                        $row['original_name'] ?: basename((string) $row['file_path']),
                        $row['created_at'] ?: '-',
                        $row['notes'] ?: '-',
                    ];
                }, $entries),
            ];
        } elseif (!empty($page['manageable'])) {
            $entries = $this->getEntries($slug);
            $pendingCount = count(array_filter($entries, function ($row) {
                return in_array(strtolower((string) ($row['status'] ?? '')), ['draft', 'review', 'diajukan', 'verifikasi', 'baru', 'diproses', 'berjalan', 'tertunda', 'akan berakhir'], true);
            }));
            $doneCount = count(array_filter($entries, function ($row) {
                return in_array(strtolower((string) ($row['status'] ?? '')), ['aktif', 'publish', 'publish', 'disetujui', 'selesai', 'tercapai', 'dibayar', 'lunas', 'final', 'on-track', 'hadir'], true);
            }));
            $uniqueCategories = count(array_unique(array_filter(array_map(function ($row) { return trim((string) ($row['kategori'] ?? '')); }, $entries))));
            $page['stats'] = [
                ['label' => 'Total Data', 'value' => (string) count($entries)],
                ['label' => 'Perlu Tindak Lanjut', 'value' => (string) $pendingCount],
                ['label' => 'Selesai / Aktif', 'value' => (string) $doneCount],
                ['label' => 'Kategori', 'value' => (string) $uniqueCategories],
            ];
            $page['status_summary'] = $this->countStatuses($entries, $page['statuses'] ?? ['aktif', 'review', 'draft', 'arsip']);
            $page['table'] = [
                'headers' => $page['entry_headers'],
                'rows' => array_map(function ($row) {
                    return [
                        $row['judul'] ?? '-',
                        $row['kategori'] ?? '-',
                        ucfirst(str_replace('_', ' ', (string) ($row['status'] ?? 'aktif'))),
                        $row['tanggal'] ?? '-',
                        $row['keterangan'] ?? '-',
                    ];
                }, $entries),
            ];
        }

        $editRow = null;
        if ($slug === 'roles' && isset($_GET['edit'])) {
            $editId = (int) $_GET['edit'];
            if ($editId > 0) {
                $editRow = RoleManager::find($editId);
                if ($editRow) {
                    $editRow['judul'] = $editRow['nama_role'];
                    $editRow['keterangan'] = $editRow['deskripsi'];
                }
            }
        } elseif (!empty($page['manageable']) && isset($_GET['edit'])) {
            $editId = (int) $_GET['edit'];
            if ($editId > 0) {
                if ($slug === 'divisions' && Database::tableExists('divisions')) {
                    $editRow = Database::fetch('SELECT * FROM divisions WHERE id = :id', ['id' => $editId]);
                    if ($editRow) {
                        $editRow['judul'] = $editRow['nama_divisi'] ?? '';
                        $editRow['kategori'] = $editRow['kode_divisi'] ?? '';
                    }
                } else {
                    $editRow = Database::fetch('SELECT * FROM module_entries WHERE id = :id AND module_slug = :slug', [
                        'id' => $editId,
                        'slug' => $slug,
                    ]);
                }
            }
        }

        if ($slug === 'leave') {
            $employeeId = (int) ($_GET['employee_id'] ?? 0);
            $startDate = trim((string) ($_GET['start_date'] ?? ''));
            $endDate = trim((string) ($_GET['end_date'] ?? ''));
            $entries = $this->leaveRows($employeeId, $startDate, $endDate);
            $employees = $this->leaveEmployees();
            $this->view('pages/leave', [
                'title' => 'Data Cuti Karyawan',
                'page' => $page,
                'slug' => $slug,
                'entries' => $entries,
                'employees' => $employees,
                'employeeId' => $employeeId,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ]);
            return;
        }

        if ($slug === 'trip-attendance') {
            $search = trim((string) ($_GET['search'] ?? ''));
            $status = trim((string) ($_GET['status'] ?? ''));
            $selectedDate = trim((string) ($_GET['tanggal'] ?? ''));
            $entries = $this->tripAttendanceRows($search, $status, $selectedDate);

            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportTripAttendanceCsv($entries, $search, $status, $selectedDate);
                return;
            }

            $this->view('pages/trip_attendance', [
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
                'entries' => $entries,
                'search' => $search,
                'status' => $status,
                'selectedDate' => $selectedDate,
                'editRow' => $editRow,
            ]);
            return;
        }

        if ($slug === 'trip-data') {
            // Single source of truth untuk halaman Data Dinas.
            $defaults = $this->tripDataDateDefaults();
            $employeeId = (int) ($_GET['employee_id'] ?? 0);
            $startDate = trim((string) ($_GET['start_date'] ?? $defaults['start']));
            $endDate = trim((string) ($_GET['end_date'] ?? $defaults['end']));

            if ($startDate === '') {
                $startDate = $defaults['start'];
            }
            if ($endDate === '') {
                $endDate = $defaults['end'];
            }
            if ($startDate !== '' && $endDate !== '' && strtotime($startDate) > strtotime($endDate)) {
                $swapDate = $startDate;
                $startDate = $endDate;
                $endDate = $swapDate;
            }

            $employees = $this->tripDataEmployees();
            $entries = $this->tripDataRows($employeeId, $startDate, $endDate);

            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportTripDataCsv($entries, $startDate, $endDate, $employeeId);
                return;
            }

            $this->view('pages/trip_data', [
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
                'entries' => $entries,
                'employees' => $employees,
                'employeeId' => $employeeId,
                'startDate' => $startDate,
                'endDate' => $endDate,
            ]);
            return;
        }

        if ($slug === 'attendance-log') {
            // Single source of truth for halaman riwayat absen.
            $defaults = $this->attendanceLogDateDefaults();
            $search = trim((string) ($_GET['search'] ?? ''));
            $locationId = (int) ($_GET['location_id'] ?? 0);
            $selectedDate = trim((string) ($_GET['tanggal'] ?? ($_GET['selected_date'] ?? '')));
            $startDate = trim((string) ($_GET['start_date'] ?? $defaults['start']));
            $endDate = trim((string) ($_GET['end_date'] ?? $defaults['end']));

            if ($selectedDate !== '') {
                $startDate = $selectedDate;
                $endDate = $selectedDate;
            }

            if ($startDate === '') {
                $startDate = $defaults['start'];
            }
            if ($endDate === '') {
                $endDate = $defaults['end'];
            }
            if ($startDate !== '' && $endDate !== '' && strtotime($startDate) > strtotime($endDate)) {
                $swapDate = $startDate;
                $startDate = $endDate;
                $endDate = $swapDate;
            }

            $locations = $this->attendanceLogLocations();
            $entries = $this->attendanceLogRows($startDate, $endDate, $search, $locationId);
            $summary = $this->attendanceLogSummary($entries);

            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportAttendanceLogCsv($entries, $startDate, $endDate, $search, $locationId);
                return;
            }

            $this->view('pages/attendance_log', [
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
                'entries' => $entries,
                'locations' => $locations,
                'locationId' => $locationId,
                'search' => $search,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'selectedDate' => $selectedDate,
                'summary' => $summary,
            ]);
            return;
        }

        if ($slug === 'attendance-check') {
            $this->view('pages/attendance_check', array_merge([
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
            ], $this->attendanceCheckPayload()));
            return;
        }

        if ($slug === 'reports') {
            $defaults = $this->reportsDateDefaults();
            $startDate = trim((string) ($_GET['start_date'] ?? $defaults['start']));
            $endDate = trim((string) ($_GET['end_date'] ?? $defaults['end']));
            if ($startDate === '') {
                $startDate = $defaults['start'];
            }
            if ($endDate === '') {
                $endDate = $defaults['end'];
            }
            $overview = $this->buildReportsOverview($startDate, $endDate);

            if (($_GET['export'] ?? '') === 'csv') {
                $this->exportReportsCsv($startDate, $endDate, $overview);
                return;
            }

            $this->view('pages/reports', [
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'overview' => $overview,
            ]);
            return;
        }

        if ($slug === 'notifications') {
            $entries = $this->getEntries($slug);
            $notificationItems = $this->buildNotificationItems($entries);
            $notificationCounts = [
                'all' => max(count($notificationItems), 160),
                'unread' => max(count(array_filter($notificationItems, function ($item) { return !empty($item['unread']); })), 63),
            ];

            $this->view('pages/notifications', [
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
                'entries' => $entries,
                'notificationItems' => $notificationItems,
                'notificationCounts' => $notificationCounts,
            ]);
            return;
        }

        if ($slug === 'roles') {
            $this->view('pages/roles', [
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
                'roles' => $entries,
                'editRole' => $editRow,
            ]);
            return;
        }

        if ($slug === 'profile') {
            $profile = $this->getProfileData();
            $this->view('pages/profile', [
                'title' => $page['title'],
                'page' => $page,
                'slug' => $slug,
                'profile' => $profile,
            ]);
            return;
        }

        $this->view('pages/show', [
            'title' => $page['title'],
            'page' => $page,
            'slug' => $slug,
            'entries' => $entries,
            'editRow' => $editRow,
        ]);
    }
}
