<?php
$rows = $rows ?? [];
$stats = $stats ?? ['total' => count($rows), 'active' => 0, 'leave' => 0, 'new_this_month' => 0, 'face_verified' => 0, 'face_pending' => 0];
$canManageEmployees = Auth::canAccessRoute('employees/form', 'GET');
$canDeleteEmployees = Auth::canAccessRoute('employees/delete', 'POST') || Auth::canAccessRoute('employees/delete', 'GET');
$avatarPalettes = [
    ['bg' => '#ec4899', 'fg' => '#ffffff'],
    ['bg' => '#ff2d55', 'fg' => '#ffffff'],
    ['bg' => '#10b981', 'fg' => '#ffffff'],
    ['bg' => '#8b5cf6', 'fg' => '#ffffff'],
    ['bg' => '#f59e0b', 'fg' => '#ffffff'],
    ['bg' => '#3b82f6', 'fg' => '#ffffff'],
];
function pegawai_avatar_palette($seed, $palettes)
{
    $index = abs(crc32((string) $seed)) % count($palettes);
    return $palettes[$index];
}
function pegawai_format_date($value)
{
    if (!$value || $value === '0000-00-00') {
        return '-';
    }
    $ts = strtotime((string) $value);
    if (!$ts) {
        return '-';
    }
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('d', $ts) . ' ' . $months[(int) date('n', $ts) - 1] . ' ' . date('Y', $ts);
}
?>
<div class="pegawai-exact-page">
    <div class="pegawai-hero-row">
        <div class="pegawai-hero-copy">
            <h1>Pegawai</h1>
            <p>Kelola dan pantau seluruh pegawai</p>
        </div>
        <div class="pegawai-top-actions">
            <a class="pegawai-action-btn" href="index.php?route=employees/export">
                <span class="pegawai-action-icon success">
                    <svg viewBox="0 0 24 24"><path d="M12 4v10"></path><path d="m8 10 4 4 4-4"></path><path d="M5 20h14"></path></svg>
                </span>
                <span>Export Excel</span>
            </a>
            <form method="post" action="index.php?route=employees/import" enctype="multipart/form-data" class="pegawai-import-form">
            <label class="pegawai-action-btn">
                <input type="file" name="employee_import" hidden accept=".csv" onchange="this.form.submit()">
                <span class="pegawai-action-icon warning">
                    <svg viewBox="0 0 24 24"><path d="M12 20V10"></path><path d="m16 14-4-4-4 4"></path><path d="M5 4h14"></path></svg>
                </span>
                <span>Import</span>
            </label>
            </form>
            <a class="pegawai-action-btn" href="index.php?route=shifts">
                <span class="pegawai-action-icon primary">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 2"></path></svg>
                </span>
                <span>Shift</span>
            </a>
            <?php if ($canManageEmployees): ?>
            <a class="pegawai-add-btn" href="index.php?route=employees/form">
                <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                <span>Tambah Pegawai</span>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="pegawai-kpi-grid">
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon purple"><?php echo nav_icon('employees'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Total Pegawai</span>
                <strong><?php echo e((string) $stats['total']); ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon green"><?php echo nav_icon('profile'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Aktif</span>
                <strong><?php echo e((string) $stats['active']); ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon orange"><?php echo nav_icon('shift'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Cuti</span>
                <strong><?php echo ($stats['leave'] ?? 0) > 0 ? e((string) $stats['leave']) : '-'; ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon pink"><?php echo nav_icon('report'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Baru Bulan Ini</span>
                <strong><?php echo ($stats['new_this_month'] ?? 0) > 0 ? e((string) $stats['new_this_month']) : '-'; ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon primary"><?php echo nav_icon('attendance'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Wajah Terverifikasi</span>
                <strong><?php echo e((string) ($stats['face_verified'] ?? 0)); ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon orange"><?php echo nav_icon('document'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Belum Verifikasi</span>
                <strong><?php echo e((string) ($stats['face_pending'] ?? 0)); ?></strong>
            </div>
        </div>
    </div>

    <div class="pegawai-table-card">
        <div class="pegawai-table-toolbar">
            <div class="pegawai-search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="text" id="pegawaiSearchInput" placeholder="Cari nama, username, email..." value="<?php echo e($search); ?>">
            </div>
            <div class="pegawai-toolbar-right">
                <button class="pegawai-icon-btn" type="button" id="pegawaiRefreshBtn" aria-label="Refresh">
                    <svg viewBox="0 0 24 24"><path d="M20 11a8 8 0 1 0 2 5.2"></path><path d="M20 4v7h-7"></path></svg>
                </button>
                <button class="pegawai-filter-btn" type="button" id="pegawaiFilterBtn">
                    <svg viewBox="0 0 24 24"><path d="M4 6h16"></path><path d="M7 12h10"></path><path d="M10 18h4"></path></svg>
                    <span>Filter</span>
                </button>
                <div class="pegawai-counter" id="pegawaiCounter">Menampilkan <?php echo e((string) count($rows)); ?> dari <?php echo e((string) count($rows)); ?> pegawai</div>
            </div>
        </div>

        <div class="pegawai-table-wrap">
            <table class="pegawai-exact-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pegawai</th>
                        <th>Lokasi</th>
                        <th>Jabatan</th>
                        <th>Role</th>
                        <th>Dashboard</th>
                        <th>Masa Berlaku</th>
                        <?php if ($canManageEmployees || $canDeleteEmployees): ?><th>Action</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody id="pegawaiTableBody">
                <?php foreach ($rows as $index => $row): ?>
                    <?php
                        $palette = pegawai_avatar_palette(($row['id'] ?? 0) . '-' . ($row['name'] ?? ''), $avatarPalettes);
                        $pegawaiName = trim((string) ($row['name'] ?? '-')) ?: '-';
                        $pegawaiHandle = trim((string) ($row['username'] ?? ''));
                        $lokasi = trim((string) ($row['lokasi_name'] ?? '')) ?: '-';
                        $jabatan = trim((string) ($row['jabatan_name'] ?? '')) ?: (trim((string) ($row['division_name'] ?? '')) ?: '-');
                        $roleLabel = trim((string) ($row['role_name'] ?? '')) ?: 'Tanpa Role';
                        $dashboardLabel = strtolower((string) ($row['is_admin'] ?? 'user')) === 'superadmin' ? 'Admin' : 'User';
                        $masaBerlaku = pegawai_format_date($row['masa_berlaku'] ?? null);
                        $faceVerified = trim((string) ($row['foto_face_recognition'] ?? '')) !== '';
                        $liveText = implode(' ', [$pegawaiName, $pegawaiHandle, $row['email'] ?? '', $lokasi, $jabatan, $roleLabel, $dashboardLabel, $masaBerlaku, $faceVerified ? 'verified' : 'pending']);
                    ?>
                    <tr data-pegawai-row="<?php echo e(strtolower($liveText)); ?>" <?php if ($canManageEmployees): ?>data-edit-url="index.php?route=employees/form&id=<?php echo e($row['id']); ?>"<?php endif; ?>>
                        <td class="pegawai-col-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                        <td>
                            <div class="pegawai-person-cell">
                                <div class="pegawai-avatar" style="background:<?php echo e($palette['bg']); ?>;color:<?php echo e($palette['fg']); ?>;">
                                    <?php echo e(strtoupper(substr($pegawaiName, 0, 1))); ?>
                                </div>
                                <div class="pegawai-person-meta">
                                    <strong><?php echo e($pegawaiName); ?></strong>
                                    <span>@<?php echo e($pegawaiHandle ?: 'username'); ?></span>
                                    <small class="pegawai-face-status <?php echo $faceVerified ? 'verified' : 'pending'; ?>"><?php echo $faceVerified ? 'Wajah Verified' : 'Wajah Pending'; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="pegawai-text-with-icon">
                                <svg viewBox="0 0 24 24"><path d="M12 20s6-5.33 6-10a6 6 0 1 0-12 0c0 4.67 6 10 6 10Z"></path><circle cx="12" cy="10" r="2"></circle></svg>
                                <span><?php echo e($lokasi); ?></span>
                            </div>
                        </td>
                        <td><?php echo e($jabatan); ?></td>
                        <td><span class="pegawai-badge role"><?php echo e($roleLabel); ?></span></td>
                        <td><span class="pegawai-badge dash"><?php echo e($dashboardLabel); ?></span></td>
                        <td><?php echo e($masaBerlaku); ?></td>
                        <?php if ($canManageEmployees || $canDeleteEmployees): ?>
                        <td>
                            <div class="pegawai-action-cell">
                                <?php if ($canManageEmployees): ?>
                                    <a class="pegawai-table-action edit" href="index.php?route=employees/form&id=<?php echo e($row['id']); ?>">
                                        <svg viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16v4Z"></path><path d="m13 7 4 4"></path></svg>
                                        <span>Edit</span>
                                    </a>
                                <?php endif; ?>
                                <?php if ($canDeleteEmployees && (int) ($row['id'] ?? 0) !== (int) ($_SESSION['user']['id'] ?? 0)): ?>
                                    <form method="post" action="index.php?route=employees/delete" class="pegawai-delete-form" onsubmit="return confirm('Hapus pegawai ini?');">
                                        <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                                        <button type="submit" class="pegawai-table-action delete">
                                            <svg viewBox="0 0 24 24"><path d="M5 7h14"></path><path d="M9 7V5h6v2"></path><path d="M8 7l1 12h6l1-12"></path></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?>
                    <tr class="pegawai-empty-row"><td colspan="<?php echo ($canManageEmployees || $canDeleteEmployees) ? '8' : '7'; ?>">Belum ada data pegawai.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.pegawai-action-cell{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.pegawai-delete-form{margin:0;}
.pegawai-table-action{display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:12px;border:1px solid #e5e7eb;background:#fff;color:#0f172a;text-decoration:none;font-size:12px;font-weight:700;line-height:1;cursor:pointer;transition:all .2s ease;box-shadow:0 8px 20px rgba(15,23,42,.06);}
.pegawai-table-action svg{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;}
.pegawai-table-action.edit{border-color:#bfdbfe;background:#eff6ff;color:#1d4ed8;}
.pegawai-table-action.delete{border-color:#fecaca;background:#fff1f2;color:#dc2626;}
.pegawai-table-action:hover{transform:translateY(-1px);box-shadow:0 10px 24px rgba(15,23,42,.12);}
.pegawai-face-status{display:inline-flex;align-items:center;width:max-content;margin-top:6px;padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;}
.pegawai-face-status.verified{background:#ecfdf3;color:#15803d;border:1px solid #bbf7d0;}
.pegawai-face-status.pending{background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;}
</style>

<script>
(function () {
    var input = document.getElementById('pegawaiSearchInput');
    var body = document.getElementById('pegawaiTableBody');
    var rows = body ? Array.prototype.slice.call(body.querySelectorAll('tr[data-pegawai-row]')) : [];
    var counter = document.getElementById('pegawaiCounter');
    var refreshBtn = document.getElementById('pegawaiRefreshBtn');
    var filterBtn = document.getElementById('pegawaiFilterBtn');
    var total = rows.length;

    function updateCounter(visible) {
        if (!counter) return;
        counter.textContent = 'Menampilkan ' + visible + ' dari ' + total + ' pegawai';
    }

    function applyFilter() {
        if (!input) return;
        var query = (input.value || '').trim().toLowerCase();
        var visible = 0;
        rows.forEach(function (row) {
            var match = !query || (row.getAttribute('data-pegawai-row') || '').indexOf(query) !== -1;
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        updateCounter(visible);
    }

    if (input) {
        input.addEventListener('input', applyFilter);
        applyFilter();
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', function () {
            if (input) {
                input.value = '';
                applyFilter();
                input.focus();
            } else {
                window.location.href = 'index.php?route=employees';
            }
        });
    }

    if (filterBtn) {
        filterBtn.addEventListener('click', function () {
            if (input) {
                input.focus();
                input.select();
            }
        });
    }

    rows.forEach(function (row) {
        var editUrl = row.getAttribute('data-edit-url');
        if (!editUrl) return;
        row.style.cursor = 'pointer';
        row.addEventListener('click', function (event) {
            var tag = event.target && event.target.tagName ? event.target.tagName.toLowerCase() : '';
            if (tag === 'a' || tag === 'button' || tag === 'input' || tag === 'label') return;
            window.location.href = editUrl;
        });
    });
})();
</script>
