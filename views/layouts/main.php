<?php
$currentRoute = isset($_GET['route']) ? trim((string) $_GET['route'], '/') : (Auth::check() ? trim((string) Auth::homeRoute(), '/') : 'login');

if (!function_exists('nav_icon')) {
    function nav_icon($name)
    {
        $icons = [
            'dashboard' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="6" height="6" rx="1.5"></rect><rect x="14" y="4" width="6" height="6" rx="1.5"></rect><rect x="4" y="14" width="6" height="6" rx="1.5"></rect><rect x="14" y="14" width="6" height="6" rx="1.5"></rect></svg>',
            'notifications' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4a4 4 0 0 0-4 4v2.2c0 .8-.24 1.58-.68 2.25L6 14.5h12l-1.32-2.05A4.23 4.23 0 0 1 16 10.2V8a4 4 0 0 0-4-4Z"></path><path d="M10 18a2 2 0 0 0 4 0"></path></svg>',
            'profile' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3 4.2-4.5 7-4.5S17.5 16 19 19"></path></svg>',
            'employees' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 19a4 4 0 0 0-8 0"></path><circle cx="12" cy="9" r="3.5"></circle><path d="M19 18a3 3 0 0 0-2.5-2.95"></path><path d="M17.5 6.5A3 3 0 0 1 20 9"></path></svg>',
            'database' => '<svg viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="12" cy="6" rx="6.5" ry="2.8"></ellipse><path d="M5.5 6v5c0 1.55 2.9 2.8 6.5 2.8s6.5-1.25 6.5-2.8V6"></path><path d="M5.5 11v5c0 1.55 2.9 2.8 6.5 2.8s6.5-1.25 6.5-2.8v-5"></path></svg>',
            'user-x' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="8" r="3.5"></circle><path d="M4.5 19c1.3-3 3.7-4.5 6.1-4.5 1 0 2 .2 2.8.7"></path><path d="m16 8 4 4"></path><path d="m20 8-4 4"></path></svg>',
            'role' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-2.7 7.64-7 9-4.3-1.36-7-4.5-7-9V6l7-3Z"></path><path d="m9.5 12 1.7 1.7 3.8-4.2"></path></svg>',
            'contract' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3h6l5 5v12a1 1 0 0 1-1 1H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"></path><path d="M14 3v5h5"></path><path d="M9 13h6"></path><path d="M9 17h4"></path></svg>',
            'shift' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 2.5"></path></svg>',
            'division' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16"></path><path d="M4 12h16"></path><path d="M4 17h10"></path></svg>',
            'location' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s6-5.33 6-10a6 6 0 1 0-12 0c0 4.67 6 10 6 10Z"></path><circle cx="12" cy="10" r="2"></circle></svg>',
            'report' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19h14"></path><path d="M8 16V9"></path><path d="M12 16V5"></path><path d="M16 16v-4"></path></svg>',
            'leave' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="6" width="14" height="13" rx="2"></rect><path d="M8 3v4"></path><path d="M16 3v4"></path><path d="M5 10h14"></path></svg>',
            'attendance' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l3 1.5"></path></svg>',
            'overtime' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 16h4l2.5-5 3 8 2.5-5H20"></path><path d="M14 4h6v6"></path><path d="M20 4l-7 7"></path></svg>',
            'visit' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h4l2-6 4 12 2-6h4"></path></svg>',
            'inventory' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 7.5 12 12l8-4.5L12 3Z"></path><path d="M4 7.5V16.5L12 21"></path><path d="M20 7.5V16.5L12 21"></path></svg>',
            'finance' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18"></path><path d="M16.5 7.5c0-1.93-2.02-3.5-4.5-3.5S7.5 5.57 7.5 7.5 9.52 11 12 11s4.5 1.57 4.5 3.5S14.48 18 12 18s-4.5-1.57-4.5-3.5"></path></svg>',
            'document' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3h6l5 5v12a1 1 0 0 1-1 1H8a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"></path><path d="M14 3v5h5"></path></svg>',
            'social' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="12" r="2"></circle><circle cx="18" cy="6" r="2"></circle><circle cx="18" cy="18" r="2"></circle><path d="m8 11 8-4"></path><path d="m8 13 8 4"></path></svg>',
            'settings' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1 1 0 0 0 .2 1.1l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1 1 0 0 0-1.1-.2 1 1 0 0 0-.6.9V20a2 2 0 1 1-4 0v-.2a1 1 0 0 0-.7-.95 1 1 0 0 0-1.1.2l-.1.1a2 2 0 0 1-2.8-2.8l.1-.1a1 1 0 0 0 .2-1.1 1 1 0 0 0-.9-.6H4a2 2 0 1 1 0-4h.2a1 1 0 0 0 .95-.7 1 1 0 0 0-.2-1.1l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1 1 0 0 0 1.1.2 1 1 0 0 0 .6-.9V4a2 2 0 1 1 4 0v.2a1 1 0 0 0 .7.95 1 1 0 0 0 1.1-.2l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1 1 0 0 0-.2 1.1 1 1 0 0 0 .9.6h.2a2 2 0 1 1 0 4h-.2a1 1 0 0 0-.95.7Z"></path></svg>',
            'chevron' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"></path></svg>',
            'logout' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17 15 12 10 7"></path><path d="M15 12H4"></path><path d="M13 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"></path></svg>',
        ];
        return $icons[$name] ?? $icons['dashboard'];
    }

    function route_is_active($currentRoute, $patterns)
    {
        foreach ((array) $patterns as $pattern) {
            if ($pattern !== '' && ($currentRoute === $pattern || strpos($currentRoute, $pattern . '/') === 0)) {
                return true;
            }
        }
        return false;
    }

    function menu_item_active($currentRoute, $item)
    {
        if (!empty($item['children'])) {
            foreach ($item['children'] as $child) {
                if (menu_item_active($currentRoute, $child)) {
                    return true;
                }
            }
            return false;
        }

        $patterns = $item['patterns'] ?? [$item['route'] ?? ''];
        return route_is_active($currentRoute, $patterns);
    }

    function menu_item_visible($item)
    {
        if (!empty($item['children'])) {
            foreach ($item['children'] as $child) {
                if (menu_item_visible($child)) {
                    return true;
                }
            }
            return false;
        }

        $route = trim((string) ($item['route'] ?? ''));
        if ($route === '') {
            return false;
        }
        return Auth::canAccessRoute($route, 'GET');
    }

    function render_menu_item($currentRoute, $item, $level = 0)
    {
        if (!menu_item_visible($item)) {
            return;
        }

        if (!empty($item['children'])) {
            $active = menu_item_active($currentRoute, $item);
            $sectionKey = 'nav-' . md5(($item['label'] ?? 'group') . '-' . implode('|', array_map(function ($child) {
                return (string) ($child['route'] ?? $child['label'] ?? '');
            }, $item['children'])));
            echo '<div class="nav-section' . ($active ? ' open' : '') . '" data-nav-section data-nav-key="' . e($sectionKey) . '">';
            echo '<button type="button" class="nav-parent' . ($active ? ' active' : '') . '" data-nav-toggle aria-expanded="' . ($active ? 'true' : 'false') . '">';
            echo '<span class="nav-icon">' . nav_icon($item['icon']) . '</span>';
            echo '<span class="nav-text">' . e($item['label']) . '</span>';
            echo '<span class="nav-caret">' . nav_icon('chevron') . '</span>';
            echo '</button>';
            echo '<div class="nav-children">';
            foreach ($item['children'] as $child) {
                render_menu_item($currentRoute, $child, $level + 1);
            }
            echo '</div></div>';
            return;
        }

        $route = $item['route'] ?? '';
        $active = menu_item_active($currentRoute, $item);
        $classes = ['nav-link'];
        if ($active) {
            $classes[] = 'active';
        }
        if ($level > 0) {
            $classes[] = 'nav-sublink';
        }

        echo '<a class="' . e(implode(' ', $classes)) . '" href="index.php?route=' . e($route) . '">';
        if ($level > 0) {
            echo '<span class="sub-dot"></span>';
        } else {
            echo '<span class="nav-icon">' . nav_icon($item['icon']) . '</span>';
        }
        echo '<span class="nav-text">' . e($item['label']) . '</span>';
        echo '</a>';
    }
}

