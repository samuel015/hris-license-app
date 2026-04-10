<?php
if (!function_exists('nurse_dashboard_rupiah')) {
    function nurse_dashboard_rupiah($value)
    {
        return 'Rp ' . number_format((int) $value, 0, ',', '.');
    }
}
if (!function_exists('nurse_dashboard_initials')) {
    function nurse_dashboard_initials($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'P';
        }
        $parts = preg_split('/\s+/', $name) ?: [];
        $letters = '';
        foreach ($parts as $part) {
            if ($part !== '') {
                $letters .= strtoupper(substr($part, 0, 1));
            }
            if (strlen($letters) >= 2) {
                break;
            }
        }
        return $letters ?: 'P';
    }
}
if (!function_exists('nurse_dashboard_icon')) {
    function nurse_dashboard_icon($name)
    {
        switch ($name) {
            case 'calendar':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="16" height="14" rx="3"></rect><path d="M8 3v4M16 3v4M4 10h16"></path></svg>';
            case 'send':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 3 10 14"></path><path d="M21 3 14 21l-4-7-7-4 18-7Z"></path></svg>';
            case 'bolt':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z"></path></svg>';
            case 'lock':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="10" rx="3"></rect><path d="M8 10V8a4 4 0 1 1 8 0v2"></path></svg>';
            case 'grid':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1.5"></rect><rect x="14" y="4" width="6" height="6" rx="1.5"></rect><rect x="4" y="14" width="6" height="6" rx="1.5"></rect><rect x="14" y="14" width="6" height="6" rx="1.5"></rect></svg>';
            case 'history':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.71"></path><path d="M3 4v5h5"></path><path d="M12 7v5l3 2"></path></svg>';
            case 'wallet':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"></path><path d="M4 9V7a2 2 0 0 1 2-2h10"></path><path d="M16 13h4"></path></svg>';
            case 'home':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5"></path><path d="M6 9.5V20h12V9.5"></path></svg>';
            case 'star':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.8 5.67 6.26.91-4.53 4.41 1.07 6.24L12 17.27 6.4 20.23l1.07-6.24L2.94 9.58l6.26-.91L12 3Z"></path></svg>';
            case 'profile':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3 4.2-4.5 7-4.5S17.5 16 19 19"></path></svg>';
            case 'clock':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 2.5"></path></svg>';
            case 'arrow-in':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg>';
            case 'arrow-out':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5"></path><path d="M12 5 5 12l7 7"></path></svg>';
            case 'fingerprint':
            default:
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0-6 6"></path><path d="M12 3a6 6 0 0 1 6 6"></path><path d="M6 11c0-3.31 2.69-6 6-6s6 2.69 6 6"></path><path d="M9 12v1.5a4.5 4.5 0 0 0 9 0V11"></path><path d="M12 10v6.5a3 3 0 0 1-6 0V13"></path><path d="M15 13v1.75a1.75 1.75 0 1 1-3.5 0V12"></path></svg>';
        }
    }
}

$todayShift = trim((string) ($todayAttendance['nama_shift'] ?? '')) ?: 'Belum ada shift';
$shiftMasuk = trim((string) ($todayAttendance['shift_masuk'] ?? ''));
$shiftKeluar = trim((string) ($todayAttendance['shift_keluar'] ?? ''));
$jamKerja = ($shiftMasuk !== '' && $shiftKeluar !== '') ? ($shiftMasuk . ' - ' . $shiftKeluar) : '--:--';
$jamMasuk = trim((string) ($todayAttendance['jam_absen'] ?? $todayAttendance['jam_masuk'] ?? '')) ?: 'Belum';
$jamPulang = trim((string) ($todayAttendance['jam_pulang'] ?? $todayAttendance['jam_keluar'] ?? '')) ?: 'Belum';
$userInitials = nurse_dashboard_initials($userName ?? 'Perawat');
$payrollAmount = (int) ($nurseMetrics['payroll_amount'] ?? 0);
$reimbursementTotal = (int) ($nurseMetrics['reimbursement_total'] ?? 0);
$cashAdvanceBalance = (int) ($nurseMetrics['cash_advance_balance'] ?? 0);

$currentHour = (int) date('H');
$greeting = 'Selamat malam';
if ($currentHour >= 4 && $currentHour < 11) {
    $greeting = 'Selamat pagi';
} elseif ($currentHour >= 11 && $currentHour < 15) {
    $greeting = 'Selamat siang';
} elseif ($currentHour >= 15 && $currentHour < 19) {
    $greeting = 'Selamat sore';
}

