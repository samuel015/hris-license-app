<?php
$profile = $attendanceProfile ?? [];
$record = $attendanceRecord ?? [];
$location = $attendanceLocation ?? [];
$shift = $attendanceShift ?? [];
$state = $attendanceState ?? 'checkin';
$actionRoute = $attendanceActionRoute ?? 'attendance/in';
$actionLabel = $attendanceActionLabel ?? 'CLK-IN NOW';
$actionTitle = $attendanceActionTitle ?? 'Absen Masuk';
$actionDescription = $attendanceActionDescription ?? 'Silakan lengkapi data absen untuk mulai bekerja.';
$requirements = $attendanceRequirements ?? [];

if (!function_exists('attendance_check_date_label')) {
    function attendance_check_date_label()
    {
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $dayName = $days[(int) date('w')] ?? 'Hari Ini';
        $monthName = $months[(int) date('n')] ?? date('F');
        return strtoupper($dayName . ', ' . date('d') . ' ' . $monthName);
    }
}

$checkIn = trim((string) ($record['jam_absen'] ?? ''));
$checkOut = trim((string) ($record['jam_pulang'] ?? ''));
$noteText = trim((string) ($record['keterangan_masuk'] ?? $record['keterangan_pulang'] ?? ''));
if ($noteText === '') {
    $noteText = $state === 'completed'
        ? 'Absensi hari ini sudah lengkap. Kamu bisa cek riwayat untuk melihat detail masuk dan pulang.'
        : 'Contoh: Mulai absen masuk, siap bekerja.';
}
$radiusText = trim((string) ($location['radius'] ?? '0')) ?: '0';
$distanceText = '-';
if ($state === 'checkout' && ($record['jarak_masuk'] ?? '') !== '') {
    $distanceText = round((float) $record['jarak_masuk']) . ' m';
} elseif ($state === 'completed' && ($record['jarak_pulang'] ?? '') !== '') {
    $distanceText = round((float) $record['jarak_pulang']) . ' m';
}
?>

<div class="attendance-check-page attendance-check-page-compact">
    <section class="attendance-check-hero compact">
        <div class="attendance-hero-left">
            <div class="attendance-hero-avatar"><?php echo nav_icon('profile'); ?></div>
            <div>
                <h1><?php echo e($profile['name'] ?? 'Super Adminn'); ?></h1>
                <div class="attendance-hero-meta">
                    <span class="attendance-live-pill">ACTIVE</span>
                    <span><?php echo e(strtoupper((string) ($profile['role'] ?? 'Staff'))); ?></span>
                </div>
            </div>
        </div>
        <div class="attendance-hero-id">
            <small>ID SYSTEM</small>
            <strong><?php echo e($profile['identifier'] ?? 'admin'); ?></strong>
        </div>
    </section>

    <section class="attendance-check-summary-grid compact">
        <div class="attendance-clock-card compact">
            <div class="attendance-card-icon light"><?php echo nav_icon('attendance'); ?></div>
            <div class="attendance-live-time" data-live-clock><?php echo e(date('H.i')); ?></div>
            <div class="attendance-live-date"><?php echo e(attendance_check_date_label()); ?></div>
        </div>

        <div class="attendance-shift-card compact">
            <div class="attendance-shift-head compact">
                <div class="attendance-card-icon dark"><?php echo nav_icon('shift'); ?></div>
                <div>
                    <small>TODAY'S SCHEDULE</small>
                    <h2><?php echo e($shift['name'] ?? 'Shift Belum Diatur'); ?></h2>
                </div>
            </div>
            <div class="attendance-shift-hours compact">
                <div class="attendance-hour-box compact">
                    <span>CLOCK IN</span>
                    <strong><?php echo e($shift['clock_in'] ?? '--:--'); ?></strong>
                </div>
                <div class="attendance-hour-box compact">
                    <span>CLOCK OUT</span>
                    <strong><?php echo e($shift['clock_out'] ?? '--:--'); ?></strong>
                </div>
            </div>
            <div class="attendance-shift-footer compact">
                <div class="attendance-location-dot"></div>
                <span><?php echo e($location['name'] ?? 'Lokasi Utama'); ?></span>
                <a href="index.php?route=locations">Lihat Radius</a>
            </div>
        </div>
    </section>

    <section class="attendance-check-main-grid compact">
        <div class="attendance-prep-card compact">
            <div class="attendance-prep-actions compact">
                <a class="attendance-mini-action compact" href="index.php?route=<?php echo e($actionRoute); ?>">
                    <span class="attendance-mini-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5h6l1.3 2H20a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2h3.7L9 5Z"></path><circle cx="12" cy="13" r="3.5"></circle></svg>
                    </span>
                    <strong>Ambil Selfie</strong>
                </a>
                <a class="attendance-mini-action compact" href="index.php?route=<?php echo e($actionRoute); ?>">
                    <span class="attendance-mini-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s6-4.35 6-10a6 6 0 1 0-12 0c0 5.65 6 10 6 10Z"></path><circle cx="12" cy="11" r="2.5"></circle></svg>
                    </span>
                    <strong>Cek Lokasi</strong>
                </a>
            </div>

            <div class="attendance-requirement-box compact">
                <div class="attendance-requirement-title">LIVE REQUIREMENT</div>
                <?php foreach ($requirements as $item): ?>
                    <div class="attendance-requirement-item<?php echo !empty($item['ok']) ? ' active' : ''; ?>">
                        <span class="attendance-requirement-dot"></span>
                        <span><?php echo e($item['label'] ?? '-'); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="attendance-note-box compact">
                <label><?php echo e($state === 'checkout' ? 'KETERANGAN PULANG' : 'KETERANGAN MASUK'); ?></label>
                <div class="attendance-note-shell"><?php echo e($noteText); ?></div>
            </div>
        </div>

        <div class="attendance-action-card compact<?php echo $state === 'completed' ? ' done' : ''; ?>">
            <h3><?php echo e($actionTitle); ?></h3>
            <p><?php echo e($actionDescription); ?></p>

            <div class="attendance-action-brief compact">
                <span><?php echo e($location['name'] ?? 'Lokasi Utama'); ?></span>
                <span>Radius <?php echo e($radiusText); ?> m</span>
                <span>Jarak <?php echo e($distanceText); ?></span>
                <span><?php echo e($checkIn !== '' ? ('In ' . $checkIn) : 'In --:--'); ?></span>
                <span><?php echo e($checkOut !== '' ? ('Out ' . $checkOut) : 'Out --:--'); ?></span>
            </div>

            <?php if ($state === 'completed'): ?>
                <a class="attendance-primary-btn done" href="index.php?route=attendance">LIHAT DATA ABSEN</a>
            <?php else: ?>
                <a class="attendance-primary-btn" href="index.php?route=<?php echo e($actionRoute); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4 20-7Z"></path><path d="M22 2 11 13"></path></svg>
                    <?php echo e($actionLabel); ?>
                </a>
            <?php endif; ?>

            <div class="attendance-action-foot">© <?php echo e(date('Y')); ?> PREMIUM ATTENDANCE SYSTEM</div>
        </div>
    </section>
</div>

<script>
(function () {
    var clock = document.querySelector('[data-live-clock]');
    if (!clock) return;
    function updateClock() {
        var now = new Date();
        var hours = String(now.getHours()).padStart(2, '0');
        var minutes = String(now.getMinutes()).padStart(2, '0');
        clock.textContent = hours + '.' + minutes;
    }
    updateClock();
    window.setInterval(updateClock, 1000);
})();
</script>
