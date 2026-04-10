<?php
$entries = $entries ?? [];
$employees = $employees ?? [];
$employeeId = (int) ($employeeId ?? 0);
$startDate = trim((string) ($startDate ?? ''));
$endDate = trim((string) ($endDate ?? ''));

if (!function_exists('trip_data_asset')) {
    function trip_data_asset($path)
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

if (!function_exists('trip_data_initials')) {
    function trip_data_initials($name)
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

if (!function_exists('trip_data_shift_label')) {
    function trip_data_shift_label($row)
    {
        $name = trim((string) ($row['nama_shift'] ?? ''));
        $in = trim((string) ($row['shift_masuk'] ?? ''));
        $out = trim((string) ($row['shift_keluar'] ?? ''));
        if ($name === '' && $in === '' && $out === '') {
            return '-';
        }
        if ($name === '') {
            $name = 'Shift';
        }
        $window = '';
        if ($in !== '' || $out !== '') {
            $window = '(' . ($in !== '' ? substr($in, 0, 5) : '--:--') . ' - ' . ($out !== '' ? substr($out, 0, 5) : '--:--') . ')';
        }
        return trim($name . ' ' . $window);
    }
}

if (!function_exists('trip_data_time_label')) {
    function trip_data_time_label($value, $fallback)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return $fallback;
        }
        return preg_match('/^\d{2}:\d{2}/', $value, $matches) ? $matches[0] : $value;
    }
}

if (!function_exists('trip_data_delta_label')) {
    function trip_data_delta_label($timeValue, $deltaValue, $fallback, $normalText)
    {
        if (trim((string) $timeValue) === '') {
            return $fallback;
        }
        $minutes = (int) $deltaValue;
        if ($minutes > 0) {
            return $minutes . ' MENIT';
        }
        return $normalText;
    }
}

if (!function_exists('trip_data_location_label')) {
    function trip_data_location_label($distanceValue, $latitudeValue, $longitudeValue, $fallback)
    {
        $distanceValue = trim((string) $distanceValue);
        $latitudeValue = trim((string) $latitudeValue);
        $longitudeValue = trim((string) $longitudeValue);

        if ($distanceValue !== '' && is_numeric($distanceValue)) {
            $distance = (float) $distanceValue;
            return $distance <= 0 ? 'TEPAT TITIK' : round($distance) . ' M DARI TITIK';
        }
        if ($latitudeValue !== '' && $longitudeValue !== '') {
            return 'GPS TEREKAM';
        }
        return $fallback;
    }
}

if (!function_exists('trip_data_status_badge')) {
    function trip_data_status_badge($label, $tone)
    {
        return '<span class="trip-ledger-pill trip-ledger-pill-' . e($tone) . '">' . e($label) . '</span>';
    }
}

$exportUrl = 'index.php?' . http_build_query(array_filter([
    'route' => 'trip-data',
    'employee_id' => $employeeId,
    'start_date' => $startDate,
    'end_date' => $endDate,
    'export' => 'csv',
], function ($value, $key) {
    if ($key === 'employee_id') {
        return (int) $value > 0;
    }
    return $value !== '' && $value !== null;
}, ARRAY_FILTER_USE_BOTH));
?>

