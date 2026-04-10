<?php
class InventoryController extends Controller
{
    public function index()
    {
        Auth::requireLogin();

        $q = trim((string) $this->input('q', ''));
        $export = trim((string) $this->input('export', ''));

        $sql = "SELECT i.*, l.nama_lokasi, j.nama_jabatan
"
             . "FROM inventories i
"
             . "LEFT JOIN lokasis l ON l.id = i.lokasi_id
"
             . "LEFT JOIN jabatans j ON j.id = i.jabatan_id
";
        $params = [];
        if ($q !== '') {
            $sql .= "WHERE (i.kode_barang LIKE :q OR i.nama_barang LIKE :q OR i.uom LIKE :q OR COALESCE(i.`desc`, '') LIKE :q OR COALESCE(l.nama_lokasi, '') LIKE :q OR COALESCE(j.nama_jabatan, '') LIKE :q)
";
            $params['q'] = '%' . $q . '%';
        }
        $sql .= "ORDER BY i.id DESC";

        $rows = Database::fetchAll($sql, $params);

        if ($export === 'csv') {
            $this->exportCsv($rows);
            return;
        }

        $this->view('inventory/index', [
            'title' => 'Inventory',
            'rows' => $rows,
            'search' => $q,
        ]);
    }

    public function form()
    {
        Auth::requireAdmin();
        $id = (int) $this->input('id', 0);
        $row = $id ? Database::fetch('SELECT * FROM inventories WHERE id=:id', ['id' => $id]) : null;
        $lokasis = Database::fetchAll('SELECT id, nama_lokasi FROM lokasis ORDER BY nama_lokasi ASC');
        $jabatans = Database::fetchAll('SELECT id, nama_jabatan FROM jabatans ORDER BY nama_jabatan ASC');
        $this->view('inventory/form', [
            'title' => $id ? 'Edit Inventory' : 'Tambah Inventory',
            'row' => $row,
            'lokasis' => $lokasis,
            'jabatans' => $jabatans,
        ]);
    }

    public function save()
    {
        Auth::requireAdmin();
        $id = (int) $this->input('id', 0);
        $kode = trim((string) $this->input('kode_barang'));
        if ($kode === '') {
            $next = Database::fetch('SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM inventories');
            $kode = 'INV-' . date('Ymd') . '-' . str_pad((string) $next['next_id'], 4, '0', STR_PAD_LEFT);
        }
        $params = [
            'kode_barang' => $kode,
            'nama_barang' => trim((string) $this->input('nama_barang')),
            'stok' => (float) $this->input('stok', 0),
            'uom' => trim((string) $this->input('uom')),
            'desc' => trim((string) $this->input('desc')),
            'lokasi_id' => $this->input('lokasi_id') !== '' ? (int) $this->input('lokasi_id') : null,
            'jabatan_id' => $this->input('jabatan_id') !== '' ? (int) $this->input('jabatan_id') : null,
        ];

        if ($id) {
            Database::execute(
                'UPDATE inventories SET kode_barang=:kode_barang, nama_barang=:nama_barang, stok=:stok, uom=:uom, `desc`=:desc, lokasi_id=:lokasi_id, jabatan_id=:jabatan_id, updated_at=:updated_at WHERE id=:id',
                $params + ['updated_at' => date('Y-m-d H:i:s'), 'id' => $id]
            );
            flash('success', 'Inventory berhasil diperbarui.');
        } else {
            Database::execute(
                'INSERT INTO inventories (kode_barang, nama_barang, stok, uom, `desc`, lokasi_id, jabatan_id, created_at, updated_at) VALUES (:kode_barang, :nama_barang, :stok, :uom, :desc, :lokasi_id, :jabatan_id, :created_at, :updated_at)',
                $params + ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
            );
            flash('success', 'Inventory berhasil ditambahkan.');
        }
        redirect('inventory');
    }

    public function adjust()
    {
        Auth::requireAdmin();
        $id = (int) $this->input('id');
        $mode = $this->input('mode');
        $qty = (float) $this->input('qty', 0);
        $row = Database::fetch('SELECT * FROM inventories WHERE id=:id', ['id' => $id]);
        if (!$row) {
            flash('error', 'Barang tidak ditemukan.');
            redirect('inventory');
        }
        $stok = (float) $row['stok'];
        $newStok = $mode === 'minus' ? max(0, $stok - $qty) : $stok + $qty;
        Database::execute('UPDATE inventories SET stok=:stok, updated_at=:updated_at WHERE id=:id', ['stok' => $newStok, 'updated_at' => date('Y-m-d H:i:s'), 'id' => $id]);
        flash('success', 'Stok berhasil diperbarui menjadi ' . $newStok . '.');
        redirect('inventory');
    }

    public function delete()
    {
        Auth::requireAdmin();
        Database::execute('DELETE FROM inventories WHERE id=:id', ['id' => (int) $this->input('id')]);
        flash('success', 'Inventory berhasil dihapus.');
        redirect('inventory');
    }

    private function exportCsv(array $rows): void
    {

        $exportRows = [];
        $no = 1;
        foreach ($rows as $row) {
            $exportRows[] = [
                $no++,
                $row['kode_barang'] ?? '',
                $row['nama_barang'] ?? '',
                $row['stok'] ?? 0,
                $row['uom'] ?? '',
                $row['desc'] ?? '',
                $row['nama_lokasi'] ?? '',
                $row['nama_jabatan'] ?? '',
            ];
        }

        ExportHelper::downloadExcel(
            'inventory-export-' . date('Ymd-His') . '.xlsx',
            'Data Inventory',
            ['No', 'Kode Barang', 'Nama Barang', 'Stok', 'UOM', 'Deskripsi', 'Lokasi', 'Divisi / Jabatan'],
            $exportRows,
            ['empty_message' => 'Belum ada data inventory untuk diexport.']
        );
}
}
