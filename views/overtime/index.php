<?php
$rows = $rows ?? [];
$employees = $employees ?? [];
$employeeId = (int) ($employeeId ?? 0);
$startDate = (string) ($startDate ?? '');
$endDate = (string) ($endDate ?? '');
$canManage = Auth::hasRole(['hr']);

if (!function_exists('overtime_duration_label_ref')) {
    function overtime_duration_label_ref($row)
    {
        $start = trim((string) ($row['jam_masuk'] ?? ''));
        $end = trim((string) ($row['jam_keluar'] ?? ''));
        if ($start === '' || $end === '') {
            return '0 J 0 M';
        }

        $startTs = strtotime((string) ($row['tanggal'] ?? date('Y-m-d')) . ' ' . $start);
        $endTs = strtotime((string) ($row['tanggal'] ?? date('Y-m-d')) . ' ' . $end);
        if ($startTs === false || $endTs === false || $endTs < $startTs) {
            return '0 J 0 M';
        }

        $minutes = (int) floor(($endTs - $startTs) / 60);
        $hours = (int) floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%d J %d M', $hours, $mins);
    }
}

if (!function_exists('overtime_status_reference')) {
    function overtime_status_reference($row)
    {
        return !empty($row['jam_keluar']) ? ['APPROVED', 'approved'] : ['PENDING', 'pending'];
    }
}

if (!function_exists('overtime_employee_initials')) {
    function overtime_employee_initials($name)
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
        $letters = '';
        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }
            $letters .= strtoupper(substr($part, 0, 1));
            if (strlen($letters) >= 2) {
                break;
            }
        }
        return $letters !== '' ? $letters : 'NA';
    }
}
?>

<div class="data-lembur-ref-page">
    <div class="data-lembur-ref-header">
        <div>
            <h1>Data Lembur</h1>
            <p>Manajemen pengajuan lembur pegawai</p>
        </div>
        <a class="data-lembur-export-btn" href="index.php?route=overtime-data&amp;employee_id=<?php echo e((string) $employeeId); ?>&amp;start_date=<?php echo e($startDate); ?>&amp;end_date=<?php echo e($endDate); ?>&amp;export=1">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7 10 5 5 5-5"></path><path d="M5 19h14"></path></svg>
            <span>Export Excel</span>
        </a>
    </div>

    <div class="card data-lembur-ref-shell">
        <form class="data-lembur-ref-filters" method="get" action="index.php">
            <input type="hidden" name="route" value="overtime-data">

            <label class="data-lembur-filter-select">
                <select name="employee_id">
                    <option value="0">Semua Pegawai</option>
                    <?php foreach ($employees as $employee): ?>
                        <option value="<?php echo e((string) ($employee['id'] ?? 0)); ?>" <?php echo $employeeId === (int) ($employee['id'] ?? 0) ? 'selected' : ''; ?>><?php echo e((string) ($employee['name'] ?? '-')); ?></option>
                    <?php endforeach; ?>
                </select>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16"></path><path d="M7 12h10"></path><path d="m10 19 2 2 2-2"></path></svg>
            </label>

            <label class="data-lembur-filter-date">
                <input type="date" name="start_date" value="<?php echo e($startDate); ?>">
            </label>

            <span class="data-lembur-filter-divider">/</span>

            <label class="data-lembur-filter-date">
                <input type="date" name="end_date" value="<?php echo e($endDate); ?>">
            </label>

            <button class="data-lembur-filter-btn" type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
            </button>
        </form>

        <div class="data-lembur-ref-table-wrap">
            <table class="data-lembur-ref-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pegawai</th>
                        <th>Tanggal</th>
                        <th>Masuk Lembur</th>
                        <th>Keluar Lembur</th>
                        <th>Durasi</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th>Approver</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $index => $row): ?>
                        <?php [$statusLabel, $statusClass] = overtime_status_reference($row); ?>
                        <tr>
                            <td class="data-lembur-no"><?php echo e((string) ($index + 1)); ?>.</td>
                            <td>
                                <div class="data-lembur-employee-cell">
                                    <div class="data-lembur-avatar"><?php echo e(overtime_employee_initials($row['name'] ?? '')); ?></div>
                                    <div>
                                        <strong><?php echo e((string) ($row['name'] ?? '-')); ?></strong>
                                        <span><?php echo e((string) ($row['role_name'] ?? 'OZTHETIQUE')); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="data-lembur-date"><?php echo e(!empty($row['tanggal']) ? date('j M Y', strtotime((string) $row['tanggal'])) : '-'); ?></td>
                            <td>
                                <div class="data-lembur-time-block data-lembur-time-in">
                                    <strong><?php echo e(!empty($row['jam_masuk']) ? substr((string) $row['jam_masuk'], 0, 5) : '-'); ?></strong>
                                    <div class="data-lembur-time-meta">
                                        <span>MAPS</span>
                                        <span><?php echo !empty($row['foto_masuk']) ? 'FOTO' : '-'; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="data-lembur-time-block data-lembur-time-out">
                                    <strong><?php echo e(!empty($row['jam_keluar']) ? substr((string) $row['jam_keluar'], 0, 5) : '-'); ?></strong>
                                    <div class="data-lembur-time-meta">
                                        <span>MAPS</span>
                                        <span><?php echo !empty($row['foto_keluar']) ? 'FOTO' : '-'; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="data-lembur-duration-pill"><?php echo e(overtime_duration_label_ref($row)); ?></span></td>
                            <td class="data-lembur-notes"><?php echo e(trim((string) (($row['catatan_keluar'] ?? '') !== '' ? $row['catatan_keluar'] : ($row['catatan_masuk'] ?? '-'))) ?: '-'); ?></td>
                            <td><span class="data-lembur-status-pill <?php echo e($statusClass); ?>"><?php echo e($statusLabel); ?></span></td>
                            <td class="data-lembur-approver"><?php echo e((string) ($row['approver_name'] ?? '-')); ?></td>
                            <td>
                                <div class="data-lembur-actions">
                                    <a href="index.php?route=overtime-request" class="data-lembur-action-icon" title="Lihat">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </a>
                                    <?php if ($canManage): ?>
                                        <a href="index.php?route=overtime-request" class="data-lembur-action-icon" title="Edit">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4l10-10-4-4L4 16v4Z"></path><path d="m13 7 4 4"></path></svg>
                                        </a>
                                        <form method="post" action="index.php?route=overtime/delete" class="data-lembur-inline-delete" onsubmit="return confirm('Hapus data lembur ini?')">
                                            <input type="hidden" name="id" value="<?php echo e((string) ($row['id'] ?? 0)); ?>">
                                            <button type="submit" class="data-lembur-action-icon" title="Hapus">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M6 7l1 13h10l1-13"></path><path d="M9 7V4h6v3"></path></svg>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$rows): ?>
                        <tr>
                            <td colspan="10" class="data-lembur-empty">Belum ada data lembur.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
