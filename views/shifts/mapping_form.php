<?php
$row = $row ?? null;
$users = $users ?? [];
$shifts = $shifts ?? [];
$selectedShift = $selectedShift ?? null;
$selectedShiftId = $selectedShiftId ?? (int) ($row['shift_id'] ?? 0);
$tanggalMulai = $tanggalMulai ?? ($row['tanggal'] ?? date('Y-m-d'));
$tanggalAkhir = $tanggalAkhir ?? ($row['tanggal'] ?? date('Y-m-d'));
$existingUserIds = $existingUserIds ?? [];
$previewDate = $previewDate ?? $tanggalMulai;
?>
<?php if ($row): ?>
<div class="card">
    <form method="post" action="index.php?route=shifts/mapping-save">
        <input type="hidden" name="id" value="<?php echo e(isset($row['id']) ? $row['id'] : ''); ?>">
        <div class="form-grid">
            <div><label>Pegawai</label><select name="user_id"><?php foreach ($users as $user): ?><option value="<?php echo e($user['id']); ?>" <?php echo (isset($row['user_id']) && (int) $row['user_id'] === (int) $user['id']) ? 'selected' : ''; ?>><?php echo e($user['name']); ?></option><?php endforeach; ?></select></div>
            <div><label>Shift</label><select name="shift_id"><?php foreach ($shifts as $shift): ?><option value="<?php echo e($shift['id']); ?>" <?php echo (isset($row['shift_id']) && (int) $row['shift_id'] === (int) $shift['id']) ? 'selected' : ''; ?>><?php echo e($shift['nama_shift']); ?></option><?php endforeach; ?></select></div>
            <div><label>Tanggal</label><input type="date" name="tanggal" value="<?php echo e(isset($row['tanggal']) ? $row['tanggal'] : date('Y-m-d')); ?>"></div>
            <div><label>Status Awal</label><select name="status_absen"><option value="belum_absen">belum_absen</option><option value="hadir" <?php echo (isset($row['status_absen']) && $row['status_absen'] === 'hadir') ? 'selected' : ''; ?>>hadir</option><option value="izin" <?php echo (isset($row['status_absen']) && $row['status_absen'] === 'izin') ? 'selected' : ''; ?>>izin</option><option value="mangkir" <?php echo (isset($row['status_absen']) && $row['status_absen'] === 'mangkir') ? 'selected' : ''; ?>>mangkir</option></select></div>
        </div>
        <div class="actions" style="margin-top:18px"><button class="btn" type="submit">Simpan Mapping</button><a class="btn btn-outline" href="index.php?route=shifts">Kembali</a></div>
    </form>