$serviceTiles = [
    ['label' => 'Absensi', 'route' => 'attendance-check', 'accent' => 'indigo', 'icon' => 'fingerprint'],
    ['label' => 'Cuti & Izin', 'route' => 'leave', 'accent' => 'blue', 'icon' => 'calendar'],
    ['label' => 'Dinas Luar', 'route' => 'trip-attendance', 'accent' => 'orange', 'icon' => 'send'],
    ['label' => 'Lembur', 'route' => 'overtime-request', 'accent' => 'amber', 'icon' => 'bolt'],
    ['label' => 'Password', 'route' => 'profile', 'accent' => 'slate', 'icon' => 'lock'],
    ['label' => 'Lainnya', 'route' => 'notifications', 'accent' => 'violet', 'icon' => 'grid'],
];

$activityCards = [
    ['title' => 'Riwayat Absensi', 'caption' => 'Lihat log masuk & pulang', 'route' => 'attendance-log', 'icon' => 'history', 'tone' => 'indigo'],
    ['title' => 'Riwayat Dinas', 'caption' => 'Laporan perjalanan dinas', 'route' => 'trip-data', 'icon' => 'send', 'tone' => 'sand'],
    ['title' => 'Riwayat Lembur', 'caption' => 'Catatan jam lembur', 'route' => 'overtime-data', 'icon' => 'bolt', 'tone' => 'sun'],
];

