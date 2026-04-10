<?php
$hariHeader = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];
$calendarMonth = 'Maret 2026';

if (!function_exists('dashboard_metric_value')) {
    function dashboard_metric_value($value, $format = 'number')
    {
        if ($format === 'currency') {
            return 'Rp ' . number_format((float) $value, 0, ',', '.');
        }
        return (string) ((is_numeric($value) && floor((float) $value) == (float) $value) ? (int) $value : $value);
    }
}

$latestPayrollLabel = 'Maret 2026';
if (!empty($latestPayroll['bulan']) && !empty($latestPayroll['tahun'])) {
    $bulanMap = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $latestPayrollLabel = ($bulanMap[(int) $latestPayroll['bulan']] ?? 'Maret') . ' ' . (int) $latestPayroll['tahun'];
}

$statsCards = [
    ['label' => 'TOTAL PEGAWAI', 'value' => (int) ($summary['pegawai'] ?? 0), 'icon' => 'employees', 'tone' => 'violet'],
    ['label' => 'MASUK', 'value' => (int) ($summary['absen_hari_ini'] ?? 0), 'icon' => 'database', 'tone' => 'green'],
    ['label' => 'ALFA', 'value' => (int) ($summary['absent_today'] ?? 0), 'icon' => 'user-x', 'tone' => 'rose'],
    ['label' => 'CUTI', 'value' => (int) ($summary['leave_today'] ?? 0), 'icon' => 'leave', 'tone' => 'amber'],
    ['label' => 'IZIN', 'value' => (int) ($summary['pending_approvals'] ?? 0), 'icon' => 'document', 'tone' => 'indigo'],
    ['label' => 'SAKIT', 'value' => (int) ($summary['pending_approvals'] ?? 0), 'icon' => 'overtime', 'tone' => 'rose'],
    ['label' => 'LEMBUR', 'value' => (int) ($summary['shift'] ?? 0), 'icon' => 'shift', 'tone' => 'green'],
    ['label' => 'IZIN TELAT', 'value' => (int) ($summary['late_today'] ?? 0), 'icon' => 'attendance', 'tone' => 'orange'],
    ['label' => 'IZIN PULANG CEPAT', 'value' => (int) ($summary['late_today'] ?? 0), 'icon' => 'report', 'tone' => 'blue'],
    ['label' => 'PAYROLL ' . strtoupper($latestPayrollLabel), 'value' => (float) (($latestPayroll['total_bayar'] ?? 0) ?: 0), 'icon' => 'finance', 'tone' => 'violet', 'format' => 'currency'],
    ['label' => 'KASBON ' . strtoupper($latestPayrollLabel), 'value' => (float) ($payrollEstimate['cash_advance_balance'] ?? 0), 'icon' => 'leave', 'tone' => 'amber', 'format' => 'currency'],
    ['label' => 'REIMBURSEMENT ' . strtoupper($latestPayrollLabel), 'value' => 0, 'icon' => 'database', 'tone' => 'green', 'format' => 'currency'],
    ['label' => 'TOTAL DIVISI', 'value' => (int) ($summary['divisions'] ?? 0), 'icon' => 'employees', 'tone' => 'violet'],
    ['label' => 'LOKASI', 'value' => (int) ($summary['locations'] ?? 0), 'icon' => 'database', 'tone' => 'green'],
    ['label' => 'REKAP DATA', 'value' => (int) ($summary['attendance_rate'] ?? 0), 'icon' => 'report', 'tone' => 'rose'],
    ['label' => 'INVENTORY', 'value' => (int) ($summary['inventory'] ?? 0), 'icon' => 'document', 'tone' => 'amber'],
];

$calendarEvents = [
    2 => [['label' => 'Birthday: Dhifan', 'class' => 'purple']],
    6 => [['label' => 'Sick: Ardiansyah', 'class' => 'pink']],
    9 => [['label' => 'Early Leave: Erliyana', 'class' => 'orange']],
    11 => [['label' => 'Leave: Maysaroh', 'class' => 'green'], ['label' => 'Permission: Toqwa', 'class' => 'lavender']],
    12 => [['label' => 'Leave: Feby Riani', 'class' => 'green']],
    13 => [['label' => 'Permission: Cut Putri', 'class' => 'lavender']],
];

