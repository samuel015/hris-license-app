<?php
$entries = $entries ?? [];
$search = trim((string) ($search ?? ''));
$status = trim((string) ($status ?? ''));
$selectedDate = trim((string) ($selectedDate ?? ''));
$page = $page ?? [];
$editRow = $editRow ?? null;

if (!function_exists('mep_trip_att_date')) {
    function mep_trip_att_date($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '-';
        }
        $timestamp = strtotime($value);
        return $timestamp ? date('j/n/Y', $timestamp) : $value;
    }
}

if (!function_exists('mep_trip_att_initials')) {
    function mep_trip_att_initials($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'U';
        }
        $parts = preg_split('/\s+/', $name);
        $initials = '';
        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }
            $initials .= strtoupper(substr($part, 0, 1));
            if (strlen($initials) >= 2) {
                break;
            }
        }
        return $initials !== '' ? $initials : 'U';
    }
}

if (!function_exists('mep_trip_att_badge')) {
    function mep_trip_att_badge($label, $tone = 'success', $kind = 'status')
    {
        return '<span class="mep-pill mep-pill-' . e($tone) . ' mep-pill-' . e($kind) . '">' . e($label) . '</span>';
    }
}

$formStatuses = $page['statuses'] ?? ['diajukan', 'disetujui', 'selesai', 'ditolak'];
$exportUrl = 'index.php?' . http_build_query(array_filter([
    'route' => 'trip-attendance',
    'search' => $search,
    'status' => $status,
    'tanggal' => $selectedDate,
    'export' => 'csv',
], function ($value) {
    return $value !== '' && $value !== null;
}));
?>

<div class="mep-log-page">
    <div class="mep-log-header mep-log-header-stack">
        <div>
            <h1>Absen Dinas</h1>
            <p>Catat aktivitas dinas luar kantor dengan tampilan ringkas dan mudah dipantau.</p>
        </div>
        <a class="mep-export-button" href="<?php echo e($exportUrl); ?>">Export Excel</a>
    </div>

    <div class="mep-duty-layout">
        <?php if (Auth::isAdmin()): ?>
            <section class="mep-duty-form-card">
                <div class="mep-duty-card-head">
                    <h2><?php echo $editRow ? 'Ubah Data Dinas' : 'Input Absen Dinas'; ?></h2>
                    <p>Simpan data dinas agar langsung masuk ke daftar monitoring.</p>
                </div>
                <form method="post" action="index.php?route=pages/save" class="mep-duty-form-grid">
                    <input type="hidden" name="slug" value="trip-attendance">
                    <input type="hidden" name="id" value="<?php echo e((string) ($editRow['id'] ?? '0')); ?>">
                    <label class="mep-duty-field mep-duty-field-wide">
                        <span>Nama Pegawai / Judul Tugas</span>
                        <input type="text" name="judul" value="<?php echo e((string) ($editRow['judul'] ?? '')); ?>" placeholder="Contoh: Dwi Tantri - Kunjungan cabang">
                    </label>
                    <label class="mep-duty-field">
                        <span>Lokasi / Tujuan</span>
                        <input type="text" name="kategori" value="<?php echo e((string) ($editRow['kategori'] ?? '')); ?>" placeholder="Contoh: Jakarta Selatan">
                    </label>
                    <label class="mep-duty-field">
                        <span>Status</span>
                        <select name="status">
                            <?php foreach ($formStatuses as $option): ?>
                                <option value="<?php echo e($option); ?>" <?php echo (($editRow['status'] ?? '') === $option || (!$editRow && $status === $option)) ? 'selected' : ''; ?>><?php echo e(ucfirst(str_replace('_', ' ', $option))); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="mep-duty-field">
                        <span>Tanggal</span>
                        <input type="date" name="tanggal" value="<?php echo e((string) ($editRow['tanggal'] ?? date('Y-m-d'))); ?>">
                    </label>
                    <label class="mep-duty-field mep-duty-field-wide">
                        <span>Keterangan</span>
                        <textarea name="keterangan" rows="4" placeholder="Tulis catatan singkat perjalanan atau kegiatan dinas."><?php echo e((string) ($editRow['keterangan'] ?? '')); ?></textarea>
                    </label>
                    <div class="mep-duty-actions">
                        <button type="submit" class="mep-filter-button">Simpan Data</button>
                        <?php if ($editRow): ?>
                            <a href="index.php?route=trip-attendance" class="mep-secondary-button">Batal Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>
        <?php endif; ?>

        <section class="mep-log-shell mep-duty-table-shell">
            <form method="get" action="index.php" class="mep-filter-grid">
                <input type="hidden" name="route" value="trip-attendance">
                <label class="mep-filter-field">
                    <span>Cari Nama</span>
                    <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama...">
                </label>
                <label class="mep-filter-field mep-filter-select">
                    <span>Status</span>
                    <select name="status">
                        <option value="">Semua Status</option>
                        <?php foreach ($formStatuses as $option): ?>
                            <option value="<?php echo e($option); ?>" <?php echo $status === $option ? 'selected' : ''; ?>><?php echo e(ucfirst(str_replace('_', ' ', $option))); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="mep-filter-field">
                    <span>Tanggal</span>
                    <input type="date" name="tanggal" value="<?php echo e($selectedDate); ?>">
                </label>
                <button class="mep-filter-button" type="submit">Filter Data</button>
            </form>

            <div class="mep-table-wrap">
                <table class="mep-log-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pegawai</th>
                            <th>Lokasi</th>
                            <th>Tipe</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Foto</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entries as $index => $entry): ?>
                            <?php
                            $timestamp = !empty($entry['updated_at']) ? strtotime((string) $entry['updated_at']) : (!empty($entry['created_at']) ? strtotime((string) $entry['created_at']) : false);
                            $statusValue = strtolower(trim((string) ($entry['status'] ?? '')));
                            $statusTone = in_array($statusValue, ['selesai', 'disetujui'], true) ? 'success' : (in_array($statusValue, ['ditolak'], true) ? 'danger' : 'neutral');
                            ?>
                            <tr>
                                <td class="mep-row-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                                <td>
                                    <div class="mep-employee-cell">
                                        <div class="mep-employee-avatar"><?php echo e(mep_trip_att_initials($entry['judul'] ?? 'U')); ?></div>
                                        <div>
                                            <strong><?php echo e($entry['judul'] ?? '-'); ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td class="mep-location-cell"><?php echo e(trim((string) ($entry['kategori'] ?? '')) ?: '-'); ?></td>
                                <td><?php echo mep_trip_att_badge('Dinas', 'success', 'type'); ?></td>
                                <td><?php echo e(mep_trip_att_date($entry['tanggal'] ?? '')); ?></td>
                                <td class="mep-time-cell"><?php echo e($timestamp ? date('H:i', $timestamp) : '-'); ?></td>
                                <td><span class="mep-dash-box">-</span></td>
                                <td class="mep-note-cell"><?php echo e(trim((string) ($entry['keterangan'] ?? '')) ?: '-'); ?></td>
                                <td><?php echo mep_trip_att_badge(ucfirst(str_replace('_', ' ', (string) ($entry['status'] ?? '-'))), $statusTone); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($entries)): ?>
                            <tr>
                                <td colspan="9" class="mep-empty-state">
                                    <strong>Belum ada catatan absen dinas</strong>
                                    <span>Input data dinas terlebih dahulu agar monitoring tampil di tabel ini.</span>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
