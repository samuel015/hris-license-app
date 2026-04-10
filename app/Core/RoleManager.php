<?php
class RoleManager
{
    private static $schemaEnsured = false;
    private static $schemaEnsuring = false;

    public static function defaultRoles()
    {
        return [
            ['nama_role' => 'Admin', 'slug' => 'admin', 'deskripsi' => 'Role administrator sistem'],
            ['nama_role' => 'HR', 'slug' => 'hr', 'deskripsi' => 'Role human resource'],
            ['nama_role' => 'Perawat', 'slug' => 'perawat', 'deskripsi' => 'Role perawat'],
            ['nama_role' => 'Dokter', 'slug' => 'dokter', 'deskripsi' => 'Role dokter'],
            ['nama_role' => 'Security', 'slug' => 'security', 'deskripsi' => 'Role security'],
        ];
    }

    public static function protectedSlugs()
    {
        return array_map(function ($row) { return $row['slug']; }, self::defaultRoles());
    }

    public static function employeeAssignableSlugs()
    {
        return ['dokter', 'perawat', 'hr', 'security'];
    }

    public static function getAssignableEmployeeRoles()
    {
        self::ensureSchema();
        $roles = self::getRoles();
        $allowed = self::employeeAssignableSlugs();
        return array_values(array_filter($roles, function ($role) use ($allowed) {
            return in_array((string) ($role['slug'] ?? ''), $allowed, true);
        }));
    }

    public static function isEmployeeAssignableRole($role)
    {
        if (!$role) {
            return false;
        }
        return in_array((string) ($role['slug'] ?? ''), self::employeeAssignableSlugs(), true);
    }

    public static function slugify($text)
    {
        $text = trim((string) $text);
        $map = [
            'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a','å'=>'a','ā'=>'a','ă'=>'a','ą'=>'a',
            'ç'=>'c','ć'=>'c','č'=>'c',
            'ď'=>'d','đ'=>'d',
            'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e','ē'=>'e','ė'=>'e','ę'=>'e',
            'ì'=>'i','í'=>'i','î'=>'i','ï'=>'i','ī'=>'i','į'=>'i',
            'ñ'=>'n','ń'=>'n',
            'ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o','ø'=>'o','ō'=>'o',
            'ř'=>'r',
            'ś'=>'s','š'=>'s',
            'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u','ū'=>'u',
            'ý'=>'y','ÿ'=>'y',
            'ž'=>'z','ź'=>'z','ż'=>'z',
            'À'=>'a','Á'=>'a','Â'=>'a','Ã'=>'a','Ä'=>'a','Å'=>'a',
            'Ç'=>'c','Ć'=>'c','Č'=>'c',
            'È'=>'e','É'=>'e','Ê'=>'e','Ë'=>'e',
            'Ì'=>'i','Í'=>'i','Î'=>'i','Ï'=>'i',
            'Ñ'=>'n','Ń'=>'n',
            'Ò'=>'o','Ó'=>'o','Ô'=>'o','Õ'=>'o','Ö'=>'o','Ø'=>'o',
            'Ś'=>'s','Š'=>'s',
            'Ù'=>'u','Ú'=>'u','Û'=>'u','Ü'=>'u',
            'Ý'=>'y','Ž'=>'z'
        ];
        $text = strtr($text, $map);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        $text = trim((string) $text, '-');
        return $text !== '' ? $text : 'role';
    }

    public static function ensureSchema()
    {
        if (self::$schemaEnsured) {
            return;
        }

        if (self::$schemaEnsuring) {
            return;
        }

        self::$schemaEnsuring = true;

        try {
            self::ensureRolesTable();
            self::ensureUsersRoleColumn();
            self::ensureDeletedRolesTable();
            self::ensurePermissionsTable();
            self::ensureDefaultRoles();
            self::seedRolePages();
            self::$schemaEnsured = true;
        } finally {
            self::$schemaEnsuring = false;
        }
    }