<div class="trip-ledger-page">
    <div class="trip-ledger-header">
        <div>
            <h1>Data Dinas</h1>
        </div>
        <a class="trip-ledger-export" href="<?php echo e($exportUrl); ?>">Export</a>
    </div>

    <section class="trip-ledger-shell">
        <form method="get" action="index.php" class="trip-ledger-filters">
            <input type="hidden" name="route" value="trip-data">
            <label class="trip-ledger-field trip-ledger-field-select">
                <select name="employee_id">
                    <option value="0">Semua Pegawai</option>
                    <?php foreach ($employees as $employee): ?>
                        <option value="<?php echo e($employee['id']); ?>" <?php echo $employeeId === (int) $employee['id'] ? 'selected' : ''; ?>><?php echo e($employee['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="trip-ledger-field">
                <input type="date" name="start_date" value="<?php echo e($startDate); ?>">
            </label>
            <label class="trip-ledger-field">
                <input type="date" name="end_date" value="<?php echo e($endDate); ?>">
            </label>
        </form>

        <div class="trip-ledger-table-wrap">
            <table class="trip-ledger-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pegawai</th>
                        <th>Shift</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Telat</th>
                        <th>Lokasi Masuk</th>
                        <th>Foto Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Pulang Cepat</th>
                        <th>Lokasi Pulang</th>
                        <th>Foto Pulang</th>
                        <th>Status Absen</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($entries)): ?>
                        <?php foreach ($entries as $index => $row): ?>
                            <?php
                            $employeeName = trim((string) ($row['employee_name'] ?? 'Pegawai')) ?: 'Pegawai';
                            $checkin = trim((string) ($row['jam_absen'] ?? ''));
                            $checkout = trim((string) ($row['jam_pulang'] ?? ''));
                            $statusTone = 'danger';
                            $statusLabel = 'BELUM ABSEN';
                            if ($checkin !== '' && $checkout !== '') {
                                $statusLabel = ((int) ($row['telat'] ?? 0) > 0 || (int) ($row['pulang_cepat'] ?? 0) > 0) ? 'PERLU REVIEW' : 'LENGKAP';
                                $statusTone = $statusLabel === 'LENGKAP' ? 'success' : 'warning';
                            } elseif ($checkin !== '') {
                                $statusLabel = 'BELUM PULANG';
                                $statusTone = 'warning';
                            }
                            $fotoMasuk = trip_data_asset($row['foto_jam_absen'] ?? '');
                            $fotoPulang = trip_data_asset($row['foto_jam_pulang'] ?? '');
                            ?>
                            <tr>
                                <td class="trip-ledger-no"><?php echo e($index + 1); ?>.</td>
                                <td>
                                    <div class="trip-ledger-employee">
                                        <span class="trip-ledger-avatar"><?php echo e(trip_data_initials($employeeName)); ?></span>
                                        <strong><?php echo e($employeeName); ?></strong>
                                    </div>
                                </td>
                                <td class="trip-ledger-shift"><?php echo e(trip_data_shift_label($row)); ?></td>
                                <td><?php echo e(trip_data_time_label($row['tanggal'] ?? '', '-')); ?></td>
                                <td><?php echo trip_data_status_badge(trip_data_time_label($row['jam_absen'] ?? '', 'BELUM ABSEN'), $checkin !== '' ? 'neutral' : 'danger'); ?></td>
                                <td><?php echo trip_data_status_badge(trip_data_delta_label($row['jam_absen'] ?? '', $row['telat'] ?? 0, 'BELUM ABSEN', 'TEPAT WAKTU'), $checkin === '' ? 'danger' : (((int) ($row['telat'] ?? 0) > 0) ? 'warning' : 'success')); ?></td>
                                <td><?php echo trip_data_status_badge(trip_data_location_label($row['jarak_masuk'] ?? '', $row['lat_absen'] ?? '', $row['long_absen'] ?? '', 'BELUM ABSEN'), $checkin !== '' ? 'neutral' : 'danger'); ?></td>
                                <td>
                                    <?php if ($fotoMasuk !== ''): ?>
                                        <a class="trip-ledger-photo" href="<?php echo e($fotoMasuk); ?>" target="_blank" rel="noopener"><img src="<?php echo e($fotoMasuk); ?>" alt="Foto Masuk"></a>
                                    <?php else: ?>
                                        <span class="trip-ledger-photo trip-ledger-photo-empty">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo trip_data_status_badge(trip_data_time_label($row['jam_pulang'] ?? '', 'BELUM PULANG'), $checkout !== '' ? 'neutral' : 'danger'); ?></td>
                                <td><?php echo trip_data_status_badge(trip_data_delta_label($row['jam_pulang'] ?? '', $row['pulang_cepat'] ?? 0, 'BELUM PULANG', 'TEPAT WAKTU'), $checkout === '' ? 'danger' : (((int) ($row['pulang_cepat'] ?? 0) > 0) ? 'warning' : 'success')); ?></td>
                                <td><?php echo trip_data_status_badge(trip_data_location_label($row['jarak_pulang'] ?? '', $row['lat_pulang'] ?? '', $row['long_pulang'] ?? '', 'BELUM PULANG'), $checkout !== '' ? 'neutral' : 'danger'); ?></td>
                                <td>
                                    <?php if ($fotoPulang !== ''): ?>
                                        <a class="trip-ledger-photo" href="<?php echo e($fotoPulang); ?>" target="_blank" rel="noopener"><img src="<?php echo e($fotoPulang); ?>" alt="Foto Pulang"></a>
                                    <?php else: ?>
                                        <span class="trip-ledger-photo trip-ledger-photo-empty">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo trip_data_status_badge($statusLabel, $statusTone); ?></td>
                                <td>
                                    <div class="trip-ledger-actions">
                                        <a href="#" aria-label="Lihat">◦</a>
                                        <a href="#" aria-label="Ubah">✎</a>
                                        <a href="#" aria-label="Hapus">🗑</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="14" class="trip-ledger-empty">
                                <span class="trip-ledger-spinner"></span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
