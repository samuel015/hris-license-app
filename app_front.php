<?php
$envPath = __DIR__ . '/.env';
$needsSetup = true;
$fallbackSqlite = false;
$sqliteRuntimePath = __DIR__ . '/storage/database.sqlite';

if (file_exists($envPath)) {
    $env = @parse_ini_file($envPath, false, INI_SCANNER_RAW) ?: [];
    $driver = strtolower(trim((string) ($env['DB_DRIVER'] ?? 'mysql'), "\"' \t\n\r"));
    if ($driver === 'sqlite') {
        $needsSetup = false;
    } else {
        $host = trim((string) ($env['DB_HOST'] ?? ''), "\"' \t\n\r");
        $name = trim((string) ($env['DB_NAME'] ?? ''), "\"' \t\n\r");
        $user = trim((string) ($env['DB_USER'] ?? ''), "\"' \t\n\r");
        $pass = trim((string) ($env['DB_PASS'] ?? ''), "\"' \t\n\r");
        $needsSetup = ($host === '' || $name === '' || $user === '' || $pass === '' || $pass === 'GANTI_DENGAN_PASSWORD_MYSQL_ANDA');
        if ($needsSetup && extension_loaded('pdo_sqlite') && file_exists($sqliteRuntimePath)) {
            $fallbackSqlite = true;
            $needsSetup = false;
            $_SERVER['HRIS_FORCE_SQLITE'] = '1';
            $_ENV['HRIS_FORCE_SQLITE'] = '1';
        }
    }
} elseif (extension_loaded('pdo_sqlite') && file_exists($sqliteRuntimePath)) {
    $fallbackSqlite = true;
    $needsSetup = false;
    $_SERVER['HRIS_FORCE_SQLITE'] = '1';
    $_ENV['HRIS_FORCE_SQLITE'] = '1';
}

$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$currentScript = basename($scriptName);
$onSetupPage = $currentScript === 'setup.php' || strpos($requestUri, 'setup.php') !== false;

if ($needsSetup && !$onSetupPage) {
    require __DIR__ . '/setup.php';
    return;
}

require_once __DIR__ . '/bootstrap.php';
LicenseManager::boot();

if ($fallbackSqlite && empty($_SESSION['_flash']['info'])) {
    $_SESSION['_flash']['info'] = 'Aplikasi dijalankan sementara dengan database SQLite bawaan. Anda bisa membuka setup.php kapan saja untuk mengganti ke MySQL hosting.';
}

$route = isset($_GET['route']) ? trim((string) $_GET['route'], '/') : '';
if ($route === '' && isset($_SERVER['PATH_INFO'])) {
    $route = trim((string) $_SERVER['PATH_INFO'], '/');
}
if ($route === '') {
    $route = Auth::homeRoute();
}

$method = request_method();

