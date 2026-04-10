<?php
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
            case 'fingerprint':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0-6 6"></path><path d="M12 3a6 6 0 0 1 6 6"></path><path d="M6 11c0-3.31 2.69-6 6-6s6 2.69 6 6"></path><path d="M9 12v1.5a4.5 4.5 0 0 0 9 0V11"></path><path d="M12 10v6.5a3 3 0 0 1-6 0V13"></path><path d="M15 13v1.75a1.75 1.75 0 1 1-3.5 0V12"></path></svg>';
            case 'brief':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"></rect><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path><path d="M4 12h16"></path></svg>';
            case 'wifi':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 8a16 16 0 0 1 20 0"></path><path d="M5 12a11 11 0 0 1 14 0"></path><path d="M8.5 15.5a6 6 0 0 1 7 0"></path><circle cx="12" cy="19" r="1"></circle></svg>';
            case 'clipboard':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="5" width="12" height="16" rx="2"></rect><path d="M9 5.5h6"></path><path d="M9 10h6M9 14h6"></path></svg>';
            case 'heart':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.6-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.4-7 10-7 10Z"></path><path d="M9 12h6"></path><path d="M12 9v6"></path></svg>';
            case 'monitor':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="11" rx="2"></rect><path d="M10 20h4"></path><path d="M12 16v4"></path></svg>';
            case 'logout':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17 15 12 10 7"></path><path d="M15 12H4"></path><path d="M13 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"></path></svg>';
            default:
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle></svg>';
        }
    }
}

