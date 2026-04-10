<?php
if (Auth::check() && Auth::hasRole(['perawat'])) {
    $entries = $entries ?? [];
    $startDate = trim((string) ($startDate ?? '')) ?: date('Y-m-d');
    $endDate = trim((string) ($endDate ?? '')) ?: date('Y-m-d');
    if (!function_exists('nurse_history_badge')) {
        function nurse_history_badge($label, $tone = 'default')
        {
            return '<span class="nurse-history-pill ' . e($tone) . '">' . e($label) . '</span>';
        }
    }
    if (!function_exists('nurse_history_icon')) {
        function nurse_history_icon($name)
        {
            switch ($name) {
                case 'back':
                    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"></path></svg>';
                case 'history':
                    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.71"></path><path d="M3 4v5h5"></path><path d="M12 7v5l3 2"></path></svg>';
                case 'fingerprint':
                    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a6 6 0 0 0-6 6"></path><path d="M12 3a6 6 0 0 1 6 6"></path><path d="M6 11c0-3.31 2.69-6 6-6s6 2.69 6 6"></path><path d="M9 12v1.5a4.5 4.5 0 0 0 9 0V11"></path><path d="M12 10v6.5a3 3 0 0 1-6 0V13"></path><path d="M15 13v1.75a1.75 1.75 0 1 1-3.5 0V12"></path></svg>';
                case 'home':
                    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10.5 12 4l8 6.5"></path><path d="M6 9.5V20h12V9.5"></path></svg>';
                case 'star':
                    return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.8 5.67 6.26.91-4.53 4.41 1.07 6.24L12 17.27 6.4 20.23l1.07-6.24L2.94 9.58l6.26-.91L12 3Z"></path></svg>';
                case 'profile':
                    return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 19c1.5-3 4.2-4.5 7-4.5S17.5 16 19 19"></path></svg>';
                default:
                    return '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle></svg>';
            }
        }
    }

    $recordCards = [];
    $lateCount = 0;
    foreach ($entries as $row) {
        $jamMasuk = trim((string) ($row['jam_absen'] ?? ''));
        $jamPulang = trim((string) ($row['jam_pulang'] ?? ''));
        $status = trim((string) ($row['status_absen'] ?? '')) ?: 'Hadir';
        if ((int) ($row['telat'] ?? 0) > 0) {
            $lateCount++;
        }
        $recordCards[] = [
            'tanggal' => trim((string) ($row['tanggal'] ?? '')),
            'shift' => trim((string) ($row['nama_shift'] ?? '')) ?: 'Shift tidak tersedia',
            'masuk' => $jamMasuk !== '' ? substr($jamMasuk, 0, 5) : '-',
            'pulang' => $jamPulang !== '' ? substr($jamPulang, 0, 5) : '-',
            'status' => $status,
            'telat' => (int) ($row['telat'] ?? 0),
            'pulang_cepat' => (int) ($row['pulang_cepat'] ?? 0),
        ];
    }

    $totalHari = count($entries);
    $hadirCount = 0;
    foreach ($entries as $row) {
        if (trim((string) ($row['jam_absen'] ?? '')) !== '') {
            $hadirCount++;
        }
    }
    ?>
    <style>
    body[data-route="attendance-log"].immersive-role-dashboard{background:linear-gradient(180deg,#f4f6ff 0%,#edf1f8 100%)}
    body[data-route="attendance-log"] .page-body--no-topbar{padding:0 !important;display:flex;justify-content:center}
    body[data-route="attendance-log"] .main-panel--full{padding:0;background:transparent}
    .nurse-history-page{width:min(100%,390px);min-height:100vh;margin:0 auto;padding:0 0 116px;display:flex;flex-direction:column;gap:14px}
    .nurse-history-hero{background:linear-gradient(160deg,#6057ff 0%,#4c38f5 56%,#702df8 100%);color:#fff;padding:22px 18px 86px;border-radius:0 0 34px 34px;position:relative;overflow:hidden;box-shadow:0 18px 44px rgba(82,62,245,.2)}
    .nurse-history-hero::after{content:'';position:absolute;right:-34px;bottom:8px;width:136px;height:136px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.2),rgba(255,255,255,0))}
    .nurse-history-top{display:flex;align-items:center;gap:14px}
    .nurse-history-back{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.26);color:#fff;text-decoration:none;backdrop-filter:blur(8px)}
    .nurse-history-back svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    .nurse-history-title strong{display:block;font-size:28px;letter-spacing:-.04em}
    .nurse-history-title span{display:block;margin-top:4px;font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;opacity:.82}
    .nurse-history-filter{margin:-54px 14px 0;background:#fff;border:1px solid #edf1f7;box-shadow:0 14px 30px rgba(15,23,42,.08);border-radius:26px;padding:16px}
    .nurse-history-filter-head{font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#9aa6ba;margin-bottom:12px}
    .nurse-history-filter-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
    .nurse-history-field span{display:block;margin-bottom:8px;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#9aa6ba}
    .nurse-history-field input{width:100%;height:46px;border-radius:14px;border:1px solid #e6ebf3;background:#f8fafc;padding:0 14px;font:600 14px/1.2 Inter,system-ui,sans-serif;color:#17253d}
    .nurse-history-actions{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
    .nurse-history-btn{height:44px;border-radius:14px;border:1px solid #f3d4d8;background:#fff3f4;color:#ef4355;font:800 12px/1 Inter,system-ui,sans-serif;letter-spacing:.1em;text-transform:uppercase;text-decoration:none;display:flex;align-items:center;justify-content:center}
    .nurse-history-btn.primary{background:#6057ff;border-color:#6057ff;color:#fff}
    .nurse-history-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0;margin:0 14px;background:#fff;border:1px solid #edf1f7;border-radius:24px;box-shadow:0 10px 24px rgba(15,23,42,.06)}
    .nurse-history-stat{padding:16px 10px;text-align:center;position:relative}
    .nurse-history-stat + .nurse-history-stat::before{content:'';position:absolute;left:0;top:16px;bottom:16px;width:1px;background:#edf1f7}
    .nurse-history-stat span{display:block;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#9aa6ba}
    .nurse-history-stat strong{display:block;margin-top:8px;font-size:34px;line-height:1;color:#17253d;letter-spacing:-.06em}
    .nurse-history-stat.success strong{color:#0e9f6e}.nurse-history-stat.danger strong{color:#ef4355}
    .nurse-history-list{margin:0 14px;display:flex;flex-direction:column;gap:12px}
    .nurse-history-card{background:#fff;border:1px solid #edf1f7;box-shadow:0 12px 26px rgba(15,23,42,.06);border-radius:24px;padding:18px}
    .nurse-history-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
    .nurse-history-card strong{display:block;font-size:16px;color:#17253d;letter-spacing:-.03em}
    .nurse-history-card small{display:block;margin-top:4px;font-size:12px;color:#7a879d}
    .nurse-history-pill{display:inline-flex;align-items:center;justify-content:center;padding:7px 12px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;background:#edf2ff;color:#5c52ff}
    .nurse-history-pill.success{background:#ecfdf3;color:#0f9f6e}.nurse-history-pill.danger{background:#fff1f2;color:#ef4355}.nurse-history-pill.warn{background:#fff7e8;color:#d97706}
    .nurse-history-times{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:14px}
    .nurse-history-timebox{border-radius:18px;background:#f8fafc;border:1px solid #eef2f7;padding:14px 12px}
    .nurse-history-timebox span{display:block;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#9aa6ba}
    .nurse-history-timebox strong{display:block;margin-top:8px;font-size:18px;color:#17253d}
    .nurse-history-note{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
    .nurse-history-empty{margin:0 14px;background:#fff;border:1px solid #edf1f7;box-shadow:0 12px 26px rgba(15,23,42,.06);border-radius:28px;padding:46px 24px;text-align:center}
    .nurse-history-empty-icon{width:82px;height:82px;margin:0 auto 16px;border-radius:24px;background:#f8fafc;display:flex;align-items:center;justify-content:center;color:#cbd5e1}
    .nurse-history-empty-icon svg{width:34px;height:34px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    .nurse-history-empty strong{display:block;font-size:18px;color:#17253d;letter-spacing:-.03em}
    .nurse-history-empty span{display:block;margin-top:8px;font-size:13px;color:#7a879d;line-height:1.6}
    .nurse-history-empty a{display:inline-block;margin-top:16px;font-size:12px;font-weight:900;letter-spacing:.1em;text-transform:uppercase;color:#5c52ff;text-decoration:none}
    .nurse-bottom-nav{position:fixed;left:50%;bottom:0;transform:translateX(-50%);width:min(100%,390px);display:grid;grid-template-columns:repeat(5,minmax(0,1fr));align-items:end;padding:12px 14px 14px;background:#fff;border-top:1px solid #e8edf5;box-shadow:0 -10px 28px rgba(15,23,42,.08);z-index:50}
    .nurse-bottom-link{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-decoration:none;color:#8b98af;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.06em;min-height:54px}
    .nurse-bottom-link svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
    .nurse-bottom-link.active{color:#5d55ff}
    .nurse-bottom-link.center{margin-top:-28px}
    .nurse-bottom-link.center .nurse-bottom-icon{width:54px;height:54px;border-radius:18px;background:#0f1835;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 22px rgba(15,24,53,.24);border:4px solid #fff}
    .nurse-bottom-link.center .nurse-bottom-icon svg{width:26px;height:26px}
    @media (min-width:700px){body[data-route="attendance-log"] .page-body--no-topbar{padding:16px 0 32px !important}.nurse-history-page{width:390px;border-radius:36px;overflow:hidden;box-shadow:0 28px 70px rgba(48,60,110,.18)}.nurse-bottom-nav{bottom:16px;border-radius:24px;width:390px;border:1px solid #e8edf5}}
    @media (max-width:389px){.nurse-history-page{width:100%}.nurse-bottom-nav{width:100%}.nurse-history-filter-grid{grid-template-columns:1fr}}
    </style>
    <div class="nurse-history-page">
        <section class="nurse-history-hero">
            <div class="nurse-history-top">
                <a class="nurse-history-back" href="index.php?route=dashboard" aria-label="Kembali ke dashboard"><?php echo nurse_history_icon('back'); ?></a>
                <div class="nurse-history-title">
                    <strong>Riwayat Kehadiran</strong>
                    <span>Logs &amp; Analytics</span>
                </div>
            </div>
        </section>

        <form method="get" action="index.php" class="nurse-history-filter">
            <input type="hidden" name="route" value="attendance-log">
            <div class="nurse-history-filter-head">Filter Periode</div>
            <div class="nurse-history-filter-grid">
                <label class="nurse-history-field">
                    <span>Dari</span>
                    <input type="date" name="start_date" value="<?php echo e($startDate); ?>">
                </label>
                <label class="nurse-history-field">
                    <span>Sampai</span>
                    <input type="date" name="end_date" value="<?php echo e($endDate); ?>">
                </label>
            </div>
            <div class="nurse-history-actions">
                <a class="nurse-history-btn" href="index.php?route=attendance-log">Reset Filter</a>
                <button class="nurse-history-btn primary" type="submit">Terapkan</button>
            </div>
        </form>

        <section class="nurse-history-stats">
            <div class="nurse-history-stat">
                <span>Total</span>
                <strong><?php echo e($totalHari); ?></strong>
            </div>
            <div class="nurse-history-stat success">
                <span>Hadir</span>
                <strong><?php echo e($hadirCount); ?></strong>
            </div>
            <div class="nurse-history-stat danger">
                <span>Telat</span>
                <strong><?php echo e($lateCount); ?></strong>
            </div>
        </section>

        <?php if (!empty($recordCards)): ?>
            <section class="nurse-history-list">
                <?php foreach ($recordCards as $card): ?>
                    <article class="nurse-history-card">
                        <div class="nurse-history-card-head">
                            <div>
                                <strong><?php echo e($card['tanggal'] !== '' ? date('d/m/Y', strtotime($card['tanggal'])) : '-'); ?></strong>
                                <small><?php echo e($card['shift']); ?></small>
                            </div>
                            <div>
                                <?php
                                $tone = 'success';
                                if ($card['telat'] > 0 || $card['pulang_cepat'] > 0) {
                                    $tone = 'warn';
                                }
                                if (in_array(strtolower($card['status']), ['alpha', 'mangkir'], true)) {
                                    $tone = 'danger';
                                }
                                echo nurse_history_badge($card['status'], $tone);
                                ?>
                            </div>
                        </div>
                        <div class="nurse-history-times">
                            <div class="nurse-history-timebox">
                                <span>Jam Masuk</span>
                                <strong><?php echo e($card['masuk']); ?></strong>
                            </div>
                            <div class="nurse-history-timebox">
                                <span>Jam Pulang</span>
                                <strong><?php echo e($card['pulang']); ?></strong>
                            </div>
                        </div>
                        <?php if ($card['telat'] > 0 || $card['pulang_cepat'] > 0): ?>
                            <div class="nurse-history-note">
                                <?php if ($card['telat'] > 0): ?>
                                    <?php echo nurse_history_badge('Telat ' . $card['telat'] . ' Menit', 'warn'); ?>
                                <?php endif; ?>
                                <?php if ($card['pulang_cepat'] > 0): ?>
                                    <?php echo nurse_history_badge('Pulang Cepat ' . $card['pulang_cepat'] . ' Menit', 'danger'); ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php else: ?>
            <section class="nurse-history-empty">
                <div class="nurse-history-empty-icon"><?php echo nurse_history_icon('history'); ?></div>
                <strong>Tidak Ada Data</strong>
                <span>Belum ada catatan kehadiran untuk periode ini.</span>
                <a href="index.php?route=attendance-log">Lihat Semua</a>
            </section>
        <?php endif; ?>
    </div>
    <nav class="nurse-bottom-nav" aria-label="Navigasi riwayat perawat">
        <a class="nurse-bottom-link" href="index.php?route=dashboard"><span class="nurse-bottom-icon"><?php echo nurse_history_icon('home'); ?></span><span>Home</span></a>
        <a class="nurse-bottom-link active" href="index.php?route=attendance-log"><span class="nurse-bottom-icon"><?php echo nurse_history_icon('history'); ?></span><span>History</span></a>
        <a class="nurse-bottom-link center" href="index.php?route=attendance/in" aria-label="Absen cepat"><span class="nurse-bottom-icon"><?php echo nurse_history_icon('fingerprint'); ?></span><span>Absen</span></a>
        <a class="nurse-bottom-link" href="index.php?route=trip-data"><span class="nurse-bottom-icon"><?php echo nurse_history_icon('star'); ?></span><span>Dinas</span></a>
        <a class="nurse-bottom-link" href="index.php?route=profile"><span class="nurse-bottom-icon"><?php echo nurse_history_icon('profile'); ?></span><span>Profile</span></a>
    </nav>
    <?php
    return;
}
?>
<?php
$entries = $entries ?? [];
$locations = $locations ?? [];
$search = trim((string) ($search ?? ''));
$locationId = (int) ($locationId ?? 0);
$startDate = trim((string) ($startDate ?? ''));
$endDate = trim((string) ($endDate ?? ''));
$selectedDate = trim((string) ($selectedDate ?? ''));

if (!function_exists('mep_hist_date')) {
    function mep_hist_date($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '-';
        }

        $timestamp = strtotime($value);
        return $timestamp ? date('j/n/Y', $timestamp) : $value;
    }
}

if (!function_exists('mep_hist_initials')) {
    function mep_hist_initials($name)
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

if (!function_exists('mep_hist_location')) {
    function mep_hist_location($value, $fallback = '-')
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

if (!function_exists('mep_hist_asset')) {
    function mep_hist_asset($path)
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
foreach ($entries as $row) {
    $employeeName = trim((string) ($row['employee_name'] ?? 'Pegawai')) ?: 'Pegawai';
    $baseLocation = trim((string) ($row['default_location_name'] ?? '')) ?: '-';
    $displayLocation = mep_hist_location($row['lock_location'] ?? '', $baseLocation);
    $dateLabel = mep_hist_date($row['tanggal'] ?? '');

    if (trim((string) ($row['jam_absen'] ?? '')) !== '') {
        $events[] = [
            'name' => $employeeName,
            'initials' => mep_hist_initials($employeeName),
            'location' => $displayLocation,
            'type' => 'Masuk',
            'type_tone' => 'success',
            'date' => $dateLabel,
            'time' => substr((string) $row['jam_absen'], 0, 5),
            'photo' => mep_hist_asset($row['foto_jam_absen'] ?? ''),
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
            'initials' => mep_hist_initials($employeeName),
            'location' => $displayLocation,
            'type' => 'Pulang',
            'type_tone' => 'danger',
            'date' => $dateLabel,
            'time' => substr((string) $row['jam_pulang'], 0, 5),
            'photo' => mep_hist_asset($row['foto_jam_pulang'] ?? ($row['foto_jam_absen'] ?? '')),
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

$exportUrl = 'index.php?' . http_build_query(array_filter([
    'route' => 'attendance-log',
    'search' => $search,
    'location_id' => $locationId,
    'tanggal' => $selectedDate,
    'start_date' => $selectedDate === '' ? $startDate : '',
    'end_date' => $selectedDate === '' ? $endDate : '',
    'export' => 'csv',
], function ($value, $key) {
    if ($key === 'location_id') {
        return (int) $value > 0;
    }
    return $value !== '' && $value !== null;
}, ARRAY_FILTER_USE_BOTH));
?>

<div class="mep-log-page attendance-log-target-page">
    <div class="mep-log-header attendance-log-target-header">
        <div>
            <h1>Log Absensi</h1>
            <p>Real-time monitoring of employee check-ins and check-outs.</p>
        </div>
        <a class="mep-export-button" href="<?php echo e($exportUrl); ?>">Export Excel</a>
    </div>

    <section class="mep-log-shell attendance-log-target-shell">
        <form method="get" action="index.php" class="mep-filter-grid attendance-log-filter-grid">
            <input type="hidden" name="route" value="attendance-log">
            <label class="mep-filter-field">
                <span>Cari Nama</span>
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama...">
            </label>
            <label class="mep-filter-field mep-filter-select">
                <span>Lokasi</span>
                <select name="location_id">
                    <option value="0">Semua Lokasi</option>
                    <?php foreach ($locations as $location): ?>
                        <option value="<?php echo e($location['id']); ?>" <?php echo $locationId === (int) $location['id'] ? 'selected' : ''; ?>><?php echo e($location['nama_lokasi']); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="mep-filter-field">
                <span>Tanggal</span>
                <input type="date" name="tanggal" value="<?php echo e($selectedDate); ?>">
            </label>
            <?php if ($selectedDate === ''): ?>
                <input type="hidden" name="start_date" value="<?php echo e($startDate); ?>">
                <input type="hidden" name="end_date" value="<?php echo e($endDate); ?>">
            <?php endif; ?>
            <button class="mep-filter-button" type="submit">Filter Data</button>
        </form>

        <div class="mep-table-wrap">
            <table class="mep-log-table attendance-log-target-table">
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