    public static function ensureRolesTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS roles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nama_role TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                deskripsi TEXT NULL,
                status TEXT NULL,
                created_at TEXT NULL,
                updated_at TEXT NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS roles (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                nama_role VARCHAR(100) NOT NULL,
                slug VARCHAR(100) NOT NULL UNIQUE,
                deskripsi VARCHAR(255) NULL,
                status VARCHAR(50) NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                KEY idx_roles_slug (slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        if (!Database::columnExists('roles', 'status')) {
            if (Database::isSqlite()) {
                Database::execute('ALTER TABLE roles ADD COLUMN status TEXT NULL');
            } else {
                Database::execute("ALTER TABLE roles ADD COLUMN status VARCHAR(50) NULL AFTER deskripsi");
            }
        }
    }

    public static function ensureUsersRoleColumn()
    {
        if (!Database::columnExists('users', 'role_id')) {
            if (Database::isSqlite()) {
                Database::execute('ALTER TABLE users ADD COLUMN role_id INTEGER NULL');
            } else {
                Database::execute('ALTER TABLE users ADD COLUMN role_id BIGINT UNSIGNED NULL AFTER is_admin');
            }
        }
    }

    public static function ensureDeletedRolesTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS deleted_default_roles (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                created_at TEXT NULL
            )");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS deleted_default_roles (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(100) NOT NULL UNIQUE,
                created_at DATETIME NULL,
                KEY idx_deleted_default_roles_slug (slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }



    public static function ensurePermissionsTable()
    {
        if (Database::isSqlite()) {
            Database::execute("CREATE TABLE IF NOT EXISTS role_permissions (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                role_id INTEGER NOT NULL,
                permission_key TEXT NOT NULL,
                created_at TEXT NULL
            )");
            Database::execute("CREATE UNIQUE INDEX IF NOT EXISTS idx_role_permissions_unique ON role_permissions(role_id, permission_key)");
        } else {
            Database::execute("CREATE TABLE IF NOT EXISTS role_permissions (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                role_id BIGINT UNSIGNED NOT NULL,
                permission_key VARCHAR(191) NOT NULL,
                created_at DATETIME NULL,
                UNIQUE KEY idx_role_permissions_unique (role_id, permission_key),
                KEY idx_role_permissions_role (role_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    public static function permissionCatalog()
    {
        return [
            ['key' => 'absen', 'title' => 'Absen', 'items' => ['absen.create', 'absen.delete', 'absen.edit', 'absen.view']],
            ['key' => 'berita', 'title' => 'Berita', 'items' => ['berita.create', 'berita.delete', 'berita.edit', 'berita.publish', 'berita.view']],
            ['key' => 'change-password', 'title' => 'Change-password', 'items' => ['change-password.update']],
            ['key' => 'dashboard', 'title' => 'Dashboard', 'items' => ['dashboard.view']],
            ['key' => 'data-absen', 'title' => 'Data-absen', 'items' => ['data-absen.export', 'data-absen.view']],
            ['key' => 'data-cuti', 'title' => 'Data-cuti', 'items' => ['data-cuti.approve', 'data-cuti.create', 'data-cuti.delete', 'data-cuti.edit', 'data-cuti.reject', 'data-cuti.view']],
            ['key' => 'data-dinas-luar', 'title' => 'Data-dinas-luar', 'items' => ['data-dinas-luar.export', 'data-dinas-luar.view']],
            ['key' => 'data-lembur', 'title' => 'Data-lembur', 'items' => ['data-lembur.export', 'data-lembur.view']],
            ['key' => 'data-patroli', 'title' => 'Data-patroli', 'items' => ['data-patroli.export', 'data-patroli.view']],
            ['key' => 'detail-target-kinerja', 'title' => 'Detail-target-kinerja', 'items' => ['detail-target-kinerja.create', 'detail-target-kinerja.delete', 'detail-target-kinerja.edit', 'detail-target-kinerja.view']],
            ['key' => 'dinas-luar', 'title' => 'Dinas-luar', 'items' => ['dinas-luar.approve', 'dinas-luar.create', 'dinas-luar.delete', 'dinas-luar.edit', 'dinas-luar.view']],
            ['key' => 'dokumen', 'title' => 'Dokumen', 'items' => ['dokumen.create', 'dokumen.delete', 'dokumen.download', 'dokumen.edit', 'dokumen.view']],
            ['key' => 'exit', 'title' => 'Exit', 'items' => ['exit.create', 'exit.delete', 'exit.edit', 'exit.export', 'exit.view']],
            ['key' => 'inventory', 'title' => 'Inventory', 'items' => ['inventory.create', 'inventory.delete', 'inventory.edit', 'inventory.export', 'inventory.view']],
            ['key' => 'jabatan', 'title' => 'Jabatan', 'items' => ['jabatan.create', 'jabatan.delete', 'jabatan.edit', 'jabatan.view']],
            ['key' => 'jenis-kinerja', 'title' => 'Jenis-kinerja', 'items' => ['jenis-kinerja.create', 'jenis-kinerja.delete', 'jenis-kinerja.edit', 'jenis-kinerja.view']],
            ['key' => 'kasbon', 'title' => 'Kasbon', 'items' => ['kasbon.approve', 'kasbon.create', 'kasbon.delete', 'kasbon.edit', 'kasbon.view']],
            ['key' => 'kategori', 'title' => 'Kategori', 'items' => ['kategori.create', 'kategori.delete', 'kategori.edit', 'kategori.view']],
            ['key' => 'kinerja-pegawai', 'title' => 'Kinerja-pegawai', 'items' => ['kinerja-pegawai.create', 'kinerja-pegawai.delete', 'kinerja-pegawai.edit', 'kinerja-pegawai.view']],
            ['key' => 'kontrak', 'title' => 'Kontrak', 'items' => ['kontrak.create', 'kontrak.delete', 'kontrak.edit', 'kontrak.export', 'kontrak.view']],
            ['key' => 'kunjungan', 'title' => 'Kunjungan', 'items' => ['kunjungan.create', 'kunjungan.delete', 'kunjungan.edit', 'kunjungan.export', 'kunjungan.view']],
            ['key' => 'laporan-kerja', 'title' => 'Laporan-kerja', 'items' => ['laporan-kerja.approve', 'laporan-kerja.create', 'laporan-kerja.delete', 'laporan-kerja.edit', 'laporan-kerja.view']],
            ['key' => 'laporan-kinerja', 'title' => 'Laporan-kinerja', 'items' => ['laporan-kinerja.create', 'laporan-kinerja.delete', 'laporan-kinerja.edit', 'laporan-kinerja.view']],
            ['key' => 'lembur', 'title' => 'Lembur', 'items' => ['lembur.approve', 'lembur.create', 'lembur.delete', 'lembur.edit', 'lembur.view']],
            ['key' => 'list-pengajuan-keuangan', 'title' => 'List-pengajuan-keuangan', 'items' => ['list-pengajuan-keuangan.approve', 'list-pengajuan-keuangan.reject', 'list-pengajuan-keuangan.view']],
            ['key' => 'lokasi-kantor', 'title' => 'Lokasi-kantor', 'items' => ['lokasi-kantor.create', 'lokasi-kantor.delete', 'lokasi-kantor.edit', 'lokasi-kantor.view']],
            ['key' => 'my-profile', 'title' => 'My-profile', 'items' => ['my-profile.edit', 'my-profile.view']],
            ['key' => 'notifications', 'title' => 'Notifications', 'items' => ['notifications.delete', 'notifications.read', 'notifications.view']],
            ['key' => 'pajak', 'title' => 'Pajak', 'items' => ['pajak.create', 'pajak.delete', 'pajak.edit', 'pajak.view']],
            ['key' => 'patroli', 'title' => 'Patroli', 'items' => ['patroli.create', 'patroli.delete', 'patroli.edit', 'patroli.view']],
            ['key' => 'payroll', 'title' => 'Payroll', 'items' => ['payroll.create', 'payroll.delete', 'payroll.edit', 'payroll.export', 'payroll.view']],
            ['key' => 'pegawai', 'title' => 'Pegawai', 'items' => ['pegawai.create', 'pegawai.delete', 'pegawai.edit', 'pegawai.export', 'pegawai.view']],
            ['key' => 'penugasan', 'title' => 'Penugasan', 'items' => ['penugasan.assign', 'penugasan.create', 'penugasan.delete', 'penugasan.edit', 'penugasan.view']],
            ['key' => 'petunjuk', 'title' => 'Petunjuk', 'items' => ['petunjuk.view']],
            ['key' => 'rapat', 'title' => 'Rapat', 'items' => ['rapat.attend', 'rapat.create', 'rapat.delete', 'rapat.edit', 'rapat.view']],
            ['key' => 'reimbursement', 'title' => 'Reimbursement', 'items' => ['reimbursement.approve', 'reimbursement.create', 'reimbursement.delete', 'reimbursement.edit', 'reimbursement.view']],
            ['key' => 'rekap-data', 'title' => 'Rekap-data', 'items' => ['rekap-data.export', 'rekap-data.print', 'rekap-data.view']],
            ['key' => 'role', 'title' => 'Role', 'items' => ['role.create', 'role.delete', 'role.edit', 'role.view']],
            ['key' => 'settings', 'title' => 'Settings', 'items' => ['settings.edit', 'settings.update', 'settings.view']],
            ['key' => 'shift', 'title' => 'Shift', 'items' => ['shift.create', 'shift.delete', 'shift.edit', 'shift.view']],
            ['key' => 'status-pajak', 'title' => 'Status-pajak', 'items' => ['status-pajak.create', 'status-pajak.delete', 'status-pajak.edit', 'status-pajak.view']],
            ['key' => 'switch', 'title' => 'Switch', 'items' => ['switch.user']],
            ['key' => 'target-kinerja', 'title' => 'Target-kinerja', 'items' => ['target-kinerja.create', 'target-kinerja.delete', 'target-kinerja.edit', 'target-kinerja.view']],
        ];
    }

    public static function permissionKeys()
    {
        $keys = [];
        foreach (self::permissionCatalog() as $group) {
            foreach (($group['items'] ?? []) as $item) {
                $keys[] = (string) $item;
            }
        }
        return array_values(array_unique($keys));
    }

    public static function getRolePermissionKeys($roleId)
    {
        self::ensureSchema();
        $roleId = (int) $roleId;
        if ($roleId <= 0 || !Database::tableExists('role_permissions')) {
            return [];
        }
        $rows = Database::fetchAll('SELECT permission_key FROM role_permissions WHERE role_id = :role_id ORDER BY permission_key ASC', ['role_id' => $roleId]);
        return array_values(array_unique(array_filter(array_map(function ($row) {
            return (string) ($row['permission_key'] ?? '');
        }, $rows))));
    }

    public static function saveRolePermissions($roleId, array $permissions)
    {
        self::ensureSchema();
        $roleId = (int) $roleId;
        if ($roleId <= 0) {
            return;
        }
        $allowed = array_flip(self::permissionKeys());
        $clean = [];
        foreach ($permissions as $permission) {
            $permission = trim((string) $permission);
            if ($permission !== '' && isset($allowed[$permission])) {
                $clean[$permission] = true;
            }
        }
        Database::execute('DELETE FROM role_permissions WHERE role_id = :role_id', ['role_id' => $roleId]);
        foreach (array_keys($clean) as $permission) {
            Database::execute('INSERT INTO role_permissions (role_id, permission_key, created_at) VALUES (:role_id, :permission_key, :created_at)', [
                'role_id' => $roleId,
                'permission_key' => $permission,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public static function deletedDefaultSlugs()
    {
        if (!Database::tableExists('deleted_default_roles')) {
            return [];
        }

        $rows = Database::fetchAll('SELECT slug FROM deleted_default_roles');
        return array_values(array_unique(array_filter(array_map(function ($row) {
            return (string) ($row['slug'] ?? '');
        }, $rows))));
    }

    public static function markDefaultRoleDeleted($slug)
    {
        $slug = trim((string) $slug);
        if ($slug === '' || !in_array($slug, self::protectedSlugs(), true)) {
            return;
        }

        self::ensureDeletedRolesTable();
        $exists = Database::fetch('SELECT id FROM deleted_default_roles WHERE slug = :slug LIMIT 1', ['slug' => $slug]);
        if (!$exists) {
            Database::execute('INSERT INTO deleted_default_roles (slug, created_at) VALUES (:slug, :created_at)', [
                'slug' => $slug,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public static function unmarkDefaultRoleDeleted($slug)
    {
        $slug = trim((string) $slug);
        if ($slug === '' || !Database::tableExists('deleted_default_roles')) {
            return;
        }

        Database::execute('DELETE FROM deleted_default_roles WHERE slug = :slug', ['slug' => $slug]);
    }

    public static function ensureDefaultRoles()
    {
        $deletedDefaultSlugs = self::deletedDefaultSlugs();

        foreach (self::defaultRoles() as $role) {
            if (in_array($role['slug'], $deletedDefaultSlugs, true)) {
                continue;
            }

            $exists = Database::fetch('SELECT id FROM roles WHERE slug = :slug LIMIT 1', ['slug' => $role['slug']]);
            if (!$exists) {
                Database::execute('INSERT INTO roles (nama_role, slug, deskripsi, status, created_at, updated_at) VALUES (:nama_role, :slug, :deskripsi, :status, :created_at, :updated_at)', [
                    'nama_role' => $role['nama_role'],
                    'slug' => $role['slug'],
                    'deskripsi' => $role['deskripsi'],
                    'status' => 'aktif',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $adminRole = Database::fetch('SELECT id FROM roles WHERE slug = :slug LIMIT 1', ['slug' => 'admin']);
        if ($adminRole) {
            Database::execute('UPDATE users SET role_id = :role_id WHERE username = :username AND (role_id IS NULL OR role_id = 0)', [
                'role_id' => $adminRole['id'],
                'username' => 'admin',
            ]);
        }
    }

    public static function seedRolePages()
    {
        if (!Database::tableExists('module_entries')) {
            return;
        }
        foreach (self::getRoles() as $role) {
            self::ensureRolePageSeed($role);
        }
    }

    public static function ensureRolePageSeed($role)
    {
        $slug = 'role-' . $role['slug'];
        $exists = Database::fetch('SELECT id FROM module_entries WHERE module_slug = :slug LIMIT 1', ['slug' => $slug]);
        if ($exists) {
            return;
        }
        Database::execute('INSERT INTO module_entries (module_slug, judul, kategori, status, tanggal, keterangan, created_at, updated_at) VALUES (:module_slug, :judul, :kategori, :status, :tanggal, :keterangan, :created_at, :updated_at)', [
            'module_slug' => $slug,
            'judul' => 'Halaman Role ' . $role['nama_role'],
            'kategori' => 'role',
            'status' => $role['status'] ?? 'aktif',
            'tanggal' => date('Y-m-d'),
            'keterangan' => 'Halaman otomatis untuk role ' . $role['nama_role'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private static function normalizeRoleRow($role)
    {
        if (!$role || !is_array($role)) {
            return $role;
        }

        if (!array_key_exists('status', $role) || $role['status'] === null || $role['status'] === '') {
            $role['status'] = 'aktif';
        }

        if (!array_key_exists('deskripsi', $role) || $role['deskripsi'] === null) {
            $role['deskripsi'] = '';
        }

        return $role;
    }

    public static function getRoles()
    {
        self::ensureSchema();
        $rows = Database::fetchAll('SELECT * FROM roles ORDER BY nama_role ASC');
        return array_map([__CLASS__, 'normalizeRoleRow'], $rows);
    }

    public static function find($id)
    {
        self::ensureSchema();
        return self::normalizeRoleRow(Database::fetch('SELECT * FROM roles WHERE id = :id LIMIT 1', ['id' => $id]));
    }

    public static function findBySlug($slug)
    {
        self::ensureSchema();
        return self::normalizeRoleRow(Database::fetch('SELECT * FROM roles WHERE slug = :slug LIMIT 1', ['slug' => $slug]));
    }

    public static function saveRole($id, $name, $description = '', $status = 'aktif', array $permissions = [])
    {
        self::ensureSchema();
        $name = trim((string) $name);
        if ($name === '') {
            throw new RuntimeException('Nama role wajib diisi.');
        }
        $slug = self::slugify($name);
        $base = $slug;
        $counter = 2;
        while (true) {
            $existing = Database::fetch('SELECT id FROM roles WHERE slug = :slug LIMIT 1', ['slug' => $slug]);
            if (!$existing || (int) $existing['id'] === (int) $id) {
                break;
            }
            $slug = $base . '-' . $counter;
            $counter++;
        }

        $params = [
            'nama_role' => $name,
            'slug' => $slug,
            'deskripsi' => $description,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id > 0) {
            $old = self::find($id);
            Database::execute('UPDATE roles SET nama_role=:nama_role, slug=:slug, deskripsi=:deskripsi, status=:status, updated_at=:updated_at WHERE id=:id', $params + ['id' => $id]);
            if ($old && $old['slug'] !== $slug && Database::tableExists('module_entries')) {
                Database::execute('UPDATE module_entries SET module_slug = :new_slug, updated_at = :updated_at WHERE module_slug = :old_slug', [
                    'new_slug' => 'role-' . $slug,
                    'old_slug' => 'role-' . $old['slug'],
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
            $role = self::find($id);
        } else {
            Database::execute('INSERT INTO roles (nama_role, slug, deskripsi, status, created_at, updated_at) VALUES (:nama_role, :slug, :deskripsi, :status, :created_at, :updated_at)', $params + [
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $role = self::find((int) Database::lastInsertId());
        }

        if ($role) {
            self::unmarkDefaultRoleDeleted($role['slug'] ?? '');
            self::ensureRolePageSeed($role);
            self::saveRolePermissions((int) ($role['id'] ?? 0), $permissions);
        }

        return $role;
    }

    public static function deleteRole($id)
    {
        self::ensureSchema();
        $role = self::find($id);
        if (!$role) {
            return;
        }

        if (in_array((string) ($role['slug'] ?? ''), self::protectedSlugs(), true)) {
            self::markDefaultRoleDeleted($role['slug']);
        }

        Database::execute('UPDATE users SET role_id = NULL, updated_at = :updated_at WHERE role_id = :role_id', [
            'role_id' => $id,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        Database::execute('DELETE FROM roles WHERE id = :id', ['id' => $id]);
        if (Database::tableExists('module_entries')) {
            Database::execute('DELETE FROM module_entries WHERE module_slug = :slug', ['slug' => 'role-' . $role['slug']]);
        }
        if (Database::tableExists('role_permissions')) {
            Database::execute('DELETE FROM role_permissions WHERE role_id = :role_id', ['role_id' => $id]);
        }
    }

    public static function rolePageData($slug)
    {
        self::ensureSchema();
        if (strpos($slug, 'role-') !== 0) {
            return null;
        }
        $roleSlug = substr($slug, 5);
        $role = self::findBySlug($roleSlug);
        if (!$role) {
            return null;
        }
        $users = Database::fetchAll('SELECT id, name, username, email, telepon, is_admin FROM users WHERE role_id = :role_id ORDER BY name ASC', ['role_id' => $role['id']]);
        return [
            'role' => $role,
            'users' => $users,
            'page' => [
                'title' => 'Role ' . $role['nama_role'],
                'eyebrow' => 'Halaman Role Otomatis',
                'description' => 'Halaman ini dibuat otomatis saat role ditambahkan. Dipakai untuk melihat ringkasan role dan daftar pegawai dengan role tersebut.',
                'manageable' => false,
                'stats' => [
                    ['label' => 'Nama Role', 'value' => $role['nama_role']],
                    ['label' => 'Slug', 'value' => $role['slug']],
                    ['label' => 'Jumlah Pegawai', 'value' => (string) count($users)],
                ],
                'highlights' => [
                    'Role ini tersimpan di tabel roles dan dipakai juga oleh form tambah pegawai.',
                    'Setiap role baru akan otomatis memiliki halaman khusus seperti ini.',
                    'Role bawaan: admin, hr, perawat, dokter, security.',
                ],
                'table' => [
                    'headers' => ['Nama Pegawai', 'Username', 'Email', 'Telepon', 'Akses'],
                    'rows' => array_map(function ($user) {
                        return [
                            $user['name'],
                            $user['username'] ?: '-',
                            $user['email'] ?: '-',
                            $user['telepon'] ?: '-',
                            $user['is_admin'] ?: 'user',
                        ];
                    }, $users),
                ],
            ],
        ];
    }
}
