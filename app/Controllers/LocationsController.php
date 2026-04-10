<?php
class LocationsController extends Controller
{
    private static $schemaEnsured = false;

    private function ensureSchema()
    {
        if (self::$schemaEnsured) {
            return;
        }

        if (!Database::tableExists('lokasis')) {
            if (Database::isSqlite()) {
                Database::execute("CREATE TABLE lokasis (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    nama_lokasi TEXT NOT NULL,
                    tipe_lokasi TEXT NULL,
                    lat_kantor TEXT NULL,
                    long_kantor TEXT NULL,
                    radius TEXT NULL,
                    keterangan TEXT NULL,
                    status TEXT NULL,
                    created_by INTEGER NULL,
                    approved_by INTEGER NULL,
                    created_at TEXT NULL,
                    updated_at TEXT NULL
                )");
            } else {
                Database::execute("CREATE TABLE IF NOT EXISTS lokasis (
                    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    nama_lokasi VARCHAR(255) NOT NULL,
                    tipe_lokasi VARCHAR(100) NULL,
                    lat_kantor VARCHAR(255) NULL,
                    long_kantor VARCHAR(255) NULL,
                    radius VARCHAR(255) NULL,
                    keterangan VARCHAR(255) NULL,
                    status VARCHAR(255) NULL,
                    created_by BIGINT NULL,
                    approved_by BIGINT NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            }
        }

        $columns = [
            'tipe_lokasi' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN tipe_lokasi TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN tipe_lokasi VARCHAR(100) NULL AFTER nama_lokasi',
            'lat_kantor' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN lat_kantor TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN lat_kantor VARCHAR(255) NULL AFTER nama_lokasi',
            'long_kantor' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN long_kantor TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN long_kantor VARCHAR(255) NULL AFTER lat_kantor',
            'radius' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN radius TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN radius VARCHAR(255) NULL AFTER long_kantor',
            'keterangan' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN keterangan TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN keterangan VARCHAR(255) NULL AFTER radius',
            'status' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN status TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN status VARCHAR(255) NULL AFTER keterangan',
            'created_by' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN created_by INTEGER NULL' : 'ALTER TABLE lokasis ADD COLUMN created_by BIGINT NULL AFTER status',
            'approved_by' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN approved_by INTEGER NULL' : 'ALTER TABLE lokasis ADD COLUMN approved_by BIGINT NULL AFTER created_by',
            'created_at' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN created_at TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN created_at DATETIME NULL AFTER approved_by',
            'updated_at' => Database::isSqlite() ? 'ALTER TABLE lokasis ADD COLUMN updated_at TEXT NULL' : 'ALTER TABLE lokasis ADD COLUMN updated_at DATETIME NULL AFTER created_at',
        ];

        foreach ($columns as $column => $sql) {
            if (!Database::columnExists('lokasis', $column)) {
                Database::execute($sql);
            }
        }

        self::$schemaEnsured = true;
    }

    public function index()
    {
        Auth::requireAdmin();
        $this->ensureSchema();

        $search = $this->input('search', '');
        $statusFilter = trim((string) $this->input('status_filter', ''));
        $params = [];
        $conditions = [];
        if ($search !== '') {
            $conditions[] = '(nama_lokasi LIKE :q OR tipe_lokasi LIKE :q OR lat_kantor LIKE :q OR long_kantor LIKE :q OR status LIKE :q OR keterangan LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }
        if ($statusFilter !== '') {
            if ($statusFilter === 'pending') {
                $conditions[] = '(LOWER(COALESCE(status, "")) IN ("pending", "menunggu", "draft"))';
            } elseif ($statusFilter === 'approved') {
                $conditions[] = '(LOWER(COALESCE(status, "approved")) IN ("approved", "aktif", "active"))';
            }
        }

        $where = $conditions ? ('WHERE ' . implode(' AND ', $conditions)) : '';
        $rows = Database::fetchAll('SELECT * FROM lokasis ' . $where . ' ORDER BY id DESC', $params);
        $this->view('locations/index', [
            'title' => 'Lokasi',
            'rows' => $rows,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function form()
    {
        Auth::requireAdmin();
        $this->ensureSchema();

        $id = (int) $this->input('id', 0);
        $row = $id ? Database::fetch('SELECT * FROM lokasis WHERE id = :id LIMIT 1', ['id' => $id]) : null;
        $this->view('locations/form', [
            'title' => $id ? 'Edit Lokasi' : 'Tambah Lokasi',
            'row' => $row,
        ]);
    }

    public function save()
    {
        Auth::requireAdmin();
        $this->ensureSchema();

        $id = (int) $this->input('id', 0);
        $namaLokasi = trim((string) $this->input('nama_lokasi'));
        if ($namaLokasi === '') {
            flash('error', 'Nama lokasi wajib diisi.');
            redirect($id ? 'locations/form&id=' . $id : 'locations/form');
        }

        $mapsUrl = $this->input('maps_url', '');
        $latitude = $this->normalizeCoordinate($this->input('lat_kantor'));
        $longitude = $this->normalizeCoordinate($this->input('long_kantor'));
        if (($latitude === '' || $longitude === '') && $mapsUrl !== '') {
            $coords = $this->extractCoordinatesFromMapsUrl($mapsUrl);
            if ($coords) {
                $latitude = $latitude !== '' ? $latitude : $coords['lat'];
                $longitude = $longitude !== '' ? $longitude : $coords['lng'];
            }
        }

        if (($latitude === '') xor ($longitude === '')) {
            flash('error', 'Latitude dan longitude harus diisi berpasangan.');
            redirect($id ? 'locations/form&id=' . $id : 'locations/form');
        }

        $params = [
            'nama_lokasi' => $namaLokasi,
            'tipe_lokasi' => trim((string) $this->input('tipe_lokasi')),
            'lat_kantor' => $latitude,
            'long_kantor' => $longitude,
            'radius' => trim((string) $this->input('radius', '100')),
            'keterangan' => trim((string) $this->input('keterangan')),
            'status' => $this->input('status', 'aktif') ?: 'aktif',
        ];

        $now = date('Y-m-d H:i:s');
        $userId = (int) (Auth::user()['id'] ?? 0);

        if ($id) {
            Database::execute('UPDATE lokasis SET nama_lokasi=:nama_lokasi, tipe_lokasi=:tipe_lokasi, lat_kantor=:lat_kantor, long_kantor=:long_kantor, radius=:radius, keterangan=:keterangan, status=:status, approved_by=:approved_by, updated_at=:updated_at WHERE id=:id', $params + [
                'approved_by' => $userId ?: null,
                'updated_at' => $now,
                'id' => $id,
            ]);
            flash('success', 'Lokasi berhasil diperbarui.');
        } else {
            Database::execute('INSERT INTO lokasis (nama_lokasi, tipe_lokasi, lat_kantor, long_kantor, radius, keterangan, status, created_by, approved_by, created_at, updated_at) VALUES (:nama_lokasi, :tipe_lokasi, :lat_kantor, :long_kantor, :radius, :keterangan, :status, :created_by, :approved_by, :created_at, :updated_at)', $params + [
                'created_by' => $userId ?: null,
                'approved_by' => $userId ?: null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            flash('success', 'Lokasi berhasil ditambahkan.');
        }

        redirect('locations');
    }

    public function delete()
    {
        Auth::requireAdmin();
        $this->ensureSchema();

        $id = (int) $this->input('id', 0);
        if ($id <= 0) {
            flash('error', 'Data lokasi tidak valid.');
            redirect('locations');
        }

        $usedByEmployees = 0;
        if (Database::tableExists('users') && Database::columnExists('users', 'lokasi_id')) {
            $row = Database::fetch('SELECT COUNT(*) AS total FROM users WHERE lokasi_id = :id', ['id' => $id]);
            $usedByEmployees = (int) ($row['total'] ?? 0);
        }

        $usedByInventory = 0;
        if (Database::tableExists('inventories') && Database::columnExists('inventories', 'lokasi_id')) {
            $row = Database::fetch('SELECT COUNT(*) AS total FROM inventories WHERE lokasi_id = :id', ['id' => $id]);
            $usedByInventory = (int) ($row['total'] ?? 0);
        }

        if ($usedByEmployees > 0 || $usedByInventory > 0) {
            flash('error', 'Lokasi tidak bisa dihapus karena masih dipakai oleh pegawai atau inventory.');
            redirect('locations');
        }

        Database::execute('DELETE FROM lokasis WHERE id = :id', ['id' => $id]);
        flash('success', 'Lokasi berhasil dihapus.');
        redirect('locations');
    }

    private function normalizeCoordinate($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }
        $value = str_replace(',', '.', $value);
        return is_numeric($value) ? (string) ((float) $value) : '';
    }

    private function extractCoordinatesFromMapsUrl($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        $patterns = [
            '/@(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
            '/q=(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
            '/ll=(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
            '/query=(-?\d+(?:\.\d+)?),\s*(-?\d+(?:\.\d+)?)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return [
                    'lat' => (string) ((float) $matches[1]),
                    'lng' => (string) ((float) $matches[2]),
                ];
            }
        }

        return null;
    }
}