$user = Auth::user();
$userName = $user['name'] ?? 'Guest';
$userRole = $user['role_name'] ?? (($user['is_admin'] ?? 'user') === 'superadmin' ? 'Super Admin' : ucfirst((string) ($user['is_admin'] ?? 'user')));
$officeName = 'All Locations';
$officeOptions = [];
try {
    if (class_exists('Database') && Database::tableExists('settings')) {
        $settingRow = Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1');
        if (!empty($settingRow['nama_kantor'])) {
            $officeName = $settingRow['nama_kantor'];
        }
    }
    if (class_exists('Database') && Database::tableExists('lokasis')) {
        $officeOptions = Database::fetchAll('SELECT id, nama_lokasi FROM lokasis ORDER BY nama_lokasi ASC');
    }
} catch (Throwable $e) {
    $officeOptions = [];
}

$routeLabels = [
    'dashboard' => 'Dashboard',
    'dashboard/menu' => 'Semua Menu',
    'notifications' => 'Notifications',
    'profile' => 'My Profile',
    'employees' => 'Pegawai',
    'roles' => 'Role',
    'roles/form' => 'Dashboard',
    'contracts' => 'Kontrak',
    'contracts/form' => 'Kontrak',
    'employee-exit' => 'Pegawai Keluar',
    'shifts' => 'Shift',
    'divisions' => 'Divisi',
    'locations' => 'Lokasi',
    'reports' => 'Rekap Data',
    'leave' => 'Cuti',
    'attendance-check' => 'Absen Masuk/Pulang',
    'attendance-log' => 'Riwayat Absen',
    'attendance' => 'Data Absen',
    'trip-attendance' => 'Absen Dinas',
    'trip-data' => 'Data Dinas',
    'overtime-request' => 'Lembur',
    'overtime-data' => 'Data Lembur',
    'doctor-visits' => 'Visit Dokter',
    'visits' => 'Kunjungan',
    'security-patrol' => 'Patroli Petugas Security',
    'assignments' => 'Penugasan',
    'meetings' => 'Rapat',
    'performance-types' => 'Jenis Kinerja',
    'performance-reports' => 'Laporan Kinerja',
    'performance' => 'Kinerja Pegawai',
    'work-reports' => 'Laporan Kerja',
    'inventory' => 'Inventory',
    'payroll' => 'Payroll',
    'tax' => 'Pajak',
    'cash-advance' => 'Kasbon',
    'reimbursements' => 'Reimbursement',
    'reimbursement-categories' => 'Kategori Reimbursement',
    'finance-requests' => 'Pengajuan Keuangan',
    'tax-status' => 'Status Pajak',
    'performance-target' => 'Target Kinerja',
    'target-detail' => 'Detail Target',
    'target-detail/create' => 'Tambah Detail Target',
    'documents' => 'Dokumen Pegawai',
    'social-media' => 'Manajemen Sosial Media',
    'settings' => 'Settings',
];
$currentLabel = $routeLabels[$currentRoute] ?? ($title ?? 'Dashboard');
$topbarLabel = in_array($currentRoute, ['attendance-check', 'attendance', 'attendance-log', 'trip-attendance', 'trip-data', 'overtime-data', 'overtime-request', 'security-patrol', 'visits', 'assignments', 'performance-types', 'performance', 'performance-reports', 'cash-advance', 'performance-target', 'target-detail', 'target-detail/create'], true) ? 'Dashboard' : $currentLabel;
$isAttendanceLogRoute = $currentRoute === 'attendance-log';

