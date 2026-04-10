<?php
class Auth
{
    private static $defaultAccountsEnsured = false;

    public static function user()
    {
        return isset($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function check()
    {
        return self::user() !== null;
    }

    public static function attempt($username, $password)
    {
        self::ensureDefaultHrAccount();
        RoleManager::ensureSchema();
        $user = Database::fetch('SELECT u.*, r.nama_role AS role_name, r.slug AS role_slug FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE u.username = :username LIMIT 1', ['username' => $username]);
        if (!$user) {
            return false;
        }

        $hashed = isset($user['password']) ? $user['password'] : '';
        if (!password_verify($password, $hashed)) {
            return false;
        }

        if (empty($user['role_name']) && !empty($user['role_id'])) {
            $role = RoleManager::find((int) $user['role_id']);
            if ($role) {
                $user['role_name'] = $role['nama_role'];
                $user['role_slug'] = $role['slug'];
            }
        }

        unset($user['password']);
        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_regenerate_id(true);
        }
        $_SESSION['user'] = $user;
        return true;
    }

    public static function logout()
    {
        unset($_SESSION['user']);
    }


    private static function ensureDefaultHrAccount()
    {
        if (self::$defaultAccountsEnsured) {
            return;
        }

        self::$defaultAccountsEnsured = true;
        RoleManager::ensureSchema();

        if (!Database::tableExists('users')) {
            return;
        }

        $role = Database::fetch("SELECT id, slug FROM roles WHERE slug = 'hr' LIMIT 1");
        if (!$role) {
            $role = Database::fetch("SELECT id, slug FROM roles WHERE slug = 'hrd' LIMIT 1");
        }
        if (!$role) {
            return;
        }

        $now = Database::isSqlite() ? date('Y-m-d H:i:s') : date('Y-m-d H:i:s');
        $passwordHash = '$2y$12$qmDQeRSZfZnznePDku8VyO9461CmOEFzPMingsaPk7Zr/fvot51d2';

        $payload = [
            'name' => 'HR',
            'email' => 'hr@local.test',
            'telepon' => '0800000000',
            'username' => 'hr',
            'password' => $passwordHash,
            'is_admin' => 'user',
            'role_id' => (int) $role['id'],
            'created_at' => $now,
            'updated_at' => $now,
        ];

        $existing = Database::fetch('SELECT id FROM users WHERE username = :username LIMIT 1', ['username' => 'hr']);
        if ($existing) {
            $sets = [];
            $params = ['id' => (int) $existing['id']];
            foreach ($payload as $column => $value) {
                if ($column === 'created_at') {
                    continue;
                }
                if (!Database::columnExists('users', $column)) {
                    continue;
                }
                $sets[] = $column . ' = :' . $column;
                $params[$column] = $value;
            }

            if ($sets) {
                Database::execute('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = :id', $params);
            }
            return;
        }

        $columns = [];
        $placeholders = [];
        $params = [];
        foreach ($payload as $column => $value) {
            if (!Database::columnExists('users', $column)) {
                continue;
            }
            $columns[] = $column;
            $placeholders[] = ':' . $column;
            $params[$column] = $value;
        }

        if ($columns) {
            Database::execute(
                'INSERT INTO users (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')',
                $params
            );
        }
    }

    public static function roleSlug()
    {
        $user = self::user();
        if (!$user) {
            return null;
        }

        if (!empty($user['role_slug'])) {
            return (string) $user['role_slug'];
        }

        if (in_array($user['is_admin'] ?? 'user', ['admin', 'superadmin'], true)) {
            return 'admin';
        }

        return null;
    }

