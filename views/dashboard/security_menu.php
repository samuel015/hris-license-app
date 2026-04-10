<?php
if (!function_exists('security_menu_icon')) {
    function security_menu_icon($name)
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
            case 'shield':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-2.7 7.64-7 9-4.3-1.36-7-4.5-7-9V6l7-3Z"></path><path d="m9.5 12 1.7 1.7 3.8-4.2"></path></svg>';
            case 'brief':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="7" width="16" height="12" rx="3"></rect><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"></path><path d="M4 12h16"></path></svg>';
            case 'map':
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6.5 9 4l6 2 5-2v13.5L15 20l-6-2-5 2V6.5Z"></path><path d="M9 4v14"></path><path d="M15 6v14"></path></svg>';
            case 'fingerprint':
            default:
                return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0-6 6"></path><path d="M12 3a6 6 0 0 1 6 6"></path><path d="M6 11c0-3.31 2.69-6 6-6s6 2.69 6 6"></path><path d="M9 12v1.5a4.5 4.5 0 0 0 9 0V11"></path><path d="M12 10v6.5a3 3 0 0 1-6 0V13"></path><path d="M15 13v1.75a1.75 1.75 0 1 1-3.5 0V12"></path></svg>';
        }
    }
}
$menuTiles = [
    ['label' => 'Patroli', 'route' => 'security-patrol', 'icon' => 'shield', 'tone' => 'cyan'],
    ['label' => 'Penugasan', 'route' => 'assignments', 'icon' => 'brief', 'tone' => 'slate'],
    ['label' => 'Absensi', 'route' => 'attendance-check', 'icon' => 'fingerprint', 'tone' => 'blue'],
    ['label' => 'Dinas Luar', 'route' => 'trip-attendance', 'icon' => 'map', 'tone' => 'amber'],
    ['label' => 'Lembur', 'route' => 'overtime-request', 'icon' => 'bolt', 'tone' => 'gold'],
    ['label' => 'History Absen', 'route' => 'attendance-log', 'icon' => 'history', 'tone' => 'indigo'],
    ['label' => 'History Dinas', 'route' => 'trip-data', 'icon' => 'calendar', 'tone' => 'rose'],
    ['label' => 'Riwayat Patroli', 'route' => 'security-patrol', 'icon' => 'shield', 'tone' => 'cyan'],
    ['label' => 'Profile', 'route' => 'profile', 'icon' => 'profile', 'tone' => 'rose'],
    ['label' => 'Logout', 'route' => 'logout', 'icon' => 'lock', 'tone' => 'rose'],
];
?>
<style>
body[data-route="dashboard/menu"].immersive-role-dashboard{background:linear-gradient(180deg,#edf2fb 0%,#e8eef8 100%)}
body[data-route="dashboard/menu"] .page-body--no-topbar{padding:0 !important;display:flex;justify-content:center}
body[data-route="dashboard/menu"] .main-panel--full{padding:0;background:transparent}
.security-menu-shell{width:min(100%,390px);min-height:100vh;margin:0 auto;padding:0 0 116px;position:relative;background:transparent}
.security-menu-head{background:linear-gradient(160deg,#0b1634 0%,#10305f 56%,#0f6d7b 100%);color:#fff;padding:44px 28px 30px;border-radius:0 0 34px 34px;box-shadow:0 20px 46px rgba(12,28,62,.18)}
.security-menu-head small{display:block;font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;opacity:.78}
.security-menu-head-row{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-top:10px}.security-menu-head h1{margin:0;font-size:22px;letter-spacing:-.04em}
.security-menu-close{width:52px;height:52px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.22);box-shadow:0 12px 24px rgba(17,24,39,.12);text-decoration:none;color:#fff;backdrop-filter:blur(12px)}
.security-menu-close svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-menu-grid{padding:28px 22px 0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px 14px}
.security-menu-tile{text-decoration:none;color:#5b6982;display:flex;flex-direction:column;align-items:center;gap:10px}
.security-menu-tile-box{width:64px;height:64px;border-radius:20px;background:#fff;border:1px solid #e9eef6;box-shadow:0 10px 24px rgba(15,23,42,.06);display:flex;align-items:center;justify-content:center}
.security-menu-tile-box svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-menu-tile span{font-size:11px;font-weight:800;line-height:1.35;text-align:center;letter-spacing:-.01em}
.security-menu-tile-box.cyan{background:#ecfbff;color:#0f8ba5}.security-menu-tile-box.slate{background:#ffffff;color:#64748b}.security-menu-tile-box.blue{background:#eef4ff;color:#1d4ed8}.security-menu-tile-box.amber{background:#fff8e8;color:#d97706}.security-menu-tile-box.gold{background:#fff8dd;color:#d4a000}.security-menu-tile-box.indigo{background:#f1efff;color:#5851ff}.security-menu-tile-box.rose{background:#fff1f5;color:#e11d48}
.security-menu-bottom{position:fixed;left:50%;bottom:10px;transform:translateX(-50%);width:min(calc(100% - 28px),362px);display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:0;align-items:end;padding:12px 14px 14px;background:#fff;border:1px solid #e8edf5;border-radius:24px;box-shadow:0 -10px 28px rgba(15,23,42,.08);z-index:50;box-sizing:border-box}
.security-menu-bottom-link{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-decoration:none;color:#8b98af;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;min-height:54px}
.security-menu-bottom-link svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.security-menu-bottom-link.center{margin-top:-28px}.security-menu-bottom-link.center .security-menu-bottom-icon{width:54px;height:54px;border-radius:18px;background:#0b1634;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 22px rgba(11,22,52,.24);border:4px solid #fff}.security-menu-bottom-link.center .security-menu-bottom-icon svg{width:26px;height:26px}.security-menu-bottom-link.active{color:#0f6d7b}
@media (min-width:700px){body[data-route="dashboard/menu"] .page-body--no-topbar{padding:16px 0 32px !important}.security-menu-shell{width:390px;border-radius:36px;overflow:hidden;box-shadow:0 28px 70px rgba(48,60,110,.18)}.security-menu-bottom{bottom:16px;width:362px}}
@media (max-width:389px){.security-menu-grid{padding-inline:18px;gap:16px 10px}.security-menu-tile-box{width:60px;height:60px}.security-menu-bottom{width:calc(100% - 28px)}}
</style>
<div class="security-menu-shell">
    <section class="security-menu-head">
        <small>Navigasi</small>
        <div class="security-menu-head-row">
            <div><h1>Semua Menu</h1></div>
            <a class="security-menu-close" href="index.php?route=dashboard" aria-label="Tutup menu">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12"></path><path d="M18 6 6 18"></path></svg>
            </a>
        </div>
    </section>
    <section class="security-menu-grid">
        <?php foreach ($menuTiles as $tile): ?>
            <a class="security-menu-tile" href="index.php?route=<?php echo e($tile['route']); ?>">
                <div class="security-menu-tile-box <?php echo e($tile['tone']); ?>"><?php echo security_menu_icon($tile['icon']); ?></div>
                <span><?php echo e($tile['label']); ?></span>
            </a>
        <?php endforeach; ?>
    </section>
</div>
<nav class="security-menu-bottom" aria-label="Navigasi dashboard security">
    <a class="security-menu-bottom-link active" href="index.php?route=dashboard">
        <span class="security-menu-bottom-icon"><?php echo security_menu_icon('home'); ?></span>
        <span>Home</span>
    </a>
    <a class="security-menu-bottom-link" href="index.php?route=security-patrol">
        <span class="security-menu-bottom-icon"><?php echo security_menu_icon('shield'); ?></span>
        <span>Patroli</span>
    </a>
    <a class="security-menu-bottom-link center" href="index.php?route=attendance/in">
        <span class="security-menu-bottom-icon"><?php echo security_menu_icon('fingerprint'); ?></span>
        <span>Absen</span>
    </a>
    <a class="security-menu-bottom-link" href="index.php?route=assignments">
        <span class="security-menu-bottom-icon"><?php echo security_menu_icon('brief'); ?></span>
        <span>Tugas</span>
    </a>
    <a class="security-menu-bottom-link" href="index.php?route=profile">
        <span class="security-menu-bottom-icon"><?php echo security_menu_icon('profile'); ?></span>
        <span>Profile</span>
    </a>
</nav>