$employeeMenu = [
    ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard'],
    ['label' => 'Notifications', 'icon' => 'notifications', 'route' => 'notifications'],
    ['label' => 'My Profile', 'icon' => 'profile', 'route' => 'profile'],
    ['label' => 'Absen In', 'icon' => 'attendance', 'route' => 'attendance/in', 'patterns' => ['attendance/in', 'attendance-check']],
    ['label' => 'Absen Out', 'icon' => 'attendance', 'route' => 'attendance/out'],
    ['label' => 'Reimbursement', 'icon' => 'finance', 'route' => 'reimbursements'],
    ['label' => 'Cuti', 'icon' => 'leave', 'route' => 'leave', 'patterns' => ['leave', 'leave/form']],
    ['label' => 'Presensi Online', 'icon' => 'attendance', 'route' => 'attendance-check'],
    ['label' => 'Lembur', 'icon' => 'overtime', 'route' => 'overtime-request'],
    ['label' => 'Daftar Kehadiran', 'icon' => 'report', 'route' => 'attendance-log'],
    ['label' => 'Slip Gaji', 'icon' => 'finance', 'route' => 'payroll'],
    ['label' => 'Kalender', 'icon' => 'leave', 'route' => 'meetings'],
];

if (Auth::hasRole(['security'])) {
    $employeeMenu[] = ['label' => 'Patroli Security', 'icon' => 'visit', 'route' => 'security-patrol'];
}