$routes = [
    'GET' => [
        'login' => ['AuthController', 'showLogin'],
        'logout' => ['AuthController', 'logout'],
        'activate' => ['LicenseController', 'activateForm'],
        'public-face-register' => ['PublicPortalController', 'faceRegister'],
        'public-attendance' => ['PublicPortalController', 'attendanceKiosk'],
        'dashboard' => ['DashboardController', 'index'],
        'dashboard/menu' => ['DashboardController', 'menu'],
        'dokter' => ['PageController', 'show', 'role-dokter'],
        'perawat' => ['PageController', 'show', 'role-perawat'],
        'security' => ['PageController', 'show', 'role-security'],
        'hr' => ['PageController', 'show', 'role-hr'],
        'employees' => ['EmployeeController', 'index'],
        'employees/form' => ['EmployeeController', 'form'],
        'employees/export' => ['EmployeeController', 'export'],
        'shifts' => ['ShiftController', 'index'],
        'shifts/form' => ['ShiftController', 'form'],
        'shifts/mapping-form' => ['ShiftController', 'mappingForm'],
        'shifts/mapping-export' => ['ShiftController', 'exportMapping'],
        'shifts/mapping-template' => ['ShiftController', 'importMappingTemplate'],
        'attendance' => ['AttendanceController', 'index'],
        'attendance/export' => ['AttendanceController', 'export'],
        'attendance/form' => ['AttendanceController', 'form'],
        'attendance/in' => ['AttendanceController', 'form', 'checkin'],
        'attendance/out' => ['AttendanceController', 'form', 'checkout'],
        'payroll' => ['PayrollController', 'index'],
        'payroll/form' => ['PayrollController', 'form'],
        'inventory' => ['InventoryController', 'index'],
        'inventory/form' => ['InventoryController', 'form'],
        'locations' => ['LocationsController', 'index'],
        'locations/form' => ['LocationsController', 'form'],
        'settings' => ['SettingsController', 'index'],
        'notifications' => ['PageController', 'show', 'notifications'],
        'profile' => ['PageController', 'show', 'profile'],
        'roles' => ['PageController', 'show', 'roles'],
        'roles/form' => ['PageController', 'roleForm'],
        'contracts' => ['ContractController', 'index'],
        'contracts/form' => ['ContractController', 'form'],
        'contracts/export' => ['ContractController', 'export'],
        'employee-exit' => ['EmployeeExitController', 'index'],
        'divisions' => ['PageController', 'show', 'divisions'],
        'reports' => ['PageController', 'show', 'reports'],
        'leave' => ['PageController', 'show', 'leave'],
        'leave/form' => ['PageController', 'leaveForm'],
        'attendance-check' => ['PageController', 'show', 'attendance-check'],
        'attendance-log' => ['PageController', 'show', 'attendance-log'],
        'trip-attendance' => ['PageController', 'show', 'trip-attendance'],
        'trip-data' => ['PageController', 'show', 'trip-data'],
        'overtime-request' => ['OvertimeController', 'request'],
        'overtime-data' => ['OvertimeController', 'index'],
        'doctor-visits' => ['PageController', 'show', 'doctor-visits'],
        'visits' => ['PageController', 'show', 'visits'],
        'security-patrol' => ['PatrolController', 'index'],
        'assignments' => ['PageController', 'show', 'assignments'],
        'meetings' => ['PageController', 'show', 'meetings'],
        'performance-types' => ['PageController', 'show', 'performance-types'],
        'performance-reports' => ['PageController', 'show', 'performance-reports'],
        'performance' => ['PageController', 'show', 'performance'],
        'work-reports' => ['PageController', 'show', 'work-reports'],
        'tax' => ['PageController', 'show', 'tax'],
        'cash-advance' => ['PageController', 'show', 'cash-advance'],
        'reimbursements' => ['PageController', 'show', 'reimbursements'],
        'reimbursement-categories' => ['PageController', 'show', 'reimbursement-categories'],
        'finance-requests' => ['PageController', 'show', 'finance-requests'],
        'tax-status' => ['PageController', 'show', 'tax-status'],
        'performance-target' => ['PageController', 'show', 'performance-target'],
        'target-detail' => ['PageController', 'show', 'target-detail'],
        'target-detail/create' => ['PageController', 'show', 'target-detail/create'],
        'documents' => ['PageController', 'show', 'documents'],
        'social-media' => ['PageController', 'show', 'social-media'],
    ],
    'POST' => [
        'login' => ['AuthController', 'login'],
        'activate' => ['LicenseController', 'activateSave'],
        'license/remove' => ['LicenseController', 'remove'],
        'public-face-register/save' => ['PublicPortalController', 'saveFaceRegister'],
        'public-attendance/save' => ['PublicPortalController', 'saveAttendanceKiosk'],
        'employees/save' => ['EmployeeController', 'save'],
        'employees/delete' => ['EmployeeController', 'delete'],
        'employees/import' => ['EmployeeController', 'import'],
        'shifts/save' => ['ShiftController', 'save'],
        'shifts/delete' => ['ShiftController', 'delete'],
        'shifts/mapping-save' => ['ShiftController', 'mappingSave'],
        'shifts/mapping-import' => ['ShiftController', 'importMapping'],
        'attendance/save' => ['AttendanceController', 'save'],
        'attendance/quick-save' => ['AttendanceController', 'quickSave'],
        'attendance/delete' => ['AttendanceController', 'delete'],
        'payroll/save' => ['PayrollController', 'save'],
        'payroll/delete' => ['PayrollController', 'delete'],
        'inventory/save' => ['InventoryController', 'save'],
        'inventory/adjust' => ['InventoryController', 'adjust'],
        'inventory/delete' => ['InventoryController', 'delete'],
        'locations/save' => ['LocationsController', 'save'],
        'locations/delete' => ['LocationsController', 'delete'],
        'pages/save' => ['PageController', 'saveEntry'],
        'pages/delete' => ['PageController', 'deleteEntry'],
        'settings/save' => ['SettingsController', 'save'],
        'profile/save' => ['PageController', 'saveProfile'],
        'contracts/save' => ['ContractController', 'save'],
        'contracts/delete' => ['ContractController', 'delete'],
        'employee-exit/save' => ['EmployeeExitController', 'save'],
        'employee-exit/delete' => ['EmployeeExitController', 'delete'],
        'leave/save' => ['PageController', 'saveLeave'],
        'leave/delete' => ['PageController', 'deleteLeave'],
        'leave/action' => ['PageController', 'leaveAction'],
        'overtime/save' => ['OvertimeController', 'save'],
        'overtime/delete' => ['OvertimeController', 'delete'],
        'security-patrol/save' => ['PatrolController', 'save'],
        'visits/save' => ['PageController', 'saveVisit'],
        'assignments/save' => ['PageController', 'saveAssignmentTask'],
        'assignments/delete' => ['PageController', 'deleteAssignmentTask'],
        'meetings/save' => ['PageController', 'saveMeeting'],
        'meetings/delete' => ['PageController', 'deleteMeeting'],
        'performance-types/save' => ['PageController', 'savePerformanceType'],
        'performance-types/delete' => ['PageController', 'deletePerformanceType'],
        'cash-advance/save' => ['PageController', 'saveCashAdvance'],
        'reimbursements/save' => ['PageController', 'saveReimbursement'],
        'finance-requests/save' => ['PageController', 'saveFinanceRequest'],
        'tax-status/save' => ['PageController', 'saveTaxStatus'],
        'tax-status/delete' => ['PageController', 'deleteTaxStatus'],
        'performance-target/save' => ['PageController', 'savePerformanceTarget'],
        'target-detail/save' => ['PageController', 'saveTargetDetail'],
        'documents/save' => ['PageController', 'saveDocument'],
        'documents/delete' => ['PageController', 'deleteDocument'],
        'social-media/save' => ['PageController', 'saveSocialMedia'],
        'social-media/delete' => ['PageController', 'deleteSocialMedia'],
    ],
];

