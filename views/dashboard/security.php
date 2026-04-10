<?php
if (!function_exists('security_dashboard_rupiah')) {
    function security_dashboard_rupiah($value)
    {
        return 'Rp ' . number_format((int) $value, 0, ',', '.');
    }
}
if (!function_exists('security_dashboard_initials')) {
    function security_dashboard_initials($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'S';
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
        return $letters ?: 'S';
    }
}
if (!function_exists('security_dashboard_icon')) {
    function security_dashboard_icon($name)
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
            case 'home':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5"></path><path d="M6 9.5V20h12V9.5"></path></svg>';
            case 'profile':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3 4.2-4.5 7-4.5S17.5 16 19 19"></path></svg>';
            case 'clock':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 2.5"></path></svg>';
            case 'arrow-in':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"></path><path d="M12 5l7 7-7 7"></path></svg>';
            case 'map':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6.5 9 4l6 2 5-2v13.5L15 20l-6-2-5 2V6.5Z"></path><path d="M9 4v14"></path><path d="M15 6v14"></path></svg>';
            case 'shield':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-2.7 7.64-7 9-4.3-1.36-7-4.5-7-9V6l7-3Z"></path><path d="m9.5 12 1.7 1.7 3.8-4.2"></path></svg>';
            case 'alert':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 9v4"></path><path d="M12 17h.01"></path><path d="M10.3 3.8 2.6 17.1a2 2 0 0 0 1.73 3h15.34a2 2 0 0 0 1.73-3L13.7 3.8a2 2 0 0 0-3.4 0Z"></path></svg>';
            case 'brief':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"></rect><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path><path d="M4 12h16"></path></svg>';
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
$userInitials = security_dashboard_initials($userName ?? 'Security');
$patrolToday = (int) ($securityMetrics['patrol_today'] ?? 0);
$validToday = (int) ($securityMetrics['valid_today'] ?? 0);
$outsideToday = (int) ($securityMetrics['outside_radius_today'] ?? 0);
$checkpointTotal = (int) ($securityMetrics['checkpoints_total'] ?? 0);
$assignmentTotal = (int) ($securityMetrics['assignment_total'] ?? 0);
$incidentNotes = (int) ($securityMetrics['incident_notes'] ?? 0);
$lastCheckpoint = trim((string) ($securityMetrics['last_checkpoint'] ?? '-')) ?: '-';
$lastScanTime = trim((string) ($securityMetrics['last_scan_time'] ?? '-')) ?: '-';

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
    ['label' => 'Patroli', 'route' => 'security-patrol', 'accent' => 'cyan', 'icon' => 'shield'],
    ['label' => 'Penugasan', 'route' => 'assignments', 'accent' => 'blue', 'icon' => 'brief'],
    ['label' => 'Absensi', 'route' => 'attendance-check', 'accent' => 'indigo', 'icon' => 'fingerprint'],
    ['label' => 'Dinas Luar', 'route' => 'trip-attendance', 'accent' => 'amber', 'icon' => 'map'],
    ['label' => 'Lembur', 'route' => 'overtime-request', 'accent' => 'orange', 'icon' => 'bolt'],
    ['label' => 'Lainnya', 'route' => 'dashboard/menu', 'accent' => 'slate', 'icon' => 'grid'],
];