$hrMenu = [
    ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard'],
    ['label' => 'Notifications', 'icon' => 'notifications', 'route' => 'notifications'],
    ['label' => 'My Profile', 'icon' => 'profile', 'route' => 'profile'],
    ['label' => 'Pegawai', 'icon' => 'employees', 'route' => 'employees'],
    ['label' => 'Kontrak', 'icon' => 'contract', 'route' => 'contracts'],
    ['label' => 'Pegawai Keluar', 'icon' => 'employees', 'route' => 'employee-exit'],
    ['label' => 'Shift', 'icon' => 'shift', 'route' => 'shifts'],
    ['label' => 'Divisi', 'icon' => 'division', 'route' => 'divisions'],
    ['label' => 'Absensi', 'icon' => 'attendance', 'children' => [
        ['label' => 'Absen Masuk/Pulang', 'route' => 'attendance-check', 'patterns' => ['attendance-check', 'attendance/in', 'attendance/out']],
        ['label' => 'Riwayat Absen', 'route' => 'attendance-log'],
        ['label' => 'Data Absen', 'route' => 'attendance'],
        ['label' => 'Absen Dinas', 'route' => 'trip-attendance'],
        ['label' => 'Data Dinas', 'route' => 'trip-data'],
    ]],
    ['label' => 'Overtime', 'icon' => 'overtime', 'children' => [
        ['label' => 'Lembur', 'route' => 'overtime-request'],
        ['label' => 'Data Lembur', 'route' => 'overtime-data'],
    ]],
    ['label' => 'Visit & Kinerja', 'icon' => 'visit', 'children' => [
        ['label' => 'Visit Dokter', 'route' => 'doctor-visits'],
        ['label' => 'Kunjungan', 'route' => 'visits'],
        ['label' => 'Jenis Kinerja', 'route' => 'performance-types'],
        ['label' => 'Laporan Kinerja', 'route' => 'performance-reports'],
        ['label' => 'Kinerja Pegawai', 'route' => 'performance'],
        ['label' => 'Laporan Kerja', 'route' => 'work-reports'],
    ]],
    ['label' => 'Cuti', 'icon' => 'leave', 'route' => 'leave', 'patterns' => ['leave', 'leave/form']],
    ['label' => 'Payroll', 'icon' => 'finance', 'route' => 'payroll'],
    ['label' => 'Dokumen Pegawai', 'icon' => 'document', 'route' => 'documents'],
    ['label' => 'Kalender', 'icon' => 'leave', 'route' => 'meetings'],
];

$adminMenu = [
    ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard'],
    ['label' => 'Notifications', 'icon' => 'notifications', 'route' => 'notifications'],
    ['label' => 'My Profile', 'icon' => 'profile', 'route' => 'profile'],
    ['label' => 'Role & Akses', 'icon' => 'role', 'route' => 'roles', 'patterns' => ['roles', 'roles/form']],
    ['label' => 'Lokasi Kerja', 'icon' => 'location', 'route' => 'locations'],
    ['label' => 'Laporan Manajemen', 'icon' => 'report', 'route' => 'reports'],
    ['label' => 'Operasional Rumah Sakit', 'icon' => 'visit', 'children' => [
        ['label' => 'Patroli Petugas Security', 'route' => 'security-patrol'],
        ['label' => 'Penugasan', 'route' => 'assignments'],
        ['label' => 'Rapat & Kalender', 'route' => 'meetings'],
    ]],
    ['label' => 'Inventory & Aset', 'icon' => 'inventory', 'route' => 'inventory'],
    ['label' => 'Keuangan Rumah Sakit', 'icon' => 'finance', 'children' => [
        ['label' => 'Payroll', 'route' => 'payroll'],
        ['label' => 'Pajak', 'route' => 'tax'],
        ['label' => 'Kasbon', 'route' => 'cash-advance'],
        ['label' => 'Reimbursement', 'route' => 'reimbursements'],
        ['label' => 'Kategori Reimbursement', 'route' => 'reimbursement-categories'],
        ['label' => 'Pengajuan Keuangan', 'route' => 'finance-requests'],
        ['label' => 'Status Pajak', 'route' => 'tax-status'],
    ]],
    ['label' => 'Target & Monitoring', 'icon' => 'report', 'children' => [
        ['label' => 'Target Kinerja', 'route' => 'performance-target'],
        ['label' => 'Detail Target', 'route' => 'target-detail', 'patterns' => ['target-detail', 'target-detail/create']],
    ]],
    ['label' => 'Manajemen Sosial Media', 'icon' => 'social', 'route' => 'social-media'],
    ['label' => 'Settings', 'icon' => 'settings', 'route' => 'settings'],
];