</div>
<?php else: ?>
<div class="shift-mapping-page">
    <form method="post" action="index.php?route=shifts/mapping-save" class="shift-mapping-shell">
        <div class="shift-mapping-header">
            <div class="shift-mapping-titlewrap">
                <div class="shift-mapping-icon"><?php echo nav_icon('employees'); ?></div>
                <div>
                    <h1>Tambah Karyawan</h1>
                    <p id="shiftMappingSummary"><?php echo e($selectedShift['nama_shift'] ?? 'Pilih shift'); ?> • <?php echo e(($selectedShift['jam_masuk'] ?? '--:--') . ' - ' . ($selectedShift['jam_keluar'] ?? '--:--')); ?></p>
                </div>
            </div>
            <a class="pegawai-action-btn" style="margin-left:auto;margin-right:12px;" href="index.php?route=shifts/mapping-export&tanggal_mulai=<?php echo e($tanggalMulai); ?>&tanggal_akhir=<?php echo e($tanggalAkhir); ?>&shift_id=<?php echo e((string) $selectedShiftId); ?>">
                <span class="pegawai-action-icon success">
                    <svg viewBox="0 0 24 24"><path d="M12 4v10"></path><path d="m8 10 4 4 4-4"></path><path d="M5 20h14"></path></svg>
                </span>
                <span>Export Excel</span>
            </a>
            <form method="post" action="index.php?route=shifts/mapping-import" enctype="multipart/form-data" class="pegawai-import-form" style="margin-right:12px;">
                <label class="pegawai-action-btn">
                    <input type="file" name="mapping_import" hidden accept=".xlsx" onchange="this.form.submit()">
                    <span class="pegawai-action-icon warning">
                        <svg viewBox="0 0 24 24"><path d="M12 20V10"></path><path d="m16 14-4-4-4 4"></path><path d="M5 4h14"></path></svg>
                    </span>
                    <span>Import</span>
                </label>
            </form>
            <a class="pegawai-action-btn" style="margin-right:12px;" href="index.php?route=shifts/mapping-template">
                <span class="pegawai-action-icon primary">
                    <svg viewBox="0 0 24 24"><path d="M8 4h8l4 4v12H8z"></path><path d="M16 4v4h4"></path><path d="M10 13h8"></path><path d="M10 17h6"></path></svg>
                </span>
                <span>Template Excel</span>
            </a>
            <a class="shift-mapping-close" href="index.php?route=shifts">×</a>
        </div>

        <div class="shift-mapping-body">
            <div class="shift-mapping-grid">
                <div>
                    <label>TANGGAL MULAI</label>
                    <input type="date" name="tanggal_mulai" value="<?php echo e($tanggalMulai); ?>" required>
                </div>
                <div>
                    <label>TANGGAL AKHIR</label>
                    <input type="date" name="tanggal_akhir" value="<?php echo e($tanggalAkhir); ?>" required>
                </div>
            </div>

            <div class="shift-mapping-grid" style="margin-top:16px;">
                <div>
                    <label>SHIFT</label>
                    <select name="shift_id" id="mappingShiftSelect" required>
                        <option value="">Pilih shift</option>
                        <?php foreach ($shifts as $shift): ?>
                            <option value="<?php echo e($shift['id']); ?>" data-jam-masuk="<?php echo e($shift['jam_masuk'] ?? ''); ?>" data-jam-keluar="<?php echo e($shift['jam_keluar'] ?? ''); ?>" <?php echo (int) $selectedShiftId === (int) $shift['id'] ? 'selected' : ''; ?>><?php echo e($shift['nama_shift']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>STATUS AWAL</label>
                    <select name="status_absen">
                        <option value="belum_absen">belum_absen</option>
                        <option value="hadir">hadir</option>
                        <option value="izin">izin</option>
                        <option value="mangkir">mangkir</option>
                    </select>
                </div>
            </div>

            <label class="shift-mapping-check">
                <input type="checkbox" name="lock_location" value="1">
                <span>Lock Location</span>
            </label>

            <div class="shift-mapping-search">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="text" id="mappingEmployeeSearch" placeholder="Cari karyawan...">
            </div>

            <div class="shift-mapping-list" id="mappingEmployeeList">
                <?php foreach ($users as $user): ?>
                    <?php
                        $name = trim((string) ($user['name'] ?? '-')) ?: '-';
                        $username = trim((string) ($user['username'] ?? ''));
                        $jabatan = trim((string) ($user['nama_jabatan'] ?? ''));
                        $role = trim((string) ($user['nama_role'] ?? ''));
                        $subtitleParts = array_filter(['@' . ($username ?: 'pegawai'), $jabatan ?: null, $role ?: null]);
                        $subtitle = implode(' · ', $subtitleParts);
                        $isExisting = in_array((int) ($user['id'] ?? 0), array_map('intval', $existingUserIds), true);
                        $searchText = strtolower($name . ' ' . $username . ' ' . $jabatan . ' ' . $role);
                    ?>
                    <label class="shift-mapping-item <?php echo $isExisting ? 'is-disabled' : ''; ?>" data-search="<?php echo e($searchText); ?>">
                        <div class="shift-mapping-user">
                            <div class="shift-mapping-avatar"><?php echo e(strtoupper(substr($name, 0, 1))); ?></div>
                            <div>
                                <strong><?php echo e($name); ?></strong>
                                <span><?php echo e($subtitle ?: '@pegawai'); ?></span>
                            </div>
                        </div>
                        <div class="shift-mapping-side">
                            <?php if ($isExisting): ?>
                                <em>Sudah ada</em>
                                <input type="checkbox" disabled>
                            <?php else: ?>
                                <input class="mapping-user-checkbox" type="checkbox" name="user_ids[]" value="<?php echo e($user['id']); ?>">
                            <?php endif; ?>
                        </div>
                    </label>
                <?php endforeach; ?>
                <?php if (!$users): ?>
                    <div class="shift-mapping-empty">Belum ada data pegawai.</div>
                <?php endif; ?>
            </div>
            <div class="shift-mapping-note">Status “Sudah ada” dihitung berdasarkan mapping tanggal mulai: <?php echo e($previewDate); ?>.</div>
        </div>

        <div class="shift-mapping-footer">
            <a class="shift-mapping-cancel" href="index.php?route=shifts">Batal</a>
            <button class="shift-mapping-submit" type="submit" id="mappingSubmitBtn">Tambah (0)</button>
        </div>
    </form>
</div>

<script>
(function () {
    var search = document.getElementById('mappingEmployeeSearch');
    var items = Array.prototype.slice.call(document.querySelectorAll('.shift-mapping-item[data-search]'));
    var checkboxes = Array.prototype.slice.call(document.querySelectorAll('.mapping-user-checkbox'));
    var submitBtn = document.getElementById('mappingSubmitBtn');
    var shiftSelect = document.getElementById('mappingShiftSelect');
    var summary = document.getElementById('shiftMappingSummary');

    function updateSubmitCount() {
        if (!submitBtn) return;
        var count = checkboxes.filter(function (checkbox) { return checkbox.checked; }).length;
        submitBtn.textContent = 'Tambah (' + count + ')';
        submitBtn.disabled = count === 0;
    }

    function applyFilter() {
        var query = search ? (search.value || '').trim().toLowerCase() : '';
        items.forEach(function (item) {
            var match = !query || (item.getAttribute('data-search') || '').indexOf(query) !== -1;
            item.style.display = match ? '' : 'none';
        });
    }

    function updateShiftSummary() {
        if (!shiftSelect || !summary) return;
        var selected = shiftSelect.options[shiftSelect.selectedIndex];
        if (!selected || !selected.value) {
            summary.textContent = 'Pilih shift terlebih dahulu';
            return;
        }
        var jamMasuk = selected.getAttribute('data-jam-masuk') || '--:--';
        var jamKeluar = selected.getAttribute('data-jam-keluar') || '--:--';
        summary.textContent = selected.textContent + ' • ' + jamMasuk + ' - ' + jamKeluar;
    }

    if (search) {
        search.addEventListener('input', applyFilter);
        applyFilter();
    }
    if (shiftSelect) {
        shiftSelect.addEventListener('change', updateShiftSummary);
        updateShiftSummary();
    }
    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSubmitCount);
    });
    updateSubmitCount();
})();
</script>
<?php endif; ?>
