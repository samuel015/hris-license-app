<?php
class SettingsController extends Controller
{
    private static $officeSchemaEnsured = false;

    private function ensureOfficeSchema()
    {
        if (self::$officeSchemaEnsured) {
            return;
        }

        $columns = [
            'logo' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN logo TEXT NULL' : 'ALTER TABLE settings ADD COLUMN logo VARCHAR(255) NULL AFTER name',
            'form_cuti' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN form_cuti TEXT NULL' : 'ALTER TABLE settings ADD COLUMN form_cuti VARCHAR(255) NULL AFTER logo',
            'form_lembur' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN form_lembur TEXT NULL' : 'ALTER TABLE settings ADD COLUMN form_lembur VARCHAR(255) NULL AFTER form_cuti',
            'slip_gaji' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN slip_gaji TEXT NULL' : 'ALTER TABLE settings ADD COLUMN slip_gaji VARCHAR(255) NULL AFTER form_lembur',
            'nama_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN nama_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN nama_kantor VARCHAR(255) NULL AFTER email',
            'lat_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN lat_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN lat_kantor VARCHAR(255) NULL AFTER nama_kantor',
            'long_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN long_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN long_kantor VARCHAR(255) NULL AFTER lat_kantor',
            'radius_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN radius_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN radius_kantor VARCHAR(255) NULL AFTER long_kantor',
            'keterangan_kantor' => Database::isSqlite() ? 'ALTER TABLE settings ADD COLUMN keterangan_kantor TEXT NULL' : 'ALTER TABLE settings ADD COLUMN keterangan_kantor TEXT NULL AFTER radius_kantor',
        ];

        foreach ($columns as $column => $sql) {
            if (!Database::columnExists('settings', $column)) {
                Database::execute($sql);
            }
        }

        $setting = Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1');
        $fallbackOffice = Database::fetch('SELECT * FROM lokasis WHERE status = :status ORDER BY id ASC LIMIT 1', ['status' => 'aktif'])
            ?: Database::fetch('SELECT * FROM lokasis ORDER BY id ASC LIMIT 1');

        if ($setting && $fallbackOffice && empty($setting['lat_kantor']) && empty($setting['long_kantor'])) {
            Database::execute('UPDATE settings SET nama_kantor = :nama_kantor, lat_kantor = :lat_kantor, long_kantor = :long_kantor, radius_kantor = :radius_kantor, keterangan_kantor = :keterangan_kantor, updated_at = :updated_at WHERE id = :id', [
                'nama_kantor' => !empty($setting['nama_kantor']) ? $setting['nama_kantor'] : ($fallbackOffice['nama_lokasi'] ?? 'Rumah Sakit Utama'),
                'lat_kantor' => $fallbackOffice['lat_kantor'] ?? '',
                'long_kantor' => $fallbackOffice['long_kantor'] ?? '',
                'radius_kantor' => !empty($setting['radius_kantor']) ? $setting['radius_kantor'] : ($fallbackOffice['radius'] ?? '100'),
                'keterangan_kantor' => !empty($setting['keterangan_kantor']) ? $setting['keterangan_kantor'] : ($fallbackOffice['keterangan'] ?? ''),
                'updated_at' => date('Y-m-d H:i:s'),
                'id' => $setting['id'],
            ]);
        }

        self::$officeSchemaEnsured = true;
    }

    public function index()
    {
        Auth::requireAdmin();
        $this->ensureOfficeSchema();
        $row = Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1');
        $this->view('settings/index', ['title' => 'Settings', 'row' => $row]);
    }