$isAdminLike = Auth::check() && (Auth::isAdmin() || Auth::hasRole(['admin', 'superadmin']));
$menuItems = $adminMenu;
if (Auth::check() && !$isAdminLike) {
    if (Auth::hasRole(['hr', 'hrd'])) {
        $menuItems = $hrMenu;
    } elseif (Auth::hasRole(['dokter', 'perawat', 'security'])) {
        $menuItems = $employeeMenu;
    }
}

$menuGroups = [
    ['title' => 'Main Menu', 'items' => $menuItems],
];

$hideMainTopbarRoutes = [
    'employees/form',
];

$isClinicalDashboardRole = Auth::check() && !$isAdminLike && Auth::hasRole(['perawat', 'dokter', 'security']);
$isDashboardLikeRoute = $currentRoute === 'dashboard' || strpos($currentRoute, 'dashboard/') === 0;

$isImmersiveNursePage = Auth::check() && !$isAdminLike && Auth::hasRole(['perawat']) && in_array($currentRoute, ['dashboard', 'attendance-log', 'dashboard/menu'], true);
$isImmersiveSecurityPage = Auth::check() && !$isAdminLike && Auth::hasRole(['security']) && $isDashboardLikeRoute;
$isImmersiveDoctorPage = Auth::check() && !$isAdminLike && Auth::hasRole(['dokter']) && $isDashboardLikeRoute;
$isImmersiveClinicalDashboard = $isClinicalDashboardRole && $isDashboardLikeRoute;

$useImmersiveLayout = $isImmersiveClinicalDashboard || $isImmersiveNursePage || $isImmersiveSecurityPage || $isImmersiveDoctorPage;
$hideMainTopbar = $useImmersiveLayout || in_array($currentRoute, $hideMainTopbarRoutes, true);
?><!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'HRIS'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css?v=detail-target-v2">
</head>
<body class="<?php echo Auth::check() ? "is-auth" : "is-guest"; ?><?php echo $useImmersiveLayout ? " immersive-role-dashboard" : ""; ?>" data-route="<?php echo e($currentRoute); ?>">
<?php if (Auth::check()): ?>
<?php if (!$useImmersiveLayout): ?>
<div class="mobile-topbar">
    <div class="mobile-brand-mini">
        <img class="brand-avatar-image mobile" src="assets/brand-avatar.png?v=performance-types-v1" alt="HRIS Premium">
        <div>
            <strong>HRIS</strong>
            <small>Premium</small>
        </div>
    </div>
    <button class="menu-toggle" data-menu-toggle type="button" aria-label="Buka menu">
        <span></span><span></span><span></span>
    </button>