try {
    if (!isset($routes[$method][$route])) {
        if ($method === 'GET' && strpos($route, 'role-') === 0 && RoleManager::rolePageData($route)) {
            $routeInfo = ['PageController', 'show', $route];
        } else {
            http_response_code(404);
            echo '<h1>404</h1><p>Halaman tidak ditemukan.</p>';
            exit;
        }
    } else {
        $routeInfo = $routes[$method][$route];
    }

    if (LicenseManager::shouldBlockRoute($route)) {
        if (!LicenseManager::allowedWithoutLicense($route)) {
            flash('error', LicenseManager::currentStatus()['message'] ?? 'Lisensi tidak valid.');
            redirect('activate');
        }
    }

    if (!Auth::canAccessRoute($route, $method)) {
        if (!Auth::check()) {
            flash('error', 'Silakan login terlebih dahulu.');
            redirect('login');
        }
        flash('error', 'Route tidak tersedia untuk role Anda.');
        redirect(Auth::homeRoute());
    }

    $controllerClass = $routeInfo[0];
    $action = $routeInfo[1];
    $params = array_slice($routeInfo, 2);
    $controller = new $controllerClass();
    call_user_func_array([$controller, $action], $params);
} catch (Throwable $e) {
    http_response_code(500);
    if ($config['app_debug']) {
        echo '<pre>' . e($e->getMessage()) . "\n\n" . e($e->getTraceAsString()) . '</pre>';
    } else {
        echo '<h1>500</h1><p>Terjadi kesalahan pada aplikasi.</p>';
    }
}