    public function save()
    {
        Auth::requireAdmin();
        $this->ensureOfficeSchema();
        $row = Database::fetch('SELECT * FROM settings ORDER BY id ASC LIMIT 1');

        $mapsUrl = $this->input('maps_url', '');
        $lat = $this->normalizeCoordinate($this->input('lat_kantor', $row['lat_kantor'] ?? ''));
        $lng = $this->normalizeCoordinate($this->input('long_kantor', $row['long_kantor'] ?? ''));
        if (($lat === '' || $lng === '') && $mapsUrl !== '') {
            $coords = $this->extractCoordinatesFromMapsUrl($mapsUrl);
            if ($coords) {
                $lat = $lat !== '' ? $lat : $coords['lat'];
                $lng = $lng !== '' ? $lng : $coords['lng'];
            }
        }

        $params = [
            'name' => $this->input('name', $row['name'] ?? ''),
            'logo' => $this->uploadSettingsFile('logo', 'image', $row['logo'] ?? null),
            'alamat' => $this->input('alamat', $row['alamat'] ?? ''),
            'phone' => $this->input('phone', $row['phone'] ?? ''),
            'whatsapp' => $this->input('whatsapp', $row['whatsapp'] ?? ''),
            'email' => $this->input('email', $row['email'] ?? ''),
            'api_url' => $this->input('api_url', $row['api_url'] ?? ''),
            'api_whatsapp' => $this->input('api_whatsapp', $row['api_whatsapp'] ?? ''),
            'form_cuti' => $this->uploadSettingsFile('form_cuti', 'document', $row['form_cuti'] ?? null),
            'form_lembur' => $this->uploadSettingsFile('form_lembur', 'document', $row['form_lembur'] ?? null),
            'slip_gaji' => $this->uploadSettingsFile('slip_gaji', 'document', $row['slip_gaji'] ?? null),
            'nama_kantor' => $this->input('nama_kantor', $row['nama_kantor'] ?? ''),
            'lat_kantor' => $lat,
            'long_kantor' => $lng,
            'radius_kantor' => $this->input('radius_kantor', $row['radius_kantor'] ?? ''),
            'keterangan_kantor' => $this->input('keterangan_kantor', $row['keterangan_kantor'] ?? ''),
        ];

        if ($row) {
            Database::execute('UPDATE settings SET name=:name, logo=:logo, alamat=:alamat, phone=:phone, whatsapp=:whatsapp, email=:email, api_url=:api_url, api_whatsapp=:api_whatsapp, form_cuti=:form_cuti, form_lembur=:form_lembur, slip_gaji=:slip_gaji, nama_kantor=:nama_kantor, lat_kantor=:lat_kantor, long_kantor=:long_kantor, radius_kantor=:radius_kantor, keterangan_kantor=:keterangan_kantor, updated_at=:updated_at WHERE id=:id', $params + ['updated_at' => date('Y-m-d H:i:s'), 'id' => $row['id']]);
            flash('success', 'Settings berhasil diperbarui.');
        } else {
            Database::execute('INSERT INTO settings (name, logo, alamat, phone, whatsapp, email, api_url, api_whatsapp, form_cuti, form_lembur, slip_gaji, nama_kantor, lat_kantor, long_kantor, radius_kantor, keterangan_kantor, created_at, updated_at) VALUES (:name, :logo, :alamat, :phone, :whatsapp, :email, :api_url, :api_whatsapp, :form_cuti, :form_lembur, :slip_gaji, :nama_kantor, :lat_kantor, :long_kantor, :radius_kantor, :keterangan_kantor, :created_at, :updated_at)', $params + ['created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            flash('success', 'Settings berhasil disimpan.');
        }
        redirect('settings');
    }

    private function uploadSettingsFile($field, $type, $current = null)
    {
        if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
            return $current;
        }

        $file = $_FILES[$field];
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            return $current;
        }

        if ($error !== UPLOAD_ERR_OK) {
            flash('error', 'Upload file settings gagal. Silakan coba lagi.');
            return $current;
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            flash('error', 'File upload settings tidak valid.');
            return $current;
        }

        $originalName = (string) ($file['name'] ?? 'file');
        $extension = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = $type === 'image'
            ? ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']
            : ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

        if (!in_array($extension, $allowed, true)) {
            flash('error', $type === 'image' ? 'Logo harus berupa JPG, PNG, WEBP, GIF, atau SVG.' : 'Template harus berupa PDF, DOC, DOCX, XLS, XLSX, PPT, atau PPTX.');
            return $current;
        }

        $dir = public_path('uploads/settings');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $safeField = preg_replace('/[^a-z0-9_\-]/i', '-', $field);
        try {
            $suffix = bin2hex(random_bytes(4));
        } catch (Throwable $e) {
            $suffix = substr(sha1(uniqid((string) mt_rand(), true)), 0, 8);
        }
        $fileName = $safeField . '_' . date('Ymd_His') . '_' . $suffix . '.' . $extension;
        $destination = $dir . DIRECTORY_SEPARATOR . $fileName;

        if (!move_uploaded_file($tmp, $destination)) {
            flash('error', 'File settings gagal disimpan ke server.');
            return $current;
        }

        $relativePath = 'uploads/settings/' . $fileName;
        $this->deleteOldUploadedFile($current);
        return $relativePath;
    }

    private function deleteOldUploadedFile($relativePath)
    {
        $relativePath = trim((string) $relativePath);
        if ($relativePath === '' || strpos($relativePath, 'uploads/settings/') !== 0) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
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