</div>
<?php endif; ?>
<?php if (!$useImmersiveLayout): ?>
<div class="sidebar-backdrop" data-menu-close></div>
<?php endif; ?>
<div class="app-shell<?php echo $useImmersiveLayout ? " app-shell--no-sidebar" : ""; ?>">
    <?php if (!$useImmersiveLayout): ?>
    <aside class="sidebar">
        <div class="sidebar-scroll">
            <div class="brand-card brand-card-premium exact-brand-card">
                <img class="brand-avatar-image" src="assets/brand-avatar.png?v=performance-types-v1" alt="HRIS Premium">
                <div>
                    <div class="brand-title">HRIS</div>
                    <div class="brand-subtitle">Premium</div>
                </div>
            </div>

            <?php foreach ($menuGroups as $group): ?>
                <div class="menu-group">
                    <div class="menu-title"><?php echo e($group['title']); ?></div>
                    <div class="menu-list menu-list-tree">
                        <?php foreach ($group['items'] as $item) { render_menu_item($currentRoute, $item); } ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="sidebar-footer">
            <a class="nav-link logout-link" href="index.php?route=logout">
                <span class="nav-icon"><?php echo nav_icon('logout'); ?></span>
                <span class="nav-text">Sign Out</span>
            </a>
        </div>
    </aside>
    <?php endif; ?>

    <main class="main-panel<?php echo $useImmersiveLayout ? " main-panel--full" : ""; ?>">
        <?php if (!$hideMainTopbar): ?>
        <div class="topbar-card">
            <div class="topbar-left">
                <a class="topbar-circle" href="javascript:history.back()" aria-label="Kembali">
                    <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
                </a>
                <div class="topbar-pill topbar-pill-primary"><?php echo e(strtoupper($topbarLabel)); ?></div>
                <div class="topbar-pill topbar-select-wrap">
                    <select class="topbar-select" aria-label="Lokasi kantor">
                        <option>All Locations</option>
                        <option><?php echo e($officeName); ?></option>
                        <?php foreach ($officeOptions as $office): ?>
                            <option><?php echo e($office['nama_lokasi']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if (!$isAttendanceLogRoute): ?>
                <div class="topbar-search">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    <input type="text" value="Search anything..." readonly>
                </div>
                <?php endif; ?>
            </div>
            <div class="topbar-right<?php echo $isAttendanceLogRoute ? ' attendance-log-topbar-right' : ''; ?>">
                <?php if ($isAttendanceLogRoute): ?>
                <div class="topbar-search attendance-log-topbar-search">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    <input type="text" value="Search anything..." readonly>
                </div>
                <?php endif; ?>
                <div class="topbar-circle bell-dot">
                    <?php echo nav_icon('notifications'); ?>
                </div>
                <div class="topbar-divider"></div>
                <div class="user-mini-card">
                    <div class="user-mini-text">
                        <strong><?php echo e($userName); ?></strong>
                        <span><?php echo e($userRole); ?></span>
                    </div>
                    <div class="user-avatar"><?php echo e(strtoupper(substr($userName, 0, 1))); ?></div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="page-body<?php echo $hideMainTopbar ? ' page-body--no-topbar' : ''; ?>">
            <?php if ($message = flash('success')): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
            <?php if ($message = flash('error')): ?><div class="alert alert-error"><?php echo e($message); ?></div><?php endif; ?>
            <?php include $viewFile; ?>
        </div>
    </main>
</div>
<script>
(function () {
    var body = document.body;
    var toggle = document.querySelector('[data-menu-toggle]');
    var closers = document.querySelectorAll('[data-menu-close]');
    function closeMenu() { body.classList.remove('menu-open'); }
    function toggleMenu() { body.classList.toggle('menu-open'); }
    if (toggle) toggle.addEventListener('click', toggleMenu);
    closers.forEach(function (el) { el.addEventListener('click', closeMenu); });
})();

(function () {
    document.querySelectorAll('[data-nav-section]').forEach(function (section) {
        var toggle = section.querySelector('[data-nav-toggle]');
        if (!toggle) return;
        var key = section.getAttribute('data-nav-key');
        var saved = key ? window.localStorage.getItem(key) : null;
        if (saved === 'open') {
            section.classList.add('open');
            toggle.setAttribute('aria-expanded', 'true');
        }
        if (saved === 'closed' && !section.querySelector('.nav-sublink.active')) {
            section.classList.remove('open');
            toggle.setAttribute('aria-expanded', 'false');
        }
        toggle.addEventListener('click', function () {
            section.classList.toggle('open');
            var isOpen = section.classList.contains('open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (key) {
                window.localStorage.setItem(key, isOpen ? 'open' : 'closed');
            }
        });
    });
})();


(function () {
    var body = document.body;
    body.setAttribute('data-ui-scale', 'normal');
    try { window.localStorage.removeItem('hris-ui-scale'); } catch (e) {}
})();

(function () {
    document.querySelectorAll('[data-live-search]').forEach(function (scope) {
        var input = scope.querySelector('[data-live-search-input]');
        var rows = scope.querySelectorAll('[data-live-row]');
        var result = scope.querySelector('[data-live-search-result]');
        if (!input || !rows.length) return;
        function applyFilter() {
            var query = (input.value || '').trim().toLowerCase();
            var visible = 0;
            rows.forEach(function (row) {
                var haystack = (row.getAttribute('data-live-row') || row.textContent || '').toLowerCase();
                var match = !query || haystack.indexOf(query) !== -1;
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });
            if (result) {
                result.textContent = query ? ('Menampilkan ' + visible + ' data yang cocok') : ('Menampilkan ' + visible + ' data');
            }
        }
        input.addEventListener('input', applyFilter);
        applyFilter();
    });

    document.querySelectorAll('[data-fill-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            var target = document.querySelector(button.getAttribute('data-fill-target'));
            if (!target) return;
            target.value = button.getAttribute('data-fill-value') || '';
            target.dispatchEvent(new Event('input', { bubbles: true }));
            target.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
})();
</script>
<?php else: ?>
    <?php include $viewFile; ?>
<?php endif; ?>
</body>
</html>