    public static function isAdmin()
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        return in_array($user['is_admin'] ?? 'user', ['admin', 'superadmin'], true);
    }

    public static function hasRole($roles)
    {
        if (!self::check()) {
            return false;
        }

        if (self::isAdmin()) {
            return true;
        }

        $roles = array_values(array_unique(array_filter((array) $roles)));
        if (!$roles) {
            return false;
        }

        $user = self::user();
        $candidates = [];
        if (!empty($user['role_slug'])) {
            $candidates[] = (string) $user['role_slug'];
        }
        if (!empty($user['is_admin'])) {
            $candidates[] = (string) $user['is_admin'];
        }

        foreach ($roles as $role) {
            if (in_array((string) $role, $candidates, true)) {
                return true;
            }
        }

        return false;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            flash('error', 'Silakan login terlebih dahulu.');
            redirect('login');
        }
    }

    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            flash('error', 'Anda tidak punya akses ke halaman tersebut.');
            redirect(self::homeRoute());
        }
    }

    public static function requireRoles($roles)
    {
        self::requireLogin();
        if (!self::hasRole($roles)) {
            flash('error', 'Anda tidak punya akses ke halaman tersebut.');
            redirect(self::homeRoute());
        }
    }

    public static function routeAliases()
    {
        return [
            'dokter' => 'role-dokter',
            'perawat' => 'role-perawat',
            'security' => 'role-security',
            'hr' => 'role-hr',
        ];
    }

    public static function normalizeRoute($route)
    {
        $route = trim((string) $route, '/');
        $aliases = self::routeAliases();
        return isset($aliases[$route]) ? $aliases[$route] : $route;
    }

    public static function homeRoute()
    {
        if (!self::check()) {
            return 'login';
        }

        if (self::isAdmin() || self::hasRole(['admin', 'superadmin'])) {
            return 'dashboard';
        }

        if (self::hasRole(['dokter', 'perawat', 'hr', 'security'])) {
            return 'dashboard';
        }

        $role = self::roleSlug();
        if ($role && isset(self::routeAliases()[$role])) {
            return $role;
        }

        return 'dashboard';
    }

    public static function routePermissions()
    {
        $attendanceOnly = [
            'dashboard',
            'dashboard/menu',
            'notifications',
            'profile',
            'attendance-check',
            'attendance-log',
            'attendance',
            'attendance/in',
            'attendance/out',
            'attendance/quick-save',
            'overtime-request',
            'overtime-data',
            'overtime/save',
            'overtime/delete',
            'leave',
            'leave/form',
            'leave/save',
            'leave/delete',
            'reimbursements',
            'reimbursements/save',
            'payroll',
            'meetings',
            'security-patrol',
            'security-patrol/save',
        ];

        $hrRoutes = [
            'dashboard',
            'notifications',
            'profile',
            'employees',
            'contracts',
            'employee-exit',
            'shifts',
            'divisions',
            'reports',
            'leave',
            'attendance-check',
            'attendance-log',
            'attendance',
            'attendance/in',
            'attendance/out',
            'attendance/quick-save',
            'trip-attendance',
            'trip-data',
            'overtime-request',
            'overtime-data',
            'overtime/save',
            'overtime/delete',
            'doctor-visits',
            'visits',
            'performance-types',
            'performance-reports',
            'performance',
            'work-reports',
            'payroll',
            'documents',
            'meetings',
        ];

        $adminRoutes = [
            'dashboard',
            'notifications',
            'profile',
            'roles',
            'locations',
            'reports',
            'security-patrol',
            'assignments',
            'meetings',
            'inventory',
            'payroll',
            'tax',
            'cash-advance',
            'reimbursements',
            'reimbursement-categories',
            'finance-requests',
            'tax-status',
            'performance-target',
            'target-detail',
            'social-media',
            'settings',
        ];

        return [
            'admin' => $adminRoutes,
            'superadmin' => $adminRoutes,
            'dokter' => $attendanceOnly,
            'perawat' => $attendanceOnly,
            'security' => $attendanceOnly,
            'hr' => $hrRoutes,
            'hrd' => $hrRoutes,
        ];
    }

    public static function canAccessRoute($route, $method = 'GET')
    {
        $route = self::normalizeRoute($route);
        $method = strtoupper((string) $method);

        if ($route === '' || $route === 'login' || $route === 'logout' || $route === 'activate' || $route === 'license/remove' || strpos($route, 'public-face-register') === 0 || strpos($route, 'public-attendance') === 0 || $route === 'attendance/in' || $route === 'attendance/out') {
            return true;
        }

        if (!self::check()) {
            return $route === 'login';
        }

        $user = self::user();
        $roleSlug = self::roleSlug();
        $isAdminLike = self::isAdmin() || in_array($roleSlug, ['admin', 'superadmin'], true);
        $role = $isAdminLike
            ? ((($user['is_admin'] ?? 'user') === 'superadmin' || $roleSlug === 'superadmin') ? 'superadmin' : 'admin')
            : $roleSlug;
        $permissions = self::routePermissions();
        $allowedRoutes = isset($permissions[$role]) ? $permissions[$role] : [];

        foreach ($allowedRoutes as $allowedRoute) {
            if ($route === $allowedRoute || strpos($route, $allowedRoute . '/') === 0) {
                return true;
            }
        }

        return false;
    }
}