$menuTiles = [
    ['label' => 'Absensi', 'route' => 'attendance-check', 'icon' => 'fingerprint', 'tone' => 'cyan'],
    ['label' => 'Kartu Pegawai', 'route' => 'profile', 'icon' => 'brief', 'tone' => 'slate'],
    ['label' => 'Cuti & Izin', 'route' => 'leave', 'icon' => 'wifi', 'tone' => 'blue'],
    ['label' => 'Dinas Luar', 'route' => 'trip-attendance', 'icon' => 'clipboard', 'tone' => 'amber'],
    ['label' => 'Lembur', 'route' => 'overtime-request', 'icon' => 'bolt', 'tone' => 'gold'],
    ['label' => 'Change Password', 'route' => 'profile', 'icon' => 'lock', 'tone' => 'violet'],
    ['label' => 'History Absen', 'route' => 'attendance-log', 'icon' => 'history', 'tone' => 'indigo'],
    ['label' => 'History Dinas', 'route' => 'trip-data', 'icon' => 'calendar', 'tone' => 'rose'],
    ['label' => 'History Lembur', 'route' => 'overtime-data', 'icon' => 'bolt', 'tone' => 'orange'],
    ['label' => 'Euforia', 'route' => 'notifications', 'icon' => 'star', 'tone' => 'mint'],
    ['label' => 'Pengajuan Absensi', 'route' => 'attendance/in', 'icon' => 'clipboard', 'tone' => 'sky'],
    ['label' => 'Kunjungan', 'route' => 'visits', 'icon' => 'send', 'tone' => 'sand'],
    ['label' => 'Penugasan', 'route' => 'assignments', 'icon' => 'brief', 'tone' => 'indigo'],
    ['label' => 'Rapat Kerja', 'route' => 'meetings', 'icon' => 'monitor', 'tone' => 'pink'],
    ['label' => 'Visit Dokter', 'route' => 'doctor-visits', 'icon' => 'heart', 'tone' => 'sky'],
    ['label' => 'Profile', 'route' => 'profile', 'icon' => 'profile', 'tone' => 'rose'],
    ['label' => 'Logout', 'route' => 'logout', 'icon' => 'logout', 'tone' => 'rose'],
];
?>
<style>
body[data-route="dashboard/menu"].immersive-role-dashboard{background:linear-gradient(180deg,#f4f6ff 0%,#edf1f8 100%)}
body[data-route="dashboard/menu"] .page-body--no-topbar{padding:0 !important;display:flex;justify-content:center}
body[data-route="dashboard/menu"] .main-panel--full{padding:0;background:transparent}
.nurse-menu-shell{width:min(100%,390px);min-height:100vh;margin:0 auto;padding:0 0 116px;position:relative;background:transparent}
.nurse-menu-head{background:linear-gradient(160deg,#6057ff 0%,#4c38f5 56%,#8a33ff 100%);color:#fff;padding:44px 28px 30px;border-radius:0 0 34px 34px;box-shadow:0 20px 46px rgba(82,62,245,.18)}
.nurse-menu-head small{display:block;font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;opacity:.78}
.nurse-menu-head-row{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-top:10px}
.nurse-menu-head h1{margin:0;font-size:22px;letter-spacing:-.04em}
.nurse-menu-close{width:52px;height:52px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);box-shadow:0 12px 24px rgba(17,24,39,.12);text-decoration:none;color:#fff;backdrop-filter:blur(12px)}
.nurse-menu-close svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-menu-grid{padding:28px 22px 0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px 14px}
.nurse-menu-tile{text-decoration:none;color:#5b6982;display:flex;flex-direction:column;align-items:center;gap:10px}
.nurse-menu-tile-box{width:64px;height:64px;border-radius:20px;background:#fff;border:1px solid #e9eef6;box-shadow:0 10px 24px rgba(15,23,42,.06);display:flex;align-items:center;justify-content:center}
.nurse-menu-tile-box svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-menu-tile span{font-size:11px;font-weight:800;line-height:1.35;text-align:center;letter-spacing:-.01em}
.nurse-menu-tile-box.cyan{background:#f2fcff;color:#0ea5e9}.nurse-menu-tile-box.slate{background:#ffffff;color:#64748b}.nurse-menu-tile-box.blue{background:#f1f7ff;color:#2563eb}.nurse-menu-tile-box.amber{background:#fff8e8;color:#d97706}.nurse-menu-tile-box.gold{background:#fff8dd;color:#d4a000}.nurse-menu-tile-box.violet{background:#f7f2ff;color:#7c3aed}.nurse-menu-tile-box.indigo{background:#f1efff;color:#5851ff}.nurse-menu-tile-box.rose{background:#fff1f5;color:#e11d48}.nurse-menu-tile-box.orange{background:#fff1e8;color:#f97316}.nurse-menu-tile-box.mint{background:#effff7;color:#10b981}.nurse-menu-tile-box.sky{background:#eefbff;color:#0ea5e9}.nurse-menu-tile-box.sand{background:#fff9ea;color:#f59e0b}.nurse-menu-bottom{position:fixed;left:50%;bottom:10px;transform:translateX(-50%);width:min(calc(100% - 28px),362px);display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;align-items:end;padding:12px 14px 14px;background:#fff;border:1px solid #e8edf5;border-radius:24px;box-shadow:0 -10px 28px rgba(15,23,42,.08);z-index:50;box-sizing:border-box}
.nurse-menu-bottom-link{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-decoration:none;color:#8b98af;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;min-height:54px}
.nurse-menu-bottom-link svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.nurse-menu-bottom-link.center{margin-top:-28px}.nurse-menu-bottom-link.center .nurse-menu-bottom-icon{width:54px;height:54px;border-radius:18px;background:#0f1835;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 22px rgba(15,24,53,.24);border:4px solid #fff}.nurse-menu-bottom-link.center .nurse-menu-bottom-icon svg{width:26px;height:26px}.nurse-menu-bottom-link.active{color:#5d55ff}
@media (min-width:700px){body[data-route="dashboard/menu"] .page-body--no-topbar{padding:16px 0 32px !important}.nurse-menu-shell{width:390px;border-radius:36px;overflow:hidden;box-shadow:0 28px 70px rgba(48,60,110,.18)}.nurse-menu-bottom{bottom:16px;width:362px}}
@media (max-width:389px){.nurse-menu-grid{padding-inline:18px;gap:16px 10px}.nurse-menu-tile-box{width:60px;height:60px}.nurse-menu-bottom{width:calc(100% - 28px)}}
</style>
<div class="nurse-menu-shell">
    <section class="nurse-menu-head">
        <small>Navigasi</small>
        <div class="nurse-menu-head-row">
            <div>
                <h1>Semua Menu</h1>
            </div>
            <a class="nurse-menu-close" href="index.php?route=dashboard" aria-label="Tutup menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12"></path><path d="M18 6 6 18"></path></svg>
            </a>
        </div>
    </section>

    <section class="nurse-menu-grid">
        <?php foreach ($menuTiles as $tile): ?>
            <a class="nurse-menu-tile" href="index.php?route=<?php echo e($tile['route']); ?>">
                <div class="nurse-menu-tile-box <?php echo e($tile['tone']); ?>"><?php echo nurse_dashboard_icon($tile['icon']); ?></div>
                <span><?php echo e($tile['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </section>
</div>
<nav class="nurse-menu-bottom" aria-label="Navigasi dashboard perawat">
    <a class="nurse-menu-bottom-link active" href="index.php?route=dashboard">
        <span class="nurse-menu-bottom-icon"><?php echo nurse_dashboard_icon('home'); ?></span>
        <span>Home</span>
    </a>
    <a class="nurse-menu-bottom-link" href="index.php?route=attendance-log">
        <span class="nurse-menu-bottom-icon"><?php echo nurse_dashboard_icon('history'); ?></span>
        <span>History</span>
    </a>
    <a class="nurse-menu-bottom-link center" href="index.php?route=attendance/in" aria-label="Absen cepat">
        <span class="nurse-menu-bottom-icon"><?php echo nurse_dashboard_icon('fingerprint'); ?></span>
        <span>Absen</span>
    </a>
    <a class="nurse-menu-bottom-link" href="index.php?route=trip-data">
        <span class="nurse-menu-bottom-icon"><?php echo nurse_dashboard_icon('star'); ?></span>
        <span>Dinas</span>
    </a>
    <a class="nurse-menu-bottom-link" href="index.php?route=profile">
        <span class="nurse-menu-bottom-icon"><?php echo nurse_dashboard_icon('profile'); ?></span>
        <span>Profile</span>
    </a>
</nav>
