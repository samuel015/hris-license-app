<?php
if (!function_exists('dashboard_money')) {
    function dashboard_money($value)
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}
if (!function_exists('dashboard_date_label')) {
    function dashboard_date_label($date)
    {
        if (empty($date) || $date === '0000-00-00') {
            return '-';
        }
        return date('d M Y', strtotime($date));
    }
}
$attendanceRate = (int) ($summary['attendance_rate'] ?? 0);
$payrollTotal = (float) (($latestPayroll['total_bayar'] ?? 0) ?: 0);
$agendaCount = count($upcomingActivities ?? []);
$approvalModuleCount = count($approvalModules ?? []);
$adminStats = [
    ['label' => 'Total Pegawai', 'value' => (int) ($summary['pegawai'] ?? 0), 'icon' => 'employees', 'desc' => 'SDM aktif yang tercatat'],
    ['label' => 'Pending Approval', 'value' => (int) ($summary['pending_approvals'] ?? 0), 'icon' => 'document', 'desc' => 'Menunggu persetujuan manajemen'],
    ['label' => 'Divisi', 'value' => (int) ($summary['divisions'] ?? 0), 'icon' => 'division', 'desc' => 'Unit kerja terdaftar'],
    ['label' => 'Lokasi Kerja', 'value' => (int) ($summary['locations'] ?? 0), 'icon' => 'location', 'desc' => 'Titik kerja dan area operasional'],
    ['label' => 'Inventory', 'value' => (int) ($summary['inventory'] ?? 0), 'icon' => 'inventory', 'desc' => 'Persediaan dan aset rumah sakit'],
    ['label' => 'Payroll', 'value' => (int) ($summary['payroll'] ?? 0), 'icon' => 'finance', 'desc' => 'Periode dan slip payroll'],
    ['label' => 'Agenda Aktif', 'value' => (int) $agendaCount, 'icon' => 'report', 'desc' => 'Agenda modul dan rapat berjalan'],
    ['label' => 'Modul Approval', 'value' => (int) $approvalModuleCount, 'icon' => 'settings', 'desc' => 'Sumber approval yang aktif'],
];
?>
<div class="admin-dashboard-page">
    <section class="dashboard-hero-grid">
        <article class="card admin-hero-card">
            <div class="section-head" style="margin-bottom:14px;">
                <div>
                    <span class="eyebrow">Dashboard Admin</span>
                    <h1 style="margin:6px 0 0;font-size:40px;letter-spacing:-.06em;">Selamat datang, <?php echo e($userName); ?></h1>
                </div>
            </div>
            <p class="text-muted" style="max-width:760px;font-size:15px;line-height:1.8;">
                Ringkasan manajemen untuk memantau approval, keuangan, inventory, lokasi kerja, dan agenda operasional di <?php echo e($officeName); ?>.
            </p>

            <div class="hero-chip-row">
                <div class="hero-chip-card">
                    <span>Approval Hari Ini</span>
                    <strong><?php echo e($summary['pending_approvals'] ?? 0); ?> item</strong>
                    <small class="text-muted">Antrian approval manajemen</small>
                </div>
                <div class="hero-chip-card">
                    <span>Radius Kantor</span>
                    <strong><?php echo e($officeRadius); ?> meter</strong>
                    <small class="text-muted"><?php echo e($officeName); ?></small>
                </div>
                <div class="hero-chip-card">
                    <span>Periode Aktif</span>
                    <strong><?php echo e($monthLabel); ?></strong>
                    <small class="text-muted">Monitoring dashboard berjalan</small>
                </div>
            </div>
        </article>

        <div class="hero-side-stack">
            <article class="hero-stat-shell">
                <div class="hero-stat-head">
                    <div>
                        <span>Hospital Admin Overview</span>
                        <strong><?php echo e($summary['pending_approvals'] ?? 0); ?></strong>
                    </div>
                    <div class="hero-dot"></div>
                </div>
                <div class="hero-progress-track">
                    <div class="hero-progress-bar" style="width: <?php echo e(max(10, min(100, (int) (($summary['pending_approvals'] ?? 0) * 10)))); ?>%;"></div>
                </div>
                <div class="hero-stat-foot">
                    <small><?php echo e($agendaCount); ?> agenda operasional aktif</small>
                    <small><?php echo e($approvalModuleCount); ?> modul approval berjalan</small>
                </div>
            </article>

            <article class="hero-balance-shell">
                <span>Total Payroll Terkini</span>
                <strong><?php echo e(dashboard_money($payrollTotal)); ?></strong>
                <small>
                    Kasbon aktif: <?php echo e(dashboard_money($payrollEstimate['cash_advance_balance'] ?? 0)); ?><br>
                    Total transport: <?php echo e(dashboard_money($payrollEstimate['total_transport_allowance'] ?? 0)); ?>
                </small>
            </article>
        </div>
    </section>

    <section class="dashboard-kpi-grid">
        <?php foreach ($adminStats as $card): ?>
            <article class="card premium-kpi-card">
                <div class="kpi-topline">
                    <span><?php echo e($card['label']); ?></span>
                    <span><?php echo nav_icon($card['icon']); ?></span>
                </div>
                <div class="value"><?php echo e($card['value']); ?></div>
                <p><?php echo e($card['desc']); ?></p>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="dashboard-lower-grid">
        <article class="card premium-panel">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Aksi Cepat</span>
                    <h3 style="margin-top:6px;">Menu admin utama</h3>
                </div>
            </div>
            <div class="action-card-grid">
                <?php foreach (($quickActions ?? []) as $action): ?>
                    <a class="action-card" href="index.php?route=<?php echo e($action['route']); ?>">
                        <strong><?php echo e($action['title']); ?></strong>
                        <span><?php echo e($action['caption']); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="card premium-panel dark-panel">
            <div class="section-head">
                <div>
                    <span class="eyebrow text-light">Payroll Snapshot</span>
                    <h3 style="margin-top:6px;">Ringkasan finansial</h3>
                </div>
            </div>
            <div class="payroll-highlight-value"><?php echo e(dashboard_money($payrollEstimate['total_salary'] ?? 0)); ?></div>
            <div class="payroll-highlight-caption">Estimasi total gaji pokok seluruh pegawai aktif.</div>
            <div class="dark-stat-list">
                <div><span>Tunjangan Makan</span><strong><?php echo e(dashboard_money($payrollEstimate['total_meal_allowance'] ?? 0)); ?></strong></div>
                <div><span>Tunjangan Transport</span><strong><?php echo e(dashboard_money($payrollEstimate['total_transport_allowance'] ?? 0)); ?></strong></div>
                <div><span>Kasbon Aktif</span><strong><?php echo e(dashboard_money($payrollEstimate['cash_advance_balance'] ?? 0)); ?></strong></div>
            </div>
        </article>

        <article class="card premium-panel">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Shortcut Modul</span>
                    <h3 style="margin-top:6px;">Akses data penting</h3>
                </div>
            </div>
            <div class="shortcut-grid">
                <?php foreach (($moduleShortcuts ?? []) as $shortcut): ?>
                    <a class="shortcut-card" href="index.php?route=<?php echo e($shortcut['route']); ?>">
                        <span><?php echo e($shortcut['label']); ?></span>
                        <strong><?php echo e($shortcut['value']); ?></strong>
                    </a>
                <?php endforeach; ?>
            </div>
        </article>
    </section>

    <section class="dashboard-lower-grid" style="grid-template-columns:1.4fr 1fr 1fr;">
        <article class="card premium-panel">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Tren Absensi</span>
                    <h3 style="margin-top:6px;">7 hari terakhir</h3>
                </div>
            </div>
            <?php if (!empty($attendanceTrend)): ?>
                <div class="attendance-bars">
                    <?php foreach ($attendanceTrend as $trend): ?>
                        <div class="attendance-bar-card">
                            <small><?php echo e($trend['day']); ?></small>
                            <div class="attendance-bar-track">
                                <div class="attendance-bar-fill" style="height: <?php echo e($trend['height']); ?>%;"></div>
                            </div>
                            <strong><?php echo e($trend['count']); ?></strong>
                            <span><?php echo e($trend['label']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-inline-state">Belum ada data tren absensi.</div>
            <?php endif; ?>
        </article>

        <article class="card premium-panel">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Approval</span>
                    <h3 style="margin-top:6px;">Antrian pengajuan</h3>
                </div>
            </div>
            <div class="approval-list">
                <?php if (!empty($pendingApprovals)): ?>
                    <?php foreach ($pendingApprovals as $item): ?>
                        <div class="approval-item">
                            <div>
                                <strong><?php echo e($item['judul'] ?: strtoupper((string) $item['module_slug'])); ?></strong>
                                <span><?php echo e($item['kategori'] ?: $item['module_slug']); ?></span>
                            </div>
                            <div class="approval-meta">
                                <span class="badge badge-warning"><?php echo e($item['status']); ?></span>
                                <small><?php echo e(dashboard_date_label($item['tanggal'] ?? null)); ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-inline-state">Tidak ada approval yang menunggu.</div>
                <?php endif; ?>
            </div>
        </article>

        <article class="card premium-panel">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Stok Terendah</span>
                    <h3 style="margin-top:6px;">Prioritas inventory</h3>
                </div>
            </div>
            <div class="stock-list">
                <?php if (!empty($lowStockItems)): ?>
                    <?php foreach ($lowStockItems as $item): ?>
                        <div class="stock-item">
                            <div>
                                <strong><?php echo e($item['nama_barang']); ?></strong>
                                <span><?php echo e($item['kode_barang'] ?: 'Tanpa kode'); ?></span>
                            </div>
                            <div class="approval-meta">
                                <strong><?php echo e($item['stok']); ?> <?php echo e($item['uom']); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-inline-state">Belum ada data inventory.</div>
                <?php endif; ?>
            </div>
        </article>
    </section>

    <section class="card premium-panel modern-table-shell">
        <div class="section-head">
            <div>
                <span class="eyebrow">Kehadiran Terbaru</span>
                <h3 style="margin-top:6px;">Aktivitas presensi terakhir</h3>
            </div>
        </div>
        <div class="table-shell">
            <table>
                <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Masuk</th>
                        <th>Pulang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentAttendance)): ?>
                        <?php foreach ($recentAttendance as $row): ?>
                            <tr>
                                <td>
                                    <div class="table-primary-cell">
                                        <strong><?php echo e($row['name'] ?: 'Pegawai'); ?></strong>
                                        <span><?php echo e($row['nama_shift'] ?: 'Shift belum diatur'); ?></span>
                                    </div>
                                </td>
                                <td><?php echo e(dashboard_date_label($row['tanggal'] ?? null)); ?></td>
                                <td><?php echo e($row['nama_shift'] ?: '-'); ?></td>
                                <td><?php echo e($row['jam_masuk'] ?: '-'); ?></td>
                                <td><?php echo e($row['jam_keluar'] ?: '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data presensi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
