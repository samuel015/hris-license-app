<?php
if (!function_exists('dashboard_date_label')) {
    function dashboard_date_label($date)
    {
        if (empty($date) || $date === '0000-00-00') {
            return '-';
        }
        return date('d M Y', strtotime($date));
    }
}
$roleLabelMap = [
    'dokter' => 'Dokter',
    'perawat' => 'Perawat',
    'security' => 'Security',
    'hr' => 'HR',
    'hrd' => 'HR',
];
$roleLabel = $roleLabelMap[$roleSlug ?? ''] ?? 'Staff';
?>
<style>
.role-dashboard-shell{display:grid;gap:18px}
.role-hero{padding:28px;border-radius:32px;background:linear-gradient(135deg,#ffffff 0%,#f7f9ff 50%,#f1f5ff 100%);border:1px solid #e8edf5;box-shadow:0 12px 30px rgba(15,23,42,.05)}
.role-quick-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
.role-quick-card{padding:18px;border-radius:22px;background:#fff;border:1px solid #e8edf5;color:inherit;text-decoration:none;display:flex;flex-direction:column;gap:8px;box-shadow:0 10px 24px rgba(15,23,42,.04)}
.role-quick-card strong{font-size:16px}.role-quick-card span{color:#718198;line-height:1.6}
.role-attendance-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.role-panel{padding:22px;border-radius:28px;background:#fff;border:1px solid #e8edf5;box-shadow:0 12px 28px rgba(15,23,42,.04)}
.role-status-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:16px}
.role-status-card{padding:16px;border-radius:18px;background:#f8fbff;border:1px solid #e8edf5}
.role-status-card span{display:block;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#7d88a1}.role-status-card strong{display:block;margin-top:8px;font-size:22px;letter-spacing:-.04em}
@media (max-width:1024px){.role-attendance-grid,.role-status-grid{grid-template-columns:1fr}.role-quick-grid{grid-template-columns:1fr}}
</style>
<div class="role-dashboard-shell">
    <section class="role-hero">
        <span class="eyebrow">Dashboard <?php echo e($roleLabel); ?></span>
        <h1 style="margin:10px 0 0;font-size:34px;letter-spacing:-.05em;">Halo, <?php echo e($userName); ?></h1>
        <p class="text-muted" style="margin-top:12px;max-width:740px;line-height:1.8;">Halaman ini dibuat lebih ringan untuk role <?php echo e($roleLabel); ?>. Card admin dan HR tidak ditampilkan di sini supaya fokus ke absensi dan menu kerja utama.</p>

        <div class="role-status-grid">
            <div class="role-status-card">
                <span>Lokasi Kerja</span>
                <strong><?php echo e($officeName); ?></strong>
            </div>
            <div class="role-status-card">
                <span>Radius</span>
                <strong><?php echo e($officeRadius); ?> m</strong>
            </div>
            <div class="role-status-card">
                <span>Periode</span>
                <strong><?php echo e($monthLabel); ?></strong>
            </div>
        </div>
    </section>

    <section class="role-quick-grid">
        <?php foreach (($quickActions ?? []) as $action): ?>
            <a class="role-quick-card" href="index.php?route=<?php echo e($action['route']); ?>">
                <strong><?php echo e($action['title']); ?></strong>
                <span><?php echo e($action['caption']); ?></span>
            </a>
        <?php endforeach; ?>
    </section>

    <section class="role-attendance-grid">
        <article class="role-panel">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Status Hari Ini</span>
                    <h3 style="margin-top:6px;">Presensi saya</h3>
                </div>
            </div>
            <?php if (!empty($todayAttendance)): ?>
                <div class="role-status-grid" style="margin-top:0;">
                    <div class="role-status-card">
                        <span>Shift</span>
                        <strong><?php echo e($todayAttendance['nama_shift'] ?: '-'); ?></strong>
                    </div>
                    <div class="role-status-card">
                        <span>Masuk</span>
                        <strong><?php echo e($todayAttendance['jam_masuk'] ?: '-'); ?></strong>
                    </div>
                    <div class="role-status-card">
                        <span>Pulang</span>
                        <strong><?php echo e($todayAttendance['jam_keluar'] ?: '-'); ?></strong>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-inline-state">Belum ada absensi hari ini. Silakan gunakan menu Absen In atau Absen Out.</div>
            <?php endif; ?>
        </article>

        <article class="role-panel modern-table-shell">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Riwayat Terakhir</span>
                    <h3 style="margin-top:6px;">Absensi terbaru</h3>
                </div>
            </div>
            <div class="table-shell">
                <table>
                    <thead>
                        <tr>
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
                                    <td><?php echo e(dashboard_date_label($row['tanggal'] ?? null)); ?></td>
                                    <td><?php echo e($row['nama_shift'] ?: '-'); ?></td>
                                    <td><?php echo e($row['jam_masuk'] ?: '-'); ?></td>
                                    <td><?php echo e($row['jam_keluar'] ?: '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted">Belum ada riwayat absensi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </article>
    </section>
</div>
