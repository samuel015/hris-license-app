<?php
if (!function_exists('doctor_menu_icon')) {
    function doctor_menu_icon($name)
    {
        switch ($name) {
            case 'calendar':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="6" width="16" height="14" rx="3"></rect><path d="M8 3v4M16 3v4M4 10h16"></path></svg>';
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
            case 'brief':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"></rect><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path><path d="M4 12h16"></path></svg>';
            case 'wallet':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"></path><path d="M4 9V7a2 2 0 0 1 2-2h10"></path><path d="M16 13h4"></path></svg>';
            case 'fingerprint':
            default:
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0-6 6"></path><path d="M12 3a6 6 0 0 1 6 6"></path><path d="M6 11c0-3.31 2.69-6 6-6s6 2.69 6 6"></path><path d="M9 12v1.5a4.5 4.5 0 0 0 9 0V11"></path><path d="M12 10v6.5a3 3 0 0 1-6 0V13"></path><path d="M15 13v1.75a1.75 1.75 0 1 1-3.5 0V12"></path></svg>';
        }
    }
}
$menuTiles = [
    ['label' => 'Absensi', 'route' => 'attendance-check', 'icon' => 'fingerprint', 'tone' => 'cyan'],
    ['label' => 'Jadwal Klinik', 'route' => 'meetings', 'icon' => 'calendar', 'tone' => 'blue'],
    ['label' => 'Cuti & Izin', 'route' => 'leave', 'icon' => 'calendar', 'tone' => 'slate'],
    ['label' => 'Reimburse', 'route' => 'reimbursements', 'icon' => 'wallet', 'tone' => 'amber'],
    ['label' => 'Lembur', 'route' => 'overtime-request', 'icon' => 'bolt', 'tone' => 'gold'],
    ['label' => 'Change Password', 'route' => 'profile', 'icon' => 'lock', 'tone' => 'violet'],
    ['label' => 'History Absen', 'route' => 'attendance-log', 'icon' => 'history', 'tone' => 'indigo'],
    ['label' => 'Jadwal Medis', 'route' => 'meetings', 'icon' => 'brief', 'tone' => 'rose'],
    ['label' => 'Slip Gaji', 'route' => 'payroll', 'icon' => 'wallet', 'tone' => 'orange'],
    ['label' => 'Notifikasi', 'route' => 'notifications', 'icon' => 'grid', 'tone' => 'mint'],
    ['label' => 'Profile', 'route' => 'profile', 'icon' => 'profile', 'tone' => 'sky'],
    ['label' => 'Logout', 'route' => 'logout', 'icon' => 'lock', 'tone' => 'rose'],
];
?>
<style>
body[data-route="dashboard/menu"].immersive-role-dashboard{background:linear-gradient(180deg,#f1f7ff 0%,#edf2f8 100%)}
body[data-route="dashboard/menu"] .page-body--no-topbar{padding:0 !important;display:flex;justify-content:center}
body[data-route="dashboard/menu"] .main-panel--full{padding:0;background:transparent}
.doctor-menu-shell{width:min(100%,390px);min-height:100vh;margin:0 auto;padding:0 0 116px;position:relative;background:transparent}
.doctor-menu-head{background:linear-gradient(160deg,#1f7ed4 0%,#1764d1 56%,#23a0e0 100%);color:#fff;padding:44px 28px 30px;border-radius:0 0 34px 34px;box-shadow:0 20px 46px rgba(26,93,190,.18)}
.doctor-menu-head small{display:block;font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;opacity:.78}
.doctor-menu-head-row{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-top:10px}.doctor-menu-head h1{margin:0;font-size:22px;letter-spacing:-.04em}
.doctor-menu-close{width:52px;height:52px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);box-shadow:0 12px 24px rgba(17,24,39,.12);text-decoration:none;color:#fff;backdrop-filter:blur(12px)}
.doctor-menu-close svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.doctor-menu-grid{padding:28px 22px 0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px 14px}.doctor-menu-tile{text-decoration:none;color:#5b6982;display:flex;flex-direction:column;align-items:center;gap:10px}.doctor-menu-tile-box{width:64px;height:64px;border-radius:20px;background:#fff;border:1px solid #e9eef6;box-shadow:0 10px 24px rgba(15,23,42,.06);display:flex;align-items:center;justify-content:center}.doctor-menu-tile-box svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}.doctor-menu-tile span{font-size:11px;font-weight:800;line-height:1.35;text-align:center;letter-spacing:-.01em}
.doctor-menu-tile-box.cyan{background:#eefbff;color:#0ea5e9}.doctor-menu-tile-box.slate{background:#ffffff;color:#64748b}.doctor-menu-tile-box.blue{background:#eef8ff;color:#1b7bdb}.doctor-menu-tile-box.amber{background:#fff8e8;color:#d97706}.doctor-menu-tile-box.gold{background:#fff8dd;color:#d4a000}.doctor-menu-tile-box.violet{background:#f7f2ff;color:#7c3aed}.doctor-menu-tile-box.indigo{background:#f1efff;color:#5851ff}.doctor-menu-tile-box.rose{background:#fff1f5;color:#e11d48}.doctor-menu-tile-box.orange{background:#fff1e8;color:#f97316}.doctor-menu-tile-box.mint{background:#effff7;color:#10b981}.doctor-menu-tile-box.sky{background:#eefbff;color:#0284c7}
.doctor-menu-bottom{position:fixed;left:50%;bottom:10px;transform:translateX(-50%);width:min(calc(100% - 28px),362px);display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;align-items:end;padding:12px 14px 14px;background:#fff;border:1px solid #e8edf5;border-radius:24px;box-shadow:0 -10px 28px rgba(15,23,42,.08);z-index:50;box-sizing:border-box}
.doctor-menu-bottom-link{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-decoration:none;color:#8b98af;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;min-height:54px}.doctor-menu-bottom-link svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}.doctor-menu-bottom-link.center{margin-top:-28px}.doctor-menu-bottom-link.center .doctor-menu-bottom-icon{width:54px;height:54px;border-radius:18px;background:#0f1835;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 22px rgba(15,24,53,.24);border:4px solid #fff}.doctor-menu-bottom-link.center .doctor-menu-bottom-icon svg{width:26px;height:26px}.doctor-menu-bottom-link.active{color:#1b7bdb}
@media (min-width:700px){body[data-route="dashboard/menu"] .page-body--no-topbar{padding:16px 0 32px !important}.doctor-menu-shell{width:390px;border-radius:36px;overflow:hidden;box-shadow:0 28px 70px rgba(48,60,110,.18)}.doctor-menu-bottom{bottom:16px;width:362px}}
@media (max-width:389px){.doctor-menu-grid{padding-inline:18px;gap:16px 10px}.doctor-menu-tile-box{width:60px;height:60px}.doctor-menu-bottom{width:calc(100% - 28px)}}
</style>
<div class="doctor-menu-shell">
    <section class="doctor-menu-head">
        <small>Navigasi</small>
        <div class="doctor-menu-head-row">
            <div><h1>Semua Menu</h1></div>
            <a class="doctor-menu-close" href="index.php?route=dashboard" aria-label="Tutup menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12"></path><path d="M18 6 6 18"></path></svg>
            </a>
        </div>
    </section>
    <section class="doctor-menu-grid">
        <?php foreach ($menuTiles as $tile): ?>
            <a class="doctor-menu-tile" href="index.php?route=<?php echo e($tile['route']); ?>">
                <div class="doctor-menu-tile-box <?php echo e($tile['tone']); ?>"><?php echo doctor_menu_icon($tile['icon']); ?></div>
                <span><?php echo e($tile['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </section>
</div>
<nav class="doctor-menu-bottom" aria-label="Navigasi dashboard dokter">
    <a class="doctor-menu-bottom-link active" href="index.php?route=dashboard">
        <span class="doctor-menu-bottom-icon"><?php echo doctor_menu_icon('home'); ?></span>
        <span>Home</span>
    </a>
    <a class="doctor-menu-bottom-link" href="index.php?route=attendance-log">
        <span class="doctor-menu-bottom-icon"><?php echo doctor_menu_icon('history'); ?></span>
        <span>History</span>
    </a>
    <a class="doctor-menu-bottom-link center" href="index.php?route=attendance/in">
        <span class="doctor-menu-bottom-icon"><?php echo doctor_menu_icon('fingerprint'); ?></span>
        <span>Absen</span>
    </a>
    <a class="doctor-menu-bottom-link" href="index.php?route=meetings">
        <span class="doctor-menu-bottom-icon"><?php echo doctor_menu_icon('calendar'); ?></span>
        <span>Jadwal</span>
    </a>
    <a class="doctor-menu-bottom-link" href="index.php?route=profile">
        <span class="doctor-menu-bottom-icon"><?php echo doctor_menu_icon('profile'); ?></span>
        <span>Profile</span>
    </a>
</nav>
