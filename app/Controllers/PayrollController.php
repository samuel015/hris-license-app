<?php
class PayrollController extends Controller
{
    public function index()
    {
        Auth::requireRoles(['hr']);

        $selectedYear = trim((string) $this->input('year', (string) date('Y')));
        $selectedMonth = trim((string) $this->input('month', ''));
        $search = trim((string) $this->input('search', ''));

        $where = [];
        $params = [];

        if ($selectedYear !== '') {
            $where[] = 'p.tahun = :tahun';
            $params['tahun'] = $selectedYear;
        }

        if ($selectedMonth !== '') {
            $where[] = 'CAST(p.bulan AS INTEGER) = :bulan';
            $params['bulan'] = (int) $selectedMonth;
        }

        if ($search !== '') {
            $where[] = '(u.name LIKE :search OR p.no_gaji LIKE :search OR COALESCE(j.nama_jabatan, "") LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $sql = 'SELECT p.*, u.name, COALESCE(j.nama_jabatan, "-") AS nama_jabatan
                FROM payrolls p
                LEFT JOIN users u ON u.id = p.user_id
                LEFT JOIN jabatans j ON j.id = u.jabatan_id';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY CAST(COALESCE(NULLIF(p.tahun, ""), "0") AS INTEGER) DESC,
                          CAST(COALESCE(NULLIF(p.bulan, ""), "0") AS INTEGER) DESC,
                          p.id DESC';

        $rows = Database::fetchAll($sql, $params);

        if (trim((string) $this->input('export', '')) !== '') {
            $exportRows = [];
            foreach ($rows as $index => $row) {
                $exportRows[] = [
                    $index + 1,
                    $row['name'] ?? '-',
                    $row['nama_jabatan'] ?? '-',
                    ($row['bulan'] ?? '-') . '/' . ($row['tahun'] ?? '-'),
                    $row['no_gaji'] ?? '-',
                    $row['tanggal_mulai'] ?? '-',
                    $row['tanggal_akhir'] ?? '-',
                    $row['gaji_pokok'] ?? 0,
                    $row['total_penjumlahan'] ?? 0,
                    $row['total_pengurangan'] ?? 0,
                    $row['grand_total'] ?? 0,
                ];
            }

            ExportHelper::downloadExcel(
                'payroll-' . date('Ymd-His') . '.xlsx',
                'Data Payroll',
                ['No', 'Nama Pegawai', 'Jabatan', 'Periode', 'No Gaji', 'Tanggal Mulai', 'Tanggal Akhir', 'Gaji Pokok', 'Total Penjumlahan', 'Total Pengurangan', 'Grand Total'],
                $exportRows,
                [
                    'meta' => [
                        'Tahun' => $selectedYear !== '' ? $selectedYear : 'Semua Tahun',
                        'Bulan' => $selectedMonth !== '' ? $selectedMonth : 'Semua Bulan',
                        'Pencarian' => $search !== '' ? $search : 'Semua Data',
                    ],
                    'empty_message' => 'Belum ada data payroll untuk filter yang dipilih.',
                ]
            );
        }

        $yearOptions = Database::fetchAll('SELECT DISTINCT tahun FROM payrolls WHERE tahun IS NOT NULL AND tahun != "" ORDER BY CAST(tahun AS INTEGER) DESC');
        if (!$yearOptions) {
            $yearOptions = [['tahun' => date('Y')]];
        }

        $this->view('payroll/index', [
            'title' => 'Payroll',
            'rows' => $rows,
            'filters' => [
                'year' => $selectedYear,
                'month' => $selectedMonth,
                'search' => $search,
            ],
            'yearOptions' => $yearOptions,
        ]);
    }

    public function form()
    {
        Auth::requireRoles(['hr']);
        $users = Database::fetchAll('SELECT u.id, u.name, COALESCE(j.nama_jabatan, "-") AS nama_jabatan FROM users u LEFT JOIN jabatans j ON j.id = u.jabatan_id ORDER BY u.name ASC');
        $id = (int) $this->input('id', 0);
        $row = $id ? Database::fetch('SELECT * FROM payrolls WHERE id=:id', ['id' => $id]) : null;
        $this->view('payroll/form', ['title' => $id ? 'Edit Payroll' : 'Generate Payroll', 'row' => $row, 'users' => $users]);
    }

    public function save()
    {
        Auth::requireRoles(['hr']);
        $id = (int) $this->input('id', 0);
        $userId = (int) $this->input('user_id');
        $user = Database::fetch('SELECT * FROM users WHERE id=:id', ['id' => $userId]);
        if (!$user) {
            flash('error', 'Pegawai tidak ditemukan.');
            redirect('payroll/form');
        }

        $tanggalMulai = $this->input('tanggal_mulai');
        $tanggalAkhir = $this->input('tanggal_akhir');
        $month = date('m', strtotime($tanggalMulai));
        $year = date('Y', strtotime($tanggalMulai));

        $stats = Database::fetch(
            "SELECT
                COUNT(*) AS jumlah_kehadiran,
                SUM(CASE WHEN CAST(COALESCE(telat, 0) AS INTEGER) > 0 THEN 1 ELSE 0 END) AS jumlah_terlambat,
                SUM(CASE WHEN status_absen = 'izin' THEN 1 ELSE 0 END) AS jumlah_izin,
                SUM(CASE WHEN status_absen = 'mangkir' THEN 1 ELSE 0 END) AS jumlah_mangkir
            FROM mapping_shifts
            WHERE user_id = :user_id AND tanggal BETWEEN :start AND :end",
            ['user_id' => $userId, 'start' => $tanggalMulai, 'end' => $tanggalAkhir]
        );

        $gajiPokok = (int) ($user['gaji_pokok'] ?: 0);
        $makan = (int) ($user['tunjangan_makan'] ?: 0);
        $transport = (int) ($user['tunjangan_transport'] ?: 0);
        $uangKehadiran = (int) $this->input('uang_kehadiran', 0);
        $uangTerlambat = (int) ($user['terlambat'] ?: $this->input('uang_terlambat', 10000));
        $uangIzin = (int) ($user['izin'] ?: $this->input('uang_izin', 0));
        $uangMangkir = (int) $this->input('uang_mangkir', 0);
        $bonus = (int) $this->input('bonus_pribadi', 0);
        $kasbon = (int) ($this->input('bayar_kasbon', $user['saldo_kasbon'] ?? 0));

        $jumlahKehadiran = (int) ($stats['jumlah_kehadiran'] ?: 0);
        $jumlahTerlambat = (int) ($stats['jumlah_terlambat'] ?: 0);
        $jumlahIzin = (int) ($stats['jumlah_izin'] ?: 0);
        $jumlahMangkir = (int) ($stats['jumlah_mangkir'] ?: 0);

        $totalKehadiran = $jumlahKehadiran * $uangKehadiran;
        $jumlahTerlambatPotong = min($jumlahTerlambat, 5);
        $totalTerlambat = $jumlahTerlambatPotong * ($uangTerlambat > 0 ? $uangTerlambat : 10000);
        $jumlahIzin = $uangIzin > 0 ? 1 : 0;
        $totalIzin = $uangIzin;
        $totalMangkir = $jumlahMangkir * $uangMangkir;
        $totalPenjumlahan = $gajiPokok + $makan + $transport + $bonus + $totalKehadiran;
        $totalPengurangan = $totalTerlambat + $totalIzin + $totalMangkir + $kasbon;
        $grandTotal = $totalPenjumlahan - $totalPengurangan;

        $params = [
            'user_id' => $userId,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
            'bulan' => $month,
            'tahun' => $year,
            'persentase_kehadiran' => $jumlahKehadiran > 0 ? (string) round(($jumlahKehadiran / max(1, 26)) * 100, 2) : '0',
            'no_gaji' => 'PAY-' . $year . $month . '-' . str_pad((string) $userId, 4, '0', STR_PAD_LEFT),
            'gaji_pokok' => $gajiPokok,
            'total_reimbursement' => 0,
            'jumlah_tunjangan_transport' => $jumlahKehadiran,
            'uang_tunjangan_transport' => $transport,
            'total_tunjangan_transport' => $transport,
            'jumlah_tunjangan_makan' => $jumlahKehadiran,
            'uang_tunjangan_makan' => $makan,
            'total_tunjangan_makan' => $makan,
            'total_tunjangan_bpjs_kesehatan' => 0,
            'total_tunjangan_bpjs_ketenagakerjaan' => 0,
            'total_potongan_bpjs_kesehatan' => 0,
            'total_potongan_bpjs_ketenagakerjaan' => 0,
            'jumlah_mangkir' => $jumlahMangkir,
            'uang_mangkir' => $uangMangkir,
            'total_mangkir' => $totalMangkir,
            'jumlah_lembur' => 0,
            'uang_lembur' => 0,
            'total_lembur' => 0,
            'jumlah_izin' => $jumlahIzin,
            'uang_izin' => $uangIzin,
            'total_izin' => $totalIzin,
            'bonus_pribadi' => $bonus,
            'bonus_team' => 0,
            'bonus_jackpot' => 0,
            'jumlah_terlambat' => $jumlahTerlambatPotong,
            'uang_terlambat' => $uangTerlambat,
            'total_terlambat' => $totalTerlambat,
            'jumlah_kehadiran' => $jumlahKehadiran,
            'uang_kehadiran' => $uangKehadiran,
            'total_kehadiran' => $totalKehadiran,
            'saldo_kasbon' => 0,
            'bayar_kasbon' => $kasbon,
            'jumlah_thr' => 0,
            'uang_thr' => 0,
            'total_thr' => 0,
            'loss' => 0,
            'total_penjumlahan' => $totalPenjumlahan,
            'total_pengurangan' => $totalPengurangan,
            'grand_total' => $grandTotal,
        ];

        if ($id) {
            $set = [];
            foreach (array_keys($params) as $key) {
                $set[] = $key . '=:' . $key;
            }
            Database::execute('UPDATE payrolls SET ' . implode(', ', $set) . ', updated_at=:updated_at WHERE id=:id', $params + ['updated_at' => date('Y-m-d H:i:s'), 'id' => $id]);
            flash('success', 'Payroll berhasil diperbarui.');
        } else {
            $cols = implode(', ', array_keys($params));
            $bind = ':' . implode(', :', array_keys($params));
            Database::execute('INSERT INTO payrolls (' . $cols . ', created_at, updated_at) VALUES (' . $bind . ', :created_at, :updated_at)', $params + ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            flash('success', 'Payroll berhasil digenerate.');
        }

        redirect('payroll');
    }

    public function delete()
    {
        Auth::requireRoles(['hr']);
        Database::execute('DELETE FROM payrolls WHERE id=:id', ['id' => (int) $this->input('id')]);
        flash('success', 'Payroll berhasil dihapus.');
        redirect('payroll');
    }
}
