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
$attendanceAnalytics = $attendanceAnalytics ?? ['top_late' => [], 'trend' => [], 'totals' => ['late_events' => 0, 'late_minutes' => 0, 'employees' => 0]];
$overtimeAnalytics = $overtimeAnalytics ?? ['top_employees' => [], 'trend' => [], 'totals' => ['sessions' => 0, 'minutes' => 0, 'employees' => 0, 'active' => 0]];
$visitAnalytics = $visitAnalytics ?? ['top_employees' => [], 'trend' => [], 'recent' => [], 'totals' => ['today' => 0, 'active' => 0, 'employees' => 0, 'records' => 0]];
$faceAnalytics = $faceAnalytics ?? ['verified' => 0, 'pending' => 0, 'percentage' => 0, 'latest' => []];
$hrStats = [
    ['label' => 'Total Pegawai', 'value' => (int) ($summary['pegawai'] ?? 0), 'icon' => 'employees', 'desc' => 'Data pegawai aktif'],
    ['label' => 'Hadir Hari Ini', 'value' => (int) ($summary['absen_hari_ini'] ?? 0), 'icon' => 'attendance', 'desc' => 'Presensi berhasil dicatat'],
    ['label' => 'Terlambat', 'value' => (int) ($summary['late_today'] ?? 0), 'icon' => 'overtime', 'desc' => 'Perlu tindak lanjut HR'],
    ['label' => 'Pending Approval', 'value' => (int) ($summary['pending_approvals'] ?? 0), 'icon' => 'document', 'desc' => 'Menunggu verifikasi'],
    ['label' => 'Kunjungan Aktif', 'value' => (int) ($visitAnalytics['totals']['active'] ?? 0), 'icon' => 'report', 'desc' => 'Masih berlangsung saat ini'],
    ['label' => 'Wajah Terverifikasi', 'value' => (int) ($faceAnalytics['verified'] ?? 0), 'icon' => 'profile', 'desc' => 'Siap dipakai absensi wajah'],
];
?>
<style>
.hr-dashboard-page .hr-hero{padding:30px;border-radius:34px;background:linear-gradient(135deg,#f7fbff 0%,#eef7ff 55%,#f6f0ff 100%)}
.hr-dashboard-page .hr-hero-badges{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-top:22px}
.hr-dashboard-page .hr-badge{padding:18px;border-radius:22px;background:#fff;border:1px solid #e6edf6;box-shadow:0 12px 30px rgba(15,23,42,.05)}
.hr-dashboard-page .hr-badge span{display:block;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#7d88a1}
.hr-dashboard-page .hr-badge strong{display:block;margin-top:8px;font-size:22px;letter-spacing:-.04em;color:#14213d}
.hr-dashboard-page .hr-grid{display:grid;grid-template-columns:1.2fr .8fr;gap:18px}
.hr-dashboard-page .hr-grid.equal{grid-template-columns:1fr 1fr}
.hr-dashboard-page .hr-panel{padding:24px;border-radius:28px;background:#fff;border:1px solid #e8edf5;box-shadow:0 12px 28px rgba(15,23,42,.04)}
.hr-dashboard-page .hr-action-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.hr-dashboard-page .hr-action-card{padding:18px;border-radius:22px;background:#f8fbff;border:1px solid #e8edf5;color:inherit;text-decoration:none;display:flex;flex-direction:column;gap:8px}
.hr-dashboard-page .hr-action-card strong{font-size:16px}
.hr-dashboard-page .hr-action-card span{color:#718198;line-height:1.6}
.hr-dashboard-page .hr-mini-list{display:grid;gap:12px}
.hr-dashboard-page .hr-mini-item{display:flex;justify-content:space-between;gap:12px;align-items:flex-start;padding:14px 16px;border-radius:18px;background:#f8fbff;border:1px solid #e8edf5}
.hr-dashboard-page .hr-metric-strip{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:16px 0 18px}
.hr-dashboard-page .hr-metric-pill{padding:14px 16px;border-radius:18px;background:#f8fbff;border:1px solid #e8edf5}
.hr-dashboard-page .hr-metric-pill span{display:block;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#8693ab}
.hr-dashboard-page .hr-metric-pill strong{display:block;margin-top:8px;font-size:20px;color:#14213d}
.hr-dashboard-page .hr-chart{display:flex;align-items:flex-end;gap:10px;height:180px;padding:16px 14px;border-radius:22px;background:linear-gradient(180deg,#fbfdff 0%,#f4f8fd 100%);border:1px solid #ebf1f7}
.hr-dashboard-page .hr-chart-bar{flex:1;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:8px;height:100%}
.hr-dashboard-page .hr-chart-bar span{font-size:11px;color:#8a96ac;font-weight:700}
.hr-dashboard-page .hr-chart-bar small{font-size:11px;color:#19253d;font-weight:800}
.hr-dashboard-page .hr-chart-bar i{display:block;width:100%;max-width:40px;border-radius:14px 14px 6px 6px;background:linear-gradient(180deg,#7c8dff 0%,#6557ff 100%);min-height:14px;box-shadow:0 10px 20px rgba(101,87,255,.16)}
.hr-dashboard-page .hr-chart-bar.amber i{background:linear-gradient(180deg,#ffcc70 0%,#f59e0b 100%);box-shadow:0 10px 20px rgba(245,158,11,.16)}
.hr-dashboard-page .hr-chart-bar.green i{background:linear-gradient(180deg,#7dd8a9 0%,#22c55e 100%);box-shadow:0 10px 20px rgba(34,197,94,.16)}
.hr-dashboard-page .hr-pivot-table{width:100%;border-collapse:separate;border-spacing:0}
.hr-dashboard-page .hr-pivot-table th{font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:#8b97ad;padding:0 0 12px;text-align:left}
.hr-dashboard-page .hr-pivot-table td{padding:14px 0;border-top:1px solid #edf2f7;color:#1b2840;vertical-align:top}
.hr-dashboard-page .hr-rank{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:999px;background:#eef4ff;color:#3554d1;font-size:12px;font-weight:800}
.hr-dashboard-page .hr-empty{padding:26px 18px;border-radius:20px;background:#f8fbff;border:1px dashed #dbe4f0;color:#7d8aa3;text-align:center}
.hr-dashboard-page .hr-face-ring{position:relative;width:140px;height:140px;border-radius:999px;display:grid;place-items:center;background:conic-gradient(#635bff <?php echo e((int) ($faceAnalytics['percentage'] ?? 0)); ?>%, #edf2ff 0)}
.hr-dashboard-page .hr-face-ring::before{content:"";position:absolute;inset:14px;border-radius:999px;background:#fff}
.hr-dashboard-page .hr-face-ring strong,.hr-dashboard-page .hr-face-ring span{position:relative;z-index:1;text-align:center;display:block}
.hr-dashboard-page .hr-face-ring strong{font-size:34px;color:#14213d}
.hr-dashboard-page .hr-face-ring span{font-size:12px;color:#7b87a0;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.hr-dashboard-page .hr-face-grid{display:grid;grid-template-columns:auto 1fr;gap:20px;align-items:center}
.hr-dashboard-page .hr-face-list{display:grid;gap:10px}
.hr-dashboard-page .hr-face-item{display:flex;justify-content:space-between;gap:10px;padding:12px 14px;border-radius:16px;background:#f8fbff;border:1px solid #e8edf5}
.hr-dashboard-page .hr-face-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
.hr-dashboard-page .hr-inline-btn{display:inline-flex;align-items:center;justify-content:center;height:42px;padding:0 18px;border-radius:14px;text-decoration:none;font-weight:700;border:1px solid #dfe7f3;background:#fff;color:#18263f}
.hr-dashboard-page .hr-inline-btn.primary{background:#635bff;border-color:#635bff;color:#fff}
@media (max-width:1180px){.hr-dashboard-page .hr-grid,.hr-dashboard-page .hr-grid.equal,.hr-dashboard-page .hr-hero-badges,.hr-dashboard-page .hr-action-grid,.hr-dashboard-page .hr-face-grid,.hr-dashboard-page .hr-metric-strip{grid-template-columns:1fr}}
</style>
<div class="hr-dashboard-page" style="display:grid;gap:18px;">
    <section class="hr-hero card">
        <span class="eyebrow">Dashboard HR</span>
        <h1 style="margin:10px 0 0;font-size:36px;letter-spacing:-.05em;">HR control center untuk <?php echo e($officeName); ?></h1>
        <p class="text-muted" style="max-width:760px;margin-top:12px;line-height:1.8;">Dashboard HR sekarang menampilkan pivot absensi, pivot lembur, tren grafik, ringkasan kunjungan, dan progres verifikasi wajah pegawai.</p>

        <div class="hr-hero-badges">
            <div class="hr-badge"><span>Presensi Hari Ini</span><strong><?php echo e($summary['absen_hari_ini'] ?? 0); ?> pegawai hadir</strong></div>
            <div class="hr-badge"><span>Telat 30 Hari</span><strong><?php echo e($attendanceAnalytics['totals']['late_events'] ?? 0); ?> kejadian</strong></div>
            <div class="hr-badge"><span>Sesi Lembur</span><strong><?php echo e($overtimeAnalytics['totals']['sessions'] ?? 0); ?> sesi tercatat</strong></div>
            <div class="hr-badge"><span>Verifikasi Wajah</span><strong><?php echo e($faceAnalytics['verified'] ?? 0); ?>/<?php echo e(($faceAnalytics['verified'] ?? 0) + ($faceAnalytics['pending'] ?? 0)); ?> pegawai siap</strong></div>
        </div>
    </section>

    <section class="dashboard-kpi-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));">
        <?php foreach ($hrStats as $card): ?>
            <article class="card premium-kpi-card" style="min-height:150px;">
                <div class="kpi-topline"><span><?php echo e($card['label']); ?></span><span><?php echo nav_icon($card['icon']); ?></span></div>
                <div class="value"><?php echo e($card['value']); ?></div>
                <p><?php echo e($card['desc']); ?></p>
            </article>
        <?php endforeach; ?>
    </section>

    <section class="hr-grid">
        <article class="hr-panel">
            <div class="section-head"><div><span class="eyebrow">Aksi Cepat HR</span><h3 style="margin-top:6px;">Workflow utama HR</h3></div></div>
            <div class="hr-action-grid">
                <?php foreach (($quickActions ?? []) as $action): ?>
                    <a class="hr-action-card" href="index.php?route=<?php echo e($action['route']); ?>"><strong><?php echo e($action['title']); ?></strong><span><?php echo e($action['caption']); ?></span></a>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="hr-panel" style="background:linear-gradient(180deg,#14213d 0%,#1b2a4b 100%);color:#fff;">
            <div class="section-head"><div><span class="eyebrow" style="color:rgba(255,255,255,.7);">HR Snapshot</span><h3 style="margin-top:6px;color:#fff;">Informasi penting</h3></div></div>
            <div class="dark-stat-list">
                <div><span>Attendance Rate</span><strong><?php echo e($summary['attendance_rate'] ?? 0); ?>%</strong></div>
                <div><span>Total Slip Payroll</span><strong><?php echo e($summary['payroll'] ?? 0); ?></strong></div>
                <div><span>Estimasi Salary</span><strong><?php echo e(dashboard_money($payrollEstimate['total_salary'] ?? 0)); ?></strong></div>
                <div><span>Kunjungan Hari Ini</span><strong><?php echo e($visitAnalytics['totals']['today'] ?? 0); ?></strong></div>
            </div>
        </article>
    </section>

    <section class="hr-grid equal">
        <article class="hr-panel">
            <div class="section-head"><div><span class="eyebrow">Pivot Absen</span><h3 style="margin-top:6px;">Tren pegawai yang paling sering telat</h3></div></div>
            <div class="hr-metric-strip">
                <div class="hr-metric-pill"><span>Kejadian Telat</span><strong><?php echo e($attendanceAnalytics['totals']['late_events'] ?? 0); ?></strong></div>
                <div class="hr-metric-pill"><span>Total Menit</span><strong><?php echo e($attendanceAnalytics['totals']['late_minutes'] ?? 0); ?></strong></div>
                <div class="hr-metric-pill"><span>Pegawai Terdampak</span><strong><?php echo e($attendanceAnalytics['totals']['employees'] ?? 0); ?></strong></div>
            </div>
            <div class="hr-chart">
                <?php foreach (($attendanceAnalytics['trend'] ?? []) as $item): ?>
                    <div class="hr-chart-bar"><small><?php echo e($item['count']); ?></small><i style="height:<?php echo e($item['height'] ?? 12); ?>%;"></i><span><?php echo e($item['day']); ?></span></div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top:18px;overflow:auto;">
                <table class="hr-pivot-table">
                    <thead><tr><th>Rank</th><th>Pegawai</th><th>Total Telat</th><th>Menit</th><th>Terakhir</th></tr></thead>
                    <tbody>
                        <?php if (!empty($attendanceAnalytics['top_late'])): ?>
                            <?php foreach ($attendanceAnalytics['top_late'] as $index => $row): ?>
                                <tr><td><span class="hr-rank"><?php echo e((string) ($index + 1)); ?></span></td><td><strong><?php echo e($row['employee_name'] ?? 'Pegawai'); ?></strong></td><td><?php echo e($row['late_count'] ?? 0); ?> kali</td><td><?php echo e($row['late_minutes'] ?? 0); ?> menit</td><td><?php echo e(dashboard_date_label($row['last_late_date'] ?? null)); ?></td></tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5"><div class="hr-empty">Belum ada data telat pada periode analitik.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </article>

        <article class="hr-panel">
            <div class="section-head"><div><span class="eyebrow">Pivot Lembur</span><h3 style="margin-top:6px;">Grafik dan ranking lembur pegawai</h3></div></div>
            <div class="hr-metric-strip">
                <div class="hr-metric-pill"><span>Sesi Lembur</span><strong><?php echo e($overtimeAnalytics['totals']['sessions'] ?? 0); ?></strong></div>
                <div class="hr-metric-pill"><span>Total Menit</span><strong><?php echo e($overtimeAnalytics['totals']['minutes'] ?? 0); ?></strong></div>
                <div class="hr-metric-pill"><span>Masih Aktif</span><strong><?php echo e($overtimeAnalytics['totals']['active'] ?? 0); ?></strong></div>
            </div>
            <div class="hr-chart">
                <?php foreach (($overtimeAnalytics['trend'] ?? []) as $item): ?>
                    <div class="hr-chart-bar amber"><small><?php echo e($item['count']); ?></small><i style="height:<?php echo e($item['height'] ?? 12); ?>%;"></i><span><?php echo e($item['day']); ?></span></div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top:18px;overflow:auto;">
                <table class="hr-pivot-table">
                    <thead><tr><th>Rank</th><th>Pegawai</th><th>Sesi</th><th>Menit</th><th>Terakhir</th></tr></thead>
                    <tbody>
                        <?php if (!empty($overtimeAnalytics['top_employees'])): ?>
                            <?php foreach ($overtimeAnalytics['top_employees'] as $index => $row): ?>
                                <tr><td><span class="hr-rank"><?php echo e((string) ($index + 1)); ?></span></td><td><strong><?php echo e($row['employee_name'] ?? 'Pegawai'); ?></strong></td><td><?php echo e($row['session_count'] ?? 0); ?> sesi</td><td><?php echo e($row['total_minutes'] ?? 0); ?> menit</td><td><?php echo e(dashboard_date_label($row['last_overtime_date'] ?? null)); ?></td></tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5"><div class="hr-empty">Belum ada data lembur pada periode analitik.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="hr-grid equal">
        <article class="hr-panel">
            <div class="section-head"><div><span class="eyebrow">Kunjungan ke Dashboard</span><h3 style="margin-top:6px;">Ringkasan visit langsung dari dashboard HR</h3></div></div>
            <div class="hr-metric-strip">
                <div class="hr-metric-pill"><span>Hari Ini</span><strong><?php echo e($visitAnalytics['totals']['today'] ?? 0); ?></strong></div>
                <div class="hr-metric-pill"><span>Sedang Berjalan</span><strong><?php echo e($visitAnalytics['totals']['active'] ?? 0); ?></strong></div>
                <div class="hr-metric-pill"><span>Total Karyawan</span><strong><?php echo e($visitAnalytics['totals']['employees'] ?? 0); ?></strong></div>
            </div>
            <div class="hr-chart">
                <?php foreach (($visitAnalytics['trend'] ?? []) as $item): ?>
                    <div class="hr-chart-bar green"><small><?php echo e($item['count']); ?></small><i style="height:<?php echo e($item['height'] ?? 12); ?>%;"></i><span><?php echo e($item['day']); ?></span></div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top:18px;overflow:auto;">
                <table class="hr-pivot-table">
                    <thead><tr><th>Rank</th><th>Pegawai</th><th>Total Visit</th><th>Aktif</th><th>Terakhir</th></tr></thead>
                    <tbody>
                        <?php if (!empty($visitAnalytics['top_employees'])): ?>
                            <?php foreach ($visitAnalytics['top_employees'] as $index => $row): ?>
                                <tr><td><span class="hr-rank"><?php echo e((string) ($index + 1)); ?></span></td><td><strong><?php echo e($row['employee_name'] ?? 'Pegawai'); ?></strong></td><td><?php echo e($row['visit_count'] ?? 0); ?> kali</td><td><?php echo e($row['active_count'] ?? 0); ?></td><td><?php echo e(dashboard_date_label($row['last_visit_date'] ?? null)); ?></td></tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5"><div class="hr-empty">Belum ada data kunjungan yang bisa ditampilkan.</div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="hr-face-actions"><a class="hr-inline-btn primary" href="index.php?route=visits">Buka Modul Kunjungan</a></div>
        </article>

        <article class="hr-panel">
            <div class="section-head"><div><span class="eyebrow">Verifikasi Wajah Pegawai</span><h3 style="margin-top:6px;">Status kesiapan absensi wajah</h3></div></div>
            <div class="hr-face-grid">
                <div class="hr-face-ring"><div><strong><?php echo e($faceAnalytics['percentage'] ?? 0); ?>%</strong><span>Siap</span></div></div>
                <div>
                    <div class="hr-metric-strip" style="margin:0;grid-template-columns:repeat(2,minmax(0,1fr));">
                        <div class="hr-metric-pill"><span>Terverifikasi</span><strong><?php echo e($faceAnalytics['verified'] ?? 0); ?></strong></div>
                        <div class="hr-metric-pill"><span>Belum Lengkap</span><strong><?php echo e($faceAnalytics['pending'] ?? 0); ?></strong></div>
                    </div>
                    <div class="hr-face-actions"><a class="hr-inline-btn primary" href="index.php?route=employees">Kelola Pegawai</a><a class="hr-inline-btn" href="index.php?route=public-face-register">Portal Register Wajah</a></div>
                </div>
            </div>
            <div class="hr-face-list" style="margin-top:18px;">
                <?php if (!empty($faceAnalytics['latest'])): ?>
                    <?php foreach ($faceAnalytics['latest'] as $row): ?>
                        <div class="hr-face-item"><div><strong><?php echo e($row['name'] ?? 'Pegawai'); ?></strong><small class="text-muted">Referensi wajah tersimpan</small></div><div class="approval-meta"><span class="badge badge-success">Verified</span><small><?php echo e(dashboard_date_label(substr((string) ($row['registered_at'] ?? ''), 0, 10) ?: null)); ?></small></div></div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="hr-empty">Belum ada pegawai yang memiliki referensi wajah.</div>
                <?php endif; ?>
            </div>
        </article>
    </section>

    <section class="hr-grid">
        <article class="hr-panel modern-table-shell">
            <div class="section-head"><div><span class="eyebrow">Absensi Terbaru</span><h3 style="margin-top:6px;">Monitoring kehadiran pegawai</h3></div></div>
            <div class="table-shell">
                <table>
                    <thead><tr><th>Pegawai</th><th>Tanggal</th><th>Shift</th><th>Masuk</th><th>Pulang</th></tr></thead>
                    <tbody>
                        <?php if (!empty($recentAttendance)): ?>
                            <?php foreach ($recentAttendance as $row): ?>
                                <tr><td><?php echo e($row['name'] ?: 'Pegawai'); ?></td><td><?php echo e(dashboard_date_label($row['tanggal'] ?? null)); ?></td><td><?php echo e($row['nama_shift'] ?: '-'); ?></td><td><?php echo e($row['jam_absen'] ?: '-'); ?></td><td><?php echo e($row['jam_pulang'] ?: '-'); ?></td></tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">Belum ada data absensi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </article>

        <article class="hr-panel">
            <div class="section-head"><div><span class="eyebrow">Approval by Module</span><h3 style="margin-top:6px;">Distribusi antrian</h3></div></div>
            <div class="progress-list">
                <?php if (!empty($approvalModules)): ?>
                    <?php foreach ($approvalModules as $module): ?>
                        <?php $width = max(10, min(100, (int) $module['total'] * 12)); ?>
                        <div class="progress-item"><div class="progress-title-row"><strong><?php echo e(strtoupper((string) $module['module_slug'])); ?></strong><span><?php echo e($module['total']); ?> item</span></div><div class="mini-progress-track"><div class="mini-progress-bar" style="width: <?php echo e($width); ?>%;"></div></div></div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-inline-state">Tidak ada data approval modul.</div>
                <?php endif; ?>
            </div>
        </article>
    </section>
</div>