$quickActions = $quickActions ?? [];
?>
<style>
.dashboard-shortcuts{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:18px}.dashboard-shortcut-card{display:flex;flex-direction:column;gap:6px;padding:18px 20px;border-radius:22px;background:#fff;border:1px solid #e6edf6;box-shadow:0 16px 34px rgba(15,23,42,.05);text-decoration:none;color:#14213d}.dashboard-shortcut-card strong{font-size:16px;font-weight:800}.dashboard-shortcut-card span{font-size:13px;color:#64748b;line-height:1.5}.dashboard-shortcut-card:hover{transform:translateY(-1px)}
</style>

<div class="exact-dashboard">
    <?php if (!empty($quickActions)): ?>
    <section class="dashboard-shortcuts">
        <?php foreach ($quickActions as $action): ?>
            <a class="dashboard-shortcut-card" href="index.php?route=<?php echo e($action['route']); ?>">
                <strong><?php echo e($action['title']); ?></strong>
                <span><?php echo e($action['caption']); ?></span>
            </a>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>
    <section class="exact-stats-row">
        <?php foreach ($statsCards as $card): ?>
            <div class="exact-stat-card">
                <div class="exact-stat-icon tone-<?php echo e($card['tone']); ?>">
                    <?php echo nav_icon($card['icon']); ?>
                </div>
                <div class="exact-stat-label"><?php echo e($card['label']); ?></div>
                <div class="exact-stat-value<?php echo (($card['format'] ?? 'number') === 'currency') ? ' exact-stat-value-money' : ''; ?>"><?php echo e(dashboard_metric_value($card['value'], $card['format'] ?? 'number')); ?></div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="exact-calendar-card">
        <div class="exact-calendar-toolbar">
            <div class="exact-calendar-left-actions">
                <button type="button" class="exact-nav-btn" aria-label="Sebelumnya">
                    <svg viewBox="0 0 24 24"><path d="m14.5 6-6 6 6 6"></path></svg>
                </button>
                <button type="button" class="exact-nav-btn" aria-label="Berikutnya">
                    <svg viewBox="0 0 24 24"><path d="m9.5 6 6 6-6 6"></path></svg>
                </button>
                <button type="button" class="exact-today-btn">Today</button>
            </div>

            <div class="exact-calendar-heading">
                <h2><?php echo e($calendarMonth); ?></h2>
                <p>ATTENDANCE &amp; EVENTS CALENDAR</p>
            </div>

            <div class="exact-view-switcher" aria-label="Mode tampilan kalender">
                <span class="active">MONTH</span>
                <span>WEEK</span>
                <span>DAY</span>
                <span>LIST</span>
            </div>
        </div>

        <div class="exact-calendar-scroll">
            <div class="exact-calendar-grid exact-calendar-weekdays">
                <?php foreach ($hariHeader as $day): ?>
                    <div class="exact-weekday-cell"><?php echo e($day); ?></div>
                <?php endforeach; ?>
            </div>

            <div class="exact-calendar-grid exact-calendar-days">
                <?php foreach ($dates as $date): ?>
                    <div class="exact-day-cell<?php echo isset($calendarEvents[$date]) ? ' has-event' : ''; ?>">
                        <div class="exact-day-number"><?php echo str_pad((string) $date, 2, '0', STR_PAD_LEFT); ?></div>
                        <?php if (!empty($calendarEvents[$date])): ?>
                            <div class="exact-event-stack">
                                <?php foreach ($calendarEvents[$date] as $event): ?>
                                    <div class="exact-event-pill <?php echo e($event['class']); ?>">
                                        <span class="dot"></span>
                                        <span><?php echo e($event['label']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="exact-event-placeholder"></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>