$activityCards = [
    ['title' => 'Riwayat Patroli', 'caption' => 'Checkpoint terakhir: ' . $lastCheckpoint, 'route' => 'security-patrol', 'icon' => 'shield', 'tone' => 'cyan'],
    ['title' => 'Penugasan Security', 'caption' => 'Pantau penugasan dan coverage area', 'route' => 'assignments', 'icon' => 'brief', 'tone' => 'blue'],
    ['title' => 'Riwayat Dinas', 'caption' => 'Laporan pengamanan lapangan', 'route' => 'trip-data', 'icon' => 'map', 'tone' => 'amber'],
];
?>
<style>
body[data-route="dashboard"].immersive-role-dashboard{background:linear-gradient(180deg,#edf2fb 0%,#e8eef8 100%)}
body[data-route="dashboard"] .page-body--no-topbar{padding:0 !important;display:flex;justify-content:center}
body[data-route="dashboard"] .main-panel--full{padding:0;background:transparent}
.security-mobile{width:min(100%,390px);min-height:100vh;margin:0 auto;padding:0 0 116px;display:flex;flex-direction:column;gap:18px;position:relative}
.security-hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#0b1634 0%,#10305f 54%,#0f6d7b 100%);border-radius:0 0 34px 34px;padding:18px 18px 118px;color:#fff;box-shadow:0 20px 46px rgba(12,28,62,.25)}
.security-hero::after{content:'';position:absolute;right:-34px;bottom:10px;width:140px;height:140px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.18),rgba(255,255,255,0));pointer-events:none}
.security-topbar{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.security-user{display:flex;align-items:center;gap:12px;min-width:0}
.security-avatar{width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.24);font-size:17px;font-weight:900;box-shadow:0 10px 20px rgba(17,24,39,.16)}
.security-user-meta span{display:block;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;opacity:.84}
.security-user-meta strong{display:block;margin-top:5px;font-size:18px;line-height:1.2;max-width:210px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.security-bell{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.24);backdrop-filter:blur(10px)}
.security-bell svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-clock{text-align:center;margin-top:20px}
.security-clock strong{display:block;font-size:52px;line-height:.95;font-weight:900;letter-spacing:-.06em;text-shadow:0 6px 18px rgba(7,15,30,.24)}
.security-clock span{display:block;margin-top:10px;font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;opacity:.88}
.security-card{background:#fff;border:1px solid #e5edf7;box-shadow:0 16px 30px rgba(15,23,42,.08)}
.security-summary{margin:-78px 14px 0;padding:16px 14px 18px;border-radius:30px}
.security-attendance{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0}
.security-attendance-item{padding:14px 8px;text-align:center;position:relative}
.security-attendance-item + .security-attendance-item::before{content:'';position:absolute;left:0;top:16px;bottom:16px;width:1px;background:#ebeff6}
.security-attendance-icon{width:36px;height:36px;margin:0 auto 10px;border-radius:14px;background:#ebf9ff;display:flex;align-items:center;justify-content:center;color:#0f8ba5}
.security-attendance-icon.success{background:#eefcf4;color:#1f9d61}.security-attendance-icon.danger{background:#fff3f3;color:#f46060}
.security-attendance-icon svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-attendance-item small{display:block;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#8c99b2}
.security-attendance-item strong{display:block;margin-top:8px;font-size:16px;color:#152238;letter-spacing:-.04em;line-height:1.25}
.security-attendance-item .sub{display:block;margin-top:4px;font-size:12px;color:#6f7f96}
.security-kpi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:16px}
.security-kpi-card{padding:14px 12px;border-radius:20px;text-decoration:none;color:#17253d;text-align:center}
.security-kpi-icon{width:38px;height:38px;margin:0 auto 10px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:900}
.security-kpi-card small{display:block;font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#8c99b2;min-height:24px}
.security-kpi-card strong{display:block;margin-top:6px;font-size:13px;line-height:1.4;letter-spacing:-.03em;word-break:break-word}
.security-kpi-card.checkpoints .security-kpi-icon{background:#ecfbff;color:#0f8ba5}.security-kpi-card.valid .security-kpi-icon{background:#eefcf4;color:#1f9d61}.security-kpi-card.incidents .security-kpi-icon{background:#fff5e8;color:#d97706}
.security-cta{margin:0 14px;display:flex;align-items:center;justify-content:space-between;gap:14px;padding:18px 18px;border-radius:26px;background:linear-gradient(135deg,#0f2f64 0%,#0f6d7b 100%);color:#fff;text-decoration:none;box-shadow:0 18px 34px rgba(15,57,100,.22);position:relative;overflow:hidden}
.security-cta::after{content:'';position:absolute;right:-22px;top:-10px;width:120px;height:120px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.16),rgba(255,255,255,0));pointer-events:none}
.security-cta small{display:block;font-size:10px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;opacity:.84}
.security-cta strong{display:block;margin-top:8px;font-size:18px;line-height:1.15;letter-spacing:-.04em}
.security-cta-badge{position:relative;z-index:1;width:60px;height:60px;border-radius:20px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;backdrop-filter:blur(8px)}
.security-cta-badge svg{width:30px;height:30px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-section{padding:0 14px}
.security-section-head{display:flex;align-items:center;justify-content:space-between;gap:12px}
.security-section-head h3{margin:0;font-size:15px;color:#17253d;letter-spacing:-.03em}
.security-section-head a{text-decoration:none;font-size:11px;font-weight:900;letter-spacing:.12em;text-transform:uppercase;color:#0f6d7b}
.security-services{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-top:10px}
.security-service{display:flex;flex-direction:column;align-items:center;gap:10px;text-decoration:none;color:#1d2a40}
.security-service-icon{width:100%;max-width:74px;aspect-ratio:1/1;border-radius:18px;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 18px rgba(15,23,42,.08)}
.security-service-icon svg{width:22px;height:22px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-service span{font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;text-align:center;line-height:1.3}
.security-service.cyan .security-service-icon{background:#0f8ba5}.security-service.blue .security-service-icon{background:#1d4ed8}.security-service.indigo .security-service-icon{background:#3344dc}.security-service.amber .security-service-icon{background:#d97706}.security-service.orange .security-service-icon{background:#f97316}.security-service.slate .security-service-icon{background:#334155}
.security-activities{padding:0 14px}
.security-activity-list{display:flex;flex-direction:column;gap:14px;margin-top:12px}
.security-activity-card{display:flex;align-items:center;gap:14px;padding:18px;border-radius:24px;background:#fff;border:1px solid #edf1f7;box-shadow:0 10px 24px rgba(15,23,42,.06);text-decoration:none;color:#17253d}
.security-activity-icon{width:46px;height:46px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex:0 0 auto}
.security-activity-icon svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-activity-icon.cyan{background:#ecfbff;color:#0f8ba5}.security-activity-icon.blue{background:#eef4ff;color:#1d4ed8}.security-activity-icon.amber{background:#fff7ea;color:#d97706}
.security-activity-meta{min-width:0;flex:1 1 auto}
.security-activity-meta strong{display:block;font-size:15px;color:#17253d;letter-spacing:-.03em}.security-activity-meta span{display:block;margin-top:4px;font-size:12px;color:#7a879d;line-height:1.5}
.security-activity-arrow{width:20px;height:20px;stroke:#c6cfdd;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex:0 0 auto}
.security-bottom-nav{position:fixed;left:50%;bottom:10px;transform:translateX(-50%);width:min(calc(100% - 28px),362px);display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;align-items:end;padding:12px 14px 14px;background:#fff;border:1px solid #e8edf5;border-radius:24px;box-shadow:0 -10px 28px rgba(15,23,42,.08);z-index:50;box-sizing:border-box}
.security-bottom-link{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-decoration:none;color:#8b98af;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;position:relative;min-height:54px}
.security-bottom-link svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-bottom-link.active{color:#0f6d7b}
.security-bottom-link.center{margin-top:-28px}.security-bottom-link.center .security-bottom-icon{width:54px;height:54px;border-radius:18px;background:#0b1634;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 22px rgba(11,22,52,.24);border:4px solid #fff}.security-bottom-link.center .security-bottom-icon svg{width:26px;height:26px}.security-bottom-link.center .security-bottom-text{margin-top:4px}
@media (min-width:700px){body[data-route="dashboard"] .page-body--no-topbar{padding:16px 0 32px !important}.security-mobile{width:390px;border-radius:36px;overflow:hidden;box-shadow:0 28px 70px rgba(48,60,110,.18)}.security-bottom-nav{bottom:16px;width:362px}}
@media (max-width:389px){.security-mobile{width:100%}.security-clock strong{font-size:46px}.security-services{gap:10px}.security-service-icon{max-width:68px}.security-kpi-card strong{font-size:12px}.security-bottom-nav{width:calc(100% - 28px)}}
</style>
<div class="security-mobile">
    <section class="security-hero">
        <div class="security-topbar">
            <div class="security-user">
                <div class="security-avatar"><?php echo e($userInitials); ?></div>
                <div class="security-user-meta">
                    <span><?php echo e($greeting); ?></span>
                    <strong><?php echo e($userName); ?></strong>
                </div>
            </div>
            <a class="security-bell" href="index.php?route=notifications" aria-label="Buka notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4a4 4 0 0 0-4 4v2.2c0 .8-.24 1.58-.68 2.25L6 14.5h12l-1.32-2.05A4.23 4.23 0 0 1 16 10.2V8a4 4 0 0 0-4-4Z"></path><path d="M10 18a2 2 0 0 0 4 0"></path></svg>
            </a>
        </div>
        <div class="security-clock">
            <strong id="security-live-clock"><?php echo e(date('H.i.s')); ?></strong>
            <span id="security-live-date"><?php echo e(strtoupper(date('l, j F Y'))); ?></span>
        </div>
    </section>

    <section class="security-card security-summary">
        <div class="security-attendance">
            <div class="security-attendance-item">
                <div class="security-attendance-icon"><?php echo security_dashboard_icon('clock'); ?></div>
                <small>Jam Shift</small>
                <strong><?php echo e($jamKerja); ?></strong>
                <span class="sub"><?php echo e($todayShift); ?></span>
            </div>
            <div class="security-attendance-item">
                <div class="security-attendance-icon success"><?php echo security_dashboard_icon('shield'); ?></div>
                <small>Patroli Hari Ini</small>
                <strong><?php echo e((string) $patrolToday); ?></strong>
                <span class="sub"><?php echo e($validToday); ?> valid</span>
            </div>
            <div class="security-attendance-item">
                <div class="security-attendance-icon danger"><?php echo security_dashboard_icon('alert'); ?></div>
                <small>Status Radius</small>
                <strong><?php echo e((string) $outsideToday); ?></strong>
                <span class="sub">Di luar radius</span>
            </div>
        </div>

        <div class="security-kpi-grid">
            <a class="security-card security-kpi-card checkpoints" href="index.php?route=security-patrol">
                <div class="security-kpi-icon"><?php echo security_dashboard_icon('map'); ?></div>
                <small>Checkpoint Aktif</small>
                <strong><?php echo e((string) $checkpointTotal); ?> titik</strong>
            </a>
            <a class="security-card security-kpi-card valid" href="index.php?route=assignments">
                <div class="security-kpi-icon"><?php echo security_dashboard_icon('brief'); ?></div>
                <small>Penugasan</small>
                <strong><?php echo e((string) $assignmentTotal); ?> tugas</strong>
            </a>
            <a class="security-card security-kpi-card incidents" href="index.php?route=security-patrol">
                <div class="security-kpi-icon"><?php echo security_dashboard_icon('alert'); ?></div>
                <small>Temuan Shift</small>
                <strong><?php echo e((string) $incidentNotes); ?> catatan</strong>
            </a>
        </div>
    </section>

    <a class="security-cta" href="index.php?route=security-patrol">
        <div>
            <small>Operasional hari ini</small>
            <strong>Mulai Patroli</strong>
        </div>
        <div class="security-cta-badge"><?php echo security_dashboard_icon('shield'); ?></div>
    </a>

    <section class="security-section">
        <div class="security-section-head">
            <h3>Layanan Cepat</h3>
            <a href="index.php?route=dashboard/menu">Semua</a>
        </div>
        <div class="security-services">
            <?php foreach ($serviceTiles as $tile): ?>
                <a class="security-service <?php echo e($tile['accent']); ?>" href="index.php?route=<?php echo e($tile['route']); ?>">
                    <div class="security-service-icon"><?php echo security_dashboard_icon($tile['icon']); ?></div>
                    <span><?php echo e($tile['label']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="security-activities">
        <div class="security-section-head">
            <h3>Aktivitas Terakhir</h3>
            <a href="index.php?route=security-patrol">Lihat</a>
        </div>
        <div class="security-activity-list">
            <?php foreach ($activityCards as $card): ?>
                <a class="security-activity-card" href="index.php?route=<?php echo e($card['route']); ?>">
                    <div class="security-activity-icon <?php echo e($card['tone']); ?>"><?php echo security_dashboard_icon($card['icon']); ?></div>
                    <div class="security-activity-meta">
                        <strong><?php echo e($card['title']); ?></strong>
                        <span><?php echo e($card['caption']); ?></span>
                    </div>
                    <svg class="security-activity-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>
<nav class="security-bottom-nav" aria-label="Navigasi dashboard security">
    <a class="security-bottom-link active" href="index.php?route=dashboard">
        <span class="security-bottom-icon"><?php echo security_dashboard_icon('home'); ?></span>
        <span class="security-bottom-text">Home</span>
    </a>
    <a class="security-bottom-link" href="index.php?route=security-patrol">
        <span class="security-bottom-icon"><?php echo security_dashboard_icon('shield'); ?></span>
        <span class="security-bottom-text">Patroli</span>
    </a>
    <a class="security-bottom-link center" href="index.php?route=attendance/in" aria-label="Absen cepat">
        <span class="security-bottom-icon"><?php echo security_dashboard_icon('fingerprint'); ?></span>
        <span class="security-bottom-text">Absen</span>
    </a>
    <a class="security-bottom-link" href="index.php?route=assignments">
        <span class="security-bottom-icon"><?php echo security_dashboard_icon('brief'); ?></span>
        <span class="security-bottom-text">Tugas</span>
    </a>
    <a class="security-bottom-link" href="index.php?route=profile">
        <span class="security-bottom-icon"><?php echo security_dashboard_icon('profile'); ?></span>
        <span class="security-bottom-text">Profile</span>
    </a>
</nav>
<script>
(function(){
    const clockEl = document.getElementById('security-live-clock');
    const dateEl = document.getElementById('security-live-date');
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