$bottomNav = [
    ['label' => 'Home', 'route' => 'dashboard', 'icon' => 'home', 'active' => true],
    ['label' => 'History', 'route' => 'attendance-log', 'icon' => 'history', 'active' => false],
    ['label' => 'Dinas', 'route' => 'trip-data', 'icon' => 'star', 'active' => false],
    ['label' => 'Profile', 'route' => 'profile', 'icon' => 'profile', 'active' => false],
];
?>
<style>
body[data-route="dashboard"].immersive-role-dashboard{background:linear-gradient(180deg,#f4f6ff 0%,#edf1f8 100%)}
body[data-route="dashboard"] .page-body--no-topbar{padding:0 !important;display:flex;justify-content:center}
body[data-route="dashboard"] .main-panel--full{padding:0;background:transparent}
.nurse-mobile{width:min(100%,390px);min-height:100vh;margin:0 auto;padding:0 0 116px;display:flex;flex-direction:column;gap:18px;position:relative}
.nurse-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#6057ff 0%,#4c38f5 56%,#702df8 100%);border-radius:0 0 34px 34px;padding:18px 18px 118px;color:#fff;box-shadow:0 20px 46px rgba(82,62,245,.22)}
.nurse-hero::after{content:'';position:absolute;right:-34px;bottom:10px;width:140px;height:140px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.22),rgba(255,255,255,0));pointer-events:none}
.nurse-topbar{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.nurse-user{display:flex;align-items:center;gap:12px;min-width:0}
.nurse-avatar{width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.28);font-size:17px;font-weight:900;box-shadow:0 10px 20px rgba(17,24,39,.16)}
.nurse-user-meta span{display:block;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;opacity:.84}
.nurse-user-meta strong{display:block;margin-top:5px;font-size:18px;line-height:1.2;max-width:210px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.nurse-bell{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);backdrop-filter:blur(10px)}
.nurse-bell svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-clock{text-align:center;margin-top:20px}
.nurse-clock strong{display:block;font-size:54px;line-height:.95;font-weight:900;letter-spacing:-.06em;text-shadow:0 6px 18px rgba(22,18,80,.22)}
.nurse-clock span{display:block;margin-top:10px;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;opacity:.88}
.nurse-card{background:#fff;border:1px solid #edf1f7;box-shadow:0 16px 30px rgba(15,23,42,.08)}
.nurse-summary{margin:-78px 14px 0;padding:16px 14px 18px;border-radius:30px}
.nurse-attendance{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0}
.nurse-attendance-item{padding:14px 8px;text-align:center;position:relative}
.nurse-attendance-item + .nurse-attendance-item::before{content:'';position:absolute;left:0;top:16px;bottom:16px;width:1px;background:#ebeff6}
.nurse-attendance-icon{width:36px;height:36px;margin:0 auto 10px;border-radius:14px;background:#f2f4ff;display:flex;align-items:center;justify-content:center;color:#635bff}
.nurse-attendance-icon.success{background:#ebfbf1;color:#14a65f}.nurse-attendance-icon.danger{background:#fff0f0;color:#ff5a6f}
.nurse-attendance-icon svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-attendance-item small{display:block;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#8c99b2}
.nurse-attendance-item strong{display:block;margin-top:8px;font-size:16px;color:#152238;letter-spacing:-.04em;line-height:1.25}
.nurse-attendance-item .sub{display:block;margin-top:4px;font-size:12px;color:#6f7f96}
.nurse-finance-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-top:16px}
.nurse-finance-card{border-radius:18px;padding:14px 8px;text-align:center;text-decoration:none;color:#17253d}
.nurse-finance-icon{width:40px;height:40px;border-radius:14px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:900}
.nurse-finance-card small{display:block;font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#8c99b2;min-height:24px}
.nurse-finance-card strong{display:block;margin-top:6px;font-size:13px;line-height:1.4;letter-spacing:-.03em;word-break:break-word}
.nurse-finance-card.payroll .nurse-finance-icon{background:#eef0ff;color:#635bff}.nurse-finance-card.reimburse .nurse-finance-icon{background:#ebfbf1;color:#15a663}.nurse-finance-card.kasbon .nurse-finance-icon{background:#fff6e7;color:#f0a51a}
.nurse-cta{margin:0 14px;display:flex;align-items:center;justify-content:space-between;gap:14px;padding:18px 18px;border-radius:26px;background:linear-gradient(135deg,#5c52ff 0%,#7b2ff8 100%);color:#fff;text-decoration:none;box-shadow:0 18px 34px rgba(88,65,248,.24);position:relative;overflow:hidden}
.nurse-cta::after{content:'';position:absolute;right:-22px;top:-10px;width:120px;height:120px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.18),rgba(255,255,255,0));pointer-events:none}
.nurse-cta small{display:block;font-size:10px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;opacity:.84}
.nurse-cta strong{display:block;margin-top:8px;font-size:18px;line-height:1.15;letter-spacing:-.04em}
.nurse-cta-badge{position:relative;z-index:1;width:60px;height:60px;border-radius:20px;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;backdrop-filter:blur(8px)}
.nurse-cta-badge svg{width:30px;height:30px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-section{padding:0 14px}
.nurse-section-head{display:flex;align-items:center;justify-content:space-between;gap:12px}
.nurse-section-head h3{margin:0;font-size:15px;color:#17253d;letter-spacing:-.03em}
.nurse-section-head a{text-decoration:none;font-size:11px;font-weight:900;letter-spacing:.12em;text-transform:uppercase;color:#635bff}
.nurse-services{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-top:10px}
.nurse-service{display:flex;flex-direction:column;align-items:center;gap:10px;text-decoration:none;color:#1d2a40}
.nurse-service-icon{width:100%;max-width:74px;aspect-ratio:1/1;border-radius:18px;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 18px rgba(15,23,42,.08)}
.nurse-service-icon svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-service span{font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;text-align:center;line-height:1.3}
.nurse-service.indigo .nurse-service-icon{background:#5851ff}.nurse-service.blue .nurse-service-icon{background:#1598e6}.nurse-service.orange .nurse-service-icon{background:#f49a00}.nurse-service.amber .nurse-service-icon{background:#ffb200}.nurse-service.slate .nurse-service-icon{background:#3a4b67}.nurse-service.violet .nurse-service-icon{background:#9333ff}
.nurse-activities{padding:0 14px}
.nurse-activity-list{display:flex;flex-direction:column;gap:14px;margin-top:12px}
.nurse-activity-card{display:flex;align-items:center;gap:14px;padding:18px;border-radius:24px;background:#fff;border:1px solid #edf1f7;box-shadow:0 10px 24px rgba(15,23,42,.06);text-decoration:none;color:#17253d}
.nurse-activity-icon{width:46px;height:46px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex:0 0 auto}
.nurse-activity-icon svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-activity-icon.indigo{background:#f1efff;color:#5851ff}.nurse-activity-icon.sand{background:#fff8e8;color:#f39b0a}.nurse-activity-icon.sun{background:#fff1e8;color:#ff6b00}
.nurse-activity-meta{min-width:0;flex:1 1 auto}
.nurse-activity-meta strong{display:block;font-size:15px;color:#17253d;letter-spacing:-.03em}
.nurse-activity-meta span{display:block;margin-top:4px;font-size:12px;color:#7a879d;line-height:1.5}
.nurse-activity-arrow{width:20px;height:20px;stroke:#c6cfdd;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:0 0 auto}
.nurse-bottom-nav{position:fixed;left:50%;bottom:10px;transform:translateX(-50%);width:min(calc(100% - 28px),362px);display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;align-items:end;padding:12px 14px 14px;background:#fff;border:1px solid #e8edf5;border-radius:24px;box-shadow:0 -10px 28px rgba(15,23,42,.08);z-index:50;box-sizing:border-box}
.nurse-bottom-link{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-decoration:none;color:#8b98af;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;position:relative;min-height:54px}
.nurse-bottom-link svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-bottom-link.active{color:#5d55ff}
.nurse-bottom-link.center{margin-top:-28px}
.nurse-bottom-link.center .nurse-bottom-icon{width:54px;height:54px;border-radius:18px;background:#0f1835;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 22px rgba(15,24,53,.24);border:4px solid #fff}
.nurse-bottom-link.center .nurse-bottom-icon svg{width:26px;height:26px}
.nurse-bottom-link.center .nurse-bottom-text{margin-top:4px}
@media (min-width:700px){body[data-route="dashboard"] .page-body--no-topbar{padding:16px 0 32px !important}.nurse-mobile{width:390px;border-radius:36px;overflow:hidden;box-shadow:0 28px 70px rgba(48,60,110,.18)}.nurse-bottom-nav{bottom:16px;width:362px}}
@media (max-width:389px){.nurse-mobile{width:100%}.nurse-clock strong{font-size:46px}.nurse-services{gap:10px}.nurse-service-icon{max-width:68px}.nurse-finance-card strong{font-size:12px}.nurse-bottom-nav{width:calc(100% - 28px)}}
</style>
<div class="nurse-mobile">
    <section class="nurse-hero">
        <div class="nurse-topbar">
            <div class="nurse-user">
                <div class="nurse-avatar"><?php echo e($userInitials); ?></div>
                <div class="nurse-user-meta">
                    <span><?php echo e($greeting); ?></span>
                    <strong><?php echo e($userName); ?></strong>
                </div>
            </div>
            <a class="nurse-bell" href="index.php?route=notifications" aria-label="Buka notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4a4 4 0 0 0-4 4v2.2c0 .8-.24 1.58-.68 2.25L6 14.5h12l-1.32-2.05A4.23 4.23 0 0 1 16 10.2V8a4 4 0 0 0-4-4Z"></path><path d="M10 18a2 2 0 0 0 4 0"></path></svg>
            </a>
        </div>
        <div class="nurse-clock">
            <strong id="nurse-live-clock"><?php echo e(date('H.i.s')); ?></strong>
            <span id="nurse-live-date"><?php echo e(strtoupper(date('l, j F Y'))); ?></span>
        </div>
    </section>

    <section class="nurse-card nurse-summary">
        <div class="nurse-attendance">
            <div class="nurse-attendance-item">
                <div class="nurse-attendance-icon"><?php echo nurse_dashboard_icon('clock'); ?></div>
                <small>Jam Kerja</small>
                <strong><?php echo e($jamKerja); ?></strong>
                <span class="sub"><?php echo e($todayShift); ?></span>
            </div>
            <div class="nurse-attendance-item">
                <div class="nurse-attendance-icon success"><?php echo nurse_dashboard_icon('arrow-in'); ?></div>
                <small>Jam Masuk</small>
                <strong><?php echo e($jamMasuk); ?></strong>
                <span class="sub"><?php echo $jamMasuk === 'Belum' ? 'Belum' : 'Tercatat'; ?></span>
            </div>
            <div class="nurse-attendance-item">
                <div class="nurse-attendance-icon danger"><?php echo nurse_dashboard_icon('arrow-out'); ?></div>
                <small>Jam Pulang</small>
                <strong><?php echo e($jamPulang); ?></strong>
                <span class="sub"><?php echo $jamPulang === 'Belum' ? 'Belum' : 'Tercatat'; ?></span>
            </div>
        </div>

        <div class="nurse-finance-grid">
            <a class="nurse-card nurse-finance-card payroll" href="index.php?route=payroll">
                <div class="nurse-finance-icon">$</div>
                <small>Payroll</small>
                <strong><?php echo e(nurse_dashboard_rupiah($payrollAmount)); ?></strong>
            </a>
            <a class="nurse-card nurse-finance-card reimburse" href="index.php?route=reimbursements">
                <div class="nurse-finance-icon">↻</div>
                <small>Reimburse</small>
                <strong><?php echo e(nurse_dashboard_rupiah($reimbursementTotal)); ?></strong>
            </a>
            <a class="nurse-card nurse-finance-card kasbon" href="index.php?route=cash-advance">
                <div class="nurse-finance-icon">▣</div>
                <small>Kasbon</small>
                <strong><?php echo e(nurse_dashboard_rupiah($cashAdvanceBalance)); ?></strong>
            </a>
        </div>
    </section>

    <a class="nurse-cta" href="index.php?route=attendance/in">
        <div>
            <small>Mulai hari ini</small>
            <strong>Rekam Kehadiran</strong>
        </div>
        <div class="nurse-cta-badge"><?php echo nurse_dashboard_icon('fingerprint'); ?></div>
    </a>

    <section class="nurse-section">
        <div class="nurse-section-head">
            <h3>Layanan Cepat</h3>
            <a href="index.php?route=dashboard/menu">Semua</a>
        </div>
        <div class="nurse-services">
            <?php foreach ($serviceTiles as $tile): ?>
                <a class="nurse-service <?php echo e($tile['accent']); ?>" href="index.php?route=<?php echo e($tile['route']); ?>">
                    <div class="nurse-service-icon"><?php echo nurse_dashboard_icon($tile['icon']); ?></div>
                    <span><?php echo e($tile['label']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="nurse-activities">
        <div class="nurse-section-head">
            <h3>Aktivitas Terakhir</h3>
            <a href="index.php?route=attendance-log">Lihat</a>
        </div>
        <div class="nurse-activity-list">
            <?php foreach ($activityCards as $card): ?>
                <a class="nurse-activity-card" href="index.php?route=<?php echo e($card['route']); ?>">
                    <div class="nurse-activity-icon <?php echo e($card['tone']); ?>"><?php echo nurse_dashboard_icon($card['icon']); ?></div>
                    <div class="nurse-activity-meta">
                        <strong><?php echo e($card['title']); ?></strong>
                        <span><?php echo e($card['caption']); ?></span>
                    </div>
                    <svg class="nurse-activity-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<nav class="nurse-bottom-nav" aria-label="Navigasi dashboard perawat">
    <a class="nurse-bottom-link active" href="index.php?route=dashboard">
        <span class="nurse-bottom-icon"><?php echo nurse_dashboard_icon('home'); ?></span>
        <span class="nurse-bottom-text">Home</span>
    </a>
    <a class="nurse-bottom-link" href="index.php?route=attendance-log">
        <span class="nurse-bottom-icon"><?php echo nurse_dashboard_icon('history'); ?></span>
        <span class="nurse-bottom-text">History</span>
    </a>
    <a class="nurse-bottom-link center" href="index.php?route=attendance/in" aria-label="Absen cepat">
        <span class="nurse-bottom-icon"><?php echo nurse_dashboard_icon('fingerprint'); ?></span>
        <span class="nurse-bottom-text">Absen</span>
    </a>
    <a class="nurse-bottom-link" href="index.php?route=trip-data">
        <span class="nurse-bottom-icon"><?php echo nurse_dashboard_icon('star'); ?></span>
        <span class="nurse-bottom-text">Dinas</span>
    </a>
    <a class="nurse-bottom-link" href="index.php?route=profile">
        <span class="nurse-bottom-icon"><?php echo nurse_dashboard_icon('profile'); ?></span>
        <span class="nurse-bottom-text">Profile</span>
    </a>
</nav>
<script>
(function(){
    const clockEl = document.getElementById('nurse-live-clock');
    const dateEl = document.getElementById('nurse-live-date');
    if (!clockEl || !dateEl) return;
    const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const pad = (n) => String(n).padStart(2, '0');
    const tick = () => {
        const now = new Date();
        clockEl.textContent = `${pad(now.getHours())}.${pad(now.getMinutes())}.${pad(now.getSeconds())}`;
        dateEl.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`.toUpperCase();
    };
    tick();
    setInterval(tick, 1000);
})();
</script>
