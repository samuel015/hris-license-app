<?php
$rows = $rows ?? [];
$locations = $locations ?? [];
$officeLocation = $officeLocation ?? [];
$search = trim((string) ($search ?? ''));
$selectedLocationId = (int) ($selectedLocationId ?? 0);
$selectedDate = trim((string) ($selectedDate ?? ''));

if (!function_exists('mep_attendance_date')) {
    function mep_attendance_date($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '-';
        }

        $timestamp = strtotime($value);
        return $timestamp ? date('j/n/Y', $timestamp) : $value;
    }
}

if (!function_exists('mep_attendance_initials')) {
    function mep_attendance_initials($name)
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

if (!function_exists('mep_attendance_location')) {
    function mep_attendance_location($value, $fallback = '-')
    {
        $value = trim((string) $value);
        if ($value === 'inside-radius') {
            return 'Dalam Radius';
        }
        if ($value === 'outside-radius') {
            return 'Luar Radius';
        }
        if ($value === 'gps-terekam') {
            return 'GPS Terekam';
        }
        if ($value !== '') {
            return $value;
        }
        return $fallback;
    }
}

if (!function_exists('mep_attendance_asset')) {
    function mep_attendance_asset($path)
    {
        $path = trim((string) $path);
        if ($path === '') {
            return '';
        }
        if (preg_match('~^(https?:)?//~', $path)) {
            return $path;
        }
        return asset(ltrim($path, '/'));
    }
}

if (!function_exists('mep_badge')) {
    function mep_badge($label, $tone = 'success', $kind = 'status')
    {
        return '<span class="mep-pill mep-pill-' . e($tone) . ' mep-pill-' . e($kind) . '">' . e($label) . '</span>';
    }
}

$events = [];
$fallbackLocation = trim((string) ($officeLocation['nama_lokasi'] ?? '-')) ?: '-';
foreach ($rows as $row) {
    $employeeName = trim((string) ($row['name'] ?? 'Pegawai')) ?: 'Pegawai';
    $baseLocation = trim((string) ($row['assigned_location_name'] ?? '')) ?: $fallbackLocation;

    if (trim((string) ($row['jam_absen'] ?? '')) !== '') {
        $events[] = [
            'name' => $employeeName,
            'initials' => mep_attendance_initials($employeeName),
            'location' => mep_attendance_location($row['assigned_location_name'] ?? ($row['lock_location'] ?? ''), $baseLocation),
            'type' => 'Masuk',
            'type_tone' => 'success',
            'date' => mep_attendance_date($row['tanggal'] ?? ''),
            'time' => substr((string) $row['jam_absen'], 0, 5),
            'photo' => mep_attendance_asset($row['foto_jam_absen'] ?? ''),
            'note' => trim((string) ($row['keterangan_masuk'] ?? '')),
            'status' => (int) ($row['telat'] ?? 0) > 0 ? 'Terlambat' : 'Tepat Waktu',
            'status_tone' => (int) ($row['telat'] ?? 0) > 0 ? 'danger' : 'success',
            'sort_key' => strtotime((string) ($row['tanggal'] ?? '') . ' ' . substr((string) ($row['jam_absen'] ?? '00:00'), 0, 5) . ':00') ?: 0,
            'is_overtime' => !empty($row['is_overtime']),
        ];
    }

    if (trim((string) ($row['jam_pulang'] ?? '')) !== '') {
        $events[] = [
            'name' => $employeeName,
            'initials' => mep_attendance_initials($employeeName),
            'location' => mep_attendance_location($row['assigned_location_name'] ?? ($row['lock_location'] ?? ''), $baseLocation),
            'type' => 'Pulang',
            'type_tone' => 'danger',
            'date' => mep_attendance_date($row['tanggal'] ?? ''),
            'time' => substr((string) $row['jam_pulang'], 0, 5),
            'photo' => mep_attendance_asset($row['foto_jam_pulang'] ?? ($row['foto_jam_absen'] ?? '')),
            'note' => trim((string) ($row['keterangan_pulang'] ?? '')),
            'status' => (int) ($row['pulang_cepat'] ?? 0) > 0 ? 'Pulang Cepat' : 'Tepat Waktu',
            'status_tone' => (int) ($row['pulang_cepat'] ?? 0) > 0 ? 'danger' : 'success',
            'sort_key' => strtotime((string) ($row['tanggal'] ?? '') . ' ' . substr((string) ($row['jam_pulang'] ?? '00:00'), 0, 5) . ':00') ?: 0,
            'is_overtime' => !empty($row['is_overtime']),
        ];
    }
}

usort($events, function ($a, $b) {
    return ($b['sort_key'] ?? 0) <=> ($a['sort_key'] ?? 0);
});

$pageRoute = trim((string) ($pageRoute ?? 'attendance')) ?: 'attendance';
$pageTitle = trim((string) ($pageTitle ?? 'Data Absen')) ?: 'Data Absen';
$pageSubtitle = trim((string) ($pageSubtitle ?? 'Real-time monitoring of employee check-ins and check-outs.')) ?: 'Real-time monitoring of employee check-ins and check-outs.';
$pageClass = trim((string) ($pageClass ?? 'mep-log-page')) ?: 'mep-log-page';
$headerClass = trim((string) ($headerClass ?? 'mep-log-header')) ?: 'mep-log-header';
$shellClass = trim((string) ($shellClass ?? 'mep-log-shell')) ?: 'mep-log-shell';
$filterGridClass = trim((string) ($filterGridClass ?? 'mep-filter-grid')) ?: 'mep-filter-grid';
$tableClass = trim((string) ($tableClass ?? 'mep-log-table')) ?: 'mep-log-table';
$exportRoute = trim((string) ($exportRoute ?? 'attendance/export')) ?: 'attendance/export';

$exportUrl = 'index.php?' . http_build_query(array_filter([
    'route' => $exportRoute,
    'search' => $search,
    'location_id' => $selectedLocationId,
    'tanggal' => $selectedDate,
], function ($value, $key) {
    if ($key === 'location_id') {
        return (int) $value > 0;
    }
    return $value !== '' && $value !== null;
}, ARRAY_FILTER_USE_BOTH));
?>

<div class="<?php echo e($pageClass); ?>">
    <div class="<?php echo e($headerClass); ?>">
        <div>
            <h1><?php echo e($pageTitle); ?></h1>
            <p><?php echo e($pageSubtitle); ?></p>
        </div>
        <a class="mep-export-button" href="<?php echo e($exportUrl); ?>">Export Excel</a>
    </div>

    <section class="<?php echo e($shellClass); ?>">
        <form method="get" action="index.php" class="<?php echo e($filterGridClass); ?>">
            <input type="hidden" name="route" value="<?php echo e($pageRoute); ?>">
            <label class="mep-filter-field">
                <span>Cari Nama</span>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama...">
            </label>
            <label class="mep-filter-field mep-filter-select">
                <span>Lokasi</span>
                <select name="location_id">
                    <option value="0">Semua Lokasi</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo e($location['id']); ?>" <?php echo $selectedLocationId === (int) $location['id'] ? 'selected' : ''; ?>><?php echo e($location['nama_lokasi']); ?></option>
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
            <table class="<?php echo e($tableClass); ?>">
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
                    <?php foreach ($events as $index => $event): ?>
                        <tr>
                            <td class="mep-row-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                            <td>
                                <div class="mep-employee-cell">
                                    <div class="mep-employee-avatar"><?php echo e($event['initials']); ?></div>
                                    <div>
                                        <strong><?php echo e($event['name']); ?></strong>
                                    </div>
                                </div>
                            </td>
                            <td class="mep-location-cell"><?php echo e($event['location']); ?></td>
                            <td><?php echo mep_badge($event['type'], $event['type_tone'], 'type'); ?></td>
                            <td><?php echo e($event['date']); ?></td>
                            <td class="mep-time-cell"><?php echo e($event['time']); ?></td>
                            <td>
                                <?php if ($event['photo'] !== ''): ?>
                                    <a class="mep-photo-link" href="<?php echo e($event['photo']); ?>" target="_blank" rel="noopener">
                                        <img src="<?php echo e($event['photo']); ?>" alt="Foto <?php echo e($event['name']); ?>">
                                    </a>
                                <?php else: ?>
                                    <span class="mep-dash-box">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="mep-note-cell"><?php echo e($event['note'] !== '' ? $event['note'] : '-'); ?></td>
                            <td><?php echo mep_badge($event['status'], $event['status_tone']); ?><?php if (!empty($event['is_overtime'])): ?> <span class="mep-pill mep-pill-success mep-pill-status" style="background:#dcfce7;color:#15803d">LEMBUR</span><?php endif; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($events)): ?>
                        <tr>
                            <td colspan="9" class="mep-empty-state">
                                <strong>Belum ada log absensi</strong>
                                <span>Data check-in dan check-out akan muncul di sini setelah absensi direkam.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
