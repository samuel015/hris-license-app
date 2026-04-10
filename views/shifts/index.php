<?php
$rows = $rows ?? [];
$todayMappings = $todayMappings ?? [];
$stats = $stats ?? [
    'total_shift' => count($rows),
    'mapped_today' => count($todayMappings),
    'shift_used' => 0,
    'total_mapping' => 0,
];
$modalMode = $modalMode ?? '';
$modalRow = $modalRow ?? null;
$isEditModal = $modalMode === 'edit' && !empty($modalRow['id']);
$autoOpenModal = in_array($modalMode, ['add', 'edit'], true);
$modalTitle = $isEditModal ? 'Edit Shift' : 'Tambah Shift';
$modalSubmit = $isEditModal ? 'Simpan Shift' : 'Tambah Shift';
?>
<div class="pegawai-exact-page">
    <div class="pegawai-hero-row">
        <div class="pegawai-hero-copy">
            <h1>Shift</h1>
            <p>Kelola master shift dan mapping pegawai harian</p>
        </div>
        <div class="pegawai-top-actions">
            <a class="pegawai-action-btn" href="index.php?route=shifts/mapping-export&tanggal_mulai=<?php echo e(date('Y-m-d')); ?>&tanggal_akhir=<?php echo e(date('Y-m-d')); ?>">
                <span class="pegawai-action-icon success">
                    <svg viewBox="0 0 24 24"><path d="M12 4v10"></path><path d="m8 10 4 4 4-4"></path><path d="M5 20h14"></path></svg>
                </span>
                <span>Export Mapping Excel</span>
            </a>
            <form method="post" action="index.php?route=shifts/mapping-import" enctype="multipart/form-data" class="pegawai-import-form">
                <label class="pegawai-action-btn">
                    <input type="file" name="mapping_import" hidden accept=".xlsx" onchange="this.form.submit()">
                    <span class="pegawai-action-icon warning">
                        <svg viewBox="0 0 24 24"><path d="M12 20V10"></path><path d="m16 14-4-4-4 4"></path><path d="M5 4h14"></path></svg>
                    </span>
                    <span>Import Mapping</span>
                </label>
            </form>
            <a class="pegawai-action-btn" href="index.php?route=shifts/mapping-template">
                <span class="pegawai-action-icon purple">
                    <svg viewBox="0 0 24 24"><path d="M8 4h8l4 4v12H8z"></path><path d="M16 4v4h4"></path><path d="M10 13h8"></path><path d="M10 17h6"></path></svg>
                </span>
                <span>Template Excel</span>
            </a>
            <a class="pegawai-action-btn" href="index.php?route=shifts/mapping-form<?php echo !empty($rows[0]['id']) ? '&shift_id=' . e($rows[0]['id']) : ''; ?>">
                <span class="pegawai-action-icon primary">
                    <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path><path d="M7 7h.01"></path></svg>
                </span>
                <span>Mapping Shift</span>
            </a>
        </div>
    </div>

    <div class="pegawai-kpi-grid">
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon purple"><?php echo nav_icon('shift'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Total Shift</span>
                <strong><?php echo e((string) ($stats['total_shift'] ?? 0)); ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon green"><?php echo nav_icon('employees'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Mapped Hari Ini</span>
                <strong><?php echo e((string) ($stats['mapped_today'] ?? 0)); ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon orange"><?php echo nav_icon('attendance'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Shift Terpakai</span>
                <strong><?php echo e((string) ($stats['shift_used'] ?? 0)); ?></strong>
            </div>
        </div>
        <div class="pegawai-kpi-card">
            <div class="pegawai-kpi-icon pink"><?php echo nav_icon('report'); ?></div>
            <div class="pegawai-kpi-meta">
                <span>Total Mapping</span>
                <strong><?php echo e((string) ($stats['total_mapping'] ?? 0)); ?></strong>
            </div>
        </div>
    </div>

    <div class="pegawai-table-card">
        <div class="pegawai-table-toolbar">
            <div class="pegawai-search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="text" id="shiftSearchInput" placeholder="Cari nama shift atau jam kerja...">
            </div>
            <div class="pegawai-toolbar-right">
                <button class="pegawai-icon-btn" type="button" id="shiftRefreshBtn" aria-label="Refresh">
                    <svg viewBox="0 0 24 24"><path d="M20 11a8 8 0 1 0 2 5.2"></path><path d="M20 4v7h-7"></path></svg>
                </button>
                <div class="pegawai-counter" id="shiftCounter">Menampilkan <?php echo e((string) count($rows)); ?> dari <?php echo e((string) count($rows)); ?> shift</div>
            </div>
        </div>

        <div class="pegawai-table-wrap">
            <table class="pegawai-exact-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Shift</th>
                        <th>Jam Kerja</th>
                        <th>Istirahat</th>
                        <th>Total Mapping</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="shiftTableBody">
                <?php foreach ($rows as $index => $row): ?>
                    <?php $liveText = strtolower(implode(' ', [$row['nama_shift'] ?? '', $row['jam_masuk'] ?? '', $row['jam_keluar'] ?? '', $row['jam_mulai_istirahat'] ?? '', $row['jam_selesai_istirahat'] ?? ''])); ?>
                    <tr data-shift-row="<?php echo e($liveText); ?>">
                        <td class="pegawai-col-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                        <td>
                            <div class="pegawai-person-cell">
                                <div class="pegawai-avatar" style="background:#ede9ff;color:#5d57ff;">S</div>
                                <div class="pegawai-person-meta">
                                    <strong><?php echo e($row['nama_shift']); ?></strong>
                                    <span>ID #<?php echo e($row['id']); ?></span>
                                </div>
                            </div>
                        </td>
                        <td><?php echo e($row['jam_masuk']); ?> - <?php echo e($row['jam_keluar']); ?></td>
                        <td><?php echo e($row['jam_mulai_istirahat'] ?: '-'); ?> - <?php echo e($row['jam_selesai_istirahat'] ?: '-'); ?></td>
                        <td><span class="pegawai-badge role"><?php echo e((string) ($row['total_mapping'] ?? 0)); ?> pegawai</span></td>
                        <td>
                            <div class="data-actions">
                                <a class="btn btn-outline btn-small" href="index.php?route=shifts/mapping-form&shift_id=<?php echo e($row['id']); ?>">Mapping</a>
                                <button
                                    class="btn btn-outline btn-small"
                                    type="button"
                                    data-shift-open="edit"
                                    data-id="<?php echo e((string) ($row['id'] ?? '')); ?>"
                                    data-name="<?php echo e((string) ($row['nama_shift'] ?? '')); ?>"
                                    data-jam-masuk="<?php echo e((string) ($row['jam_masuk'] ?? '')); ?>"
                                    data-jam-keluar="<?php echo e((string) ($row['jam_keluar'] ?? '')); ?>"
                                    data-break-start="<?php echo e((string) ($row['jam_mulai_istirahat'] ?? '')); ?>"
                                    data-break-end="<?php echo e((string) ($row['jam_selesai_istirahat'] ?? '')); ?>"
                                >Edit</button>
                                <form method="post" class="inline" action="index.php?route=shifts/delete" onsubmit="return confirm('Hapus shift ini?')">
                                    <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                                    <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?>
                    <tr class="pegawai-empty-row"><td colspan="6">Belum ada data shift.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="pegawai-table-card">
        <div class="pegawai-table-toolbar">
            <div class="pegawai-hero-copy" style="display:grid;gap:4px;">
                <h1 style="font-size:32px;">Mapping Hari Ini</h1>
                <p>Pegawai yang sudah dijadwalkan pada <?php echo e(date('d M Y')); ?></p>
            </div>
            <div class="pegawai-counter">Total <?php echo e((string) count($todayMappings)); ?> mapping</div>
        </div>
        <div class="pegawai-table-wrap">
            <table class="pegawai-exact-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pegawai</th>
                        <th>Shift</th>
                        <th>Jam Kerja</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($todayMappings as $index => $item): ?>
                    <tr>
                        <td class="pegawai-col-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                        <td>
                            <div class="pegawai-person-cell">
                                <div class="pegawai-avatar" style="background:#fce7f3;color:#db2777;"><?php echo e(strtoupper(substr((string) ($item['name'] ?? 'P'), 0, 1))); ?></div>
                                <div class="pegawai-person-meta">
                                    <strong><?php echo e($item['name'] ?? '-'); ?></strong>
                                    <span>@<?php echo e($item['username'] ?? 'pegawai'); ?></span>
                                </div>
                            </div>
                        </td>
                        <td><span class="pegawai-badge dash"><?php echo e($item['nama_shift'] ?? '-'); ?></span></td>
                        <td><?php echo e($item['jam_masuk'] ?? '-'); ?> - <?php echo e($item['jam_keluar'] ?? '-'); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$todayMappings): ?>
                    <tr class="pegawai-empty-row"><td colspan="4">Belum ada mapping shift hari ini.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="shift-modal<?php echo $autoOpenModal ? ' open' : ''; ?>" id="shiftModal" aria-hidden="<?php echo $autoOpenModal ? 'false' : 'true'; ?>">
    <div class="shift-modal-backdrop" data-shift-close></div>
    <div class="shift-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="shiftModalTitle">
        <div class="shift-modal-header">
            <div class="shift-modal-title-wrap">
                <span class="shift-modal-badge">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 1.5"></path></svg>
                </span>
                <div>
                    <h3 id="shiftModalTitle"><?php echo e($modalTitle); ?></h3>
                    <p id="shiftModalSubtitle"><?php echo $isEditModal ? 'Perbarui detail shift kerja.' : 'Shift baru'; ?></p>
                </div>
            </div>
            <button type="button" class="shift-modal-close" data-shift-close aria-label="Tutup popup shift">
                <svg viewBox="0 0 24 24"><path d="m6 6 12 12"></path><path d="m18 6-12 12"></path></svg>
            </button>
        </div>

        <form method="post" action="index.php?route=shifts/save" class="shift-modal-form" id="shiftForm">
            <input type="hidden" name="id" id="shiftFormId" value="<?php echo e((string) old('id', $modalRow['id'] ?? '')); ?>">

            <div class="shift-modal-field shift-modal-field-full">
                <label for="shiftFormName">Nama Shift</label>
                <input type="text" name="nama_shift" id="shiftFormName" value="<?php echo e((string) old('nama_shift', $modalRow['nama_shift'] ?? '')); ?>" placeholder="contoh: Pagi, Siang, Malam..." required>
            </div>

            <div class="shift-modal-time-grid">
                <div class="shift-modal-field">
                    <label for="shiftFormStart">Jam Masuk *</label>
                    <div class="shift-time-shell">
                        <span class="shift-time-icon">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 1.5"></path></svg>
                        </span>
                        <input type="time" name="jam_masuk" id="shiftFormStart" value="<?php echo e((string) old('jam_masuk', $modalRow['jam_masuk'] ?? '')); ?>" required>
                    </div>
                </div>
                <div class="shift-modal-field">
                    <label for="shiftFormEnd">Jam Keluar *</label>
                    <div class="shift-time-shell">
                        <span class="shift-time-icon">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 1.5"></path></svg>
                        </span>
                        <input type="time" name="jam_keluar" id="shiftFormEnd" value="<?php echo e((string) old('jam_keluar', $modalRow['jam_keluar'] ?? '')); ?>" required>
                    </div>
                </div>
            </div>

            <div class="shift-modal-section-label">Istirahat <span>(opsional)</span></div>

            <div class="shift-modal-time-grid">
                <div class="shift-modal-field">
                    <label for="shiftFormBreakStart">Mulai Istirahat</label>
                    <div class="shift-time-shell">
                        <span class="shift-time-icon">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 1.5"></path></svg>
                        </span>
                        <input type="time" name="jam_mulai_istirahat" id="shiftFormBreakStart" value="<?php echo e((string) old('jam_mulai_istirahat', $modalRow['jam_mulai_istirahat'] ?? '')); ?>">
                    </div>
                </div>
                <div class="shift-modal-field">
                    <label for="shiftFormBreakEnd">Selesai Istirahat</label>
                    <div class="shift-time-shell">
                        <span class="shift-time-icon">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.5 1.5"></path></svg>
                        </span>
                        <input type="time" name="jam_selesai_istirahat" id="shiftFormBreakEnd" value="<?php echo e((string) old('jam_selesai_istirahat', $modalRow['jam_selesai_istirahat'] ?? '')); ?>">
                    </div>
                </div>
            </div>

            <div class="shift-modal-actions">
                <button type="button" class="shift-modal-btn light" data-shift-close>Batal</button>
                <button type="submit" class="shift-modal-btn primary" id="shiftSubmitBtn">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7h10l1 12H6L7 7Z"></path><path d="M9 7V5a3 3 0 0 1 6 0v2"></path></svg>
                    <span><?php echo e($modalSubmit); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var input = document.getElementById('shiftSearchInput');
    var body = document.getElementById('shiftTableBody');
    var rows = body ? Array.prototype.slice.call(body.querySelectorAll('tr[data-shift-row]')) : [];
    var counter = document.getElementById('shiftCounter');
    var refreshBtn = document.getElementById('shiftRefreshBtn');
    var total = rows.length;

    var modal = document.getElementById('shiftModal');
    var openBtns = document.querySelectorAll('[data-shift-open]');
    var closeBtns = document.querySelectorAll('[data-shift-close]');
    var form = document.getElementById('shiftForm');
    var formId = document.getElementById('shiftFormId');
    var formName = document.getElementById('shiftFormName');
    var formStart = document.getElementById('shiftFormStart');
    var formEnd = document.getElementById('shiftFormEnd');
    var formBreakStart = document.getElementById('shiftFormBreakStart');
    var formBreakEnd = document.getElementById('shiftFormBreakEnd');
    var title = document.getElementById('shiftModalTitle');
    var subtitle = document.getElementById('shiftModalSubtitle');
    var submitBtn = document.getElementById('shiftSubmitBtn');
    var submitText = submitBtn ? submitBtn.querySelector('span') : null;

    function updateCounter(visible) {
        if (!counter) return;
        counter.textContent = 'Menampilkan ' + visible + ' dari ' + total + ' shift';
    }

    function applyFilter() {
        if (!input) return;
        var query = (input.value || '').trim().toLowerCase();
        var visible = 0;
        rows.forEach(function (row) {
            var match = !query || (row.getAttribute('data-shift-row') || '').indexOf(query) !== -1;
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        updateCounter(visible);
    }

    function setBodyLock(active) {
        document.body.classList.toggle('shift-modal-open', !!active);
    }

    function fillForm(payload) {
        payload = payload || {};
        if (formId) formId.value = payload.id || '';
        if (formName) formName.value = payload.name || '';
        if (formStart) formStart.value = payload.jamMasuk || '';
        if (formEnd) formEnd.value = payload.jamKeluar || '';
        if (formBreakStart) formBreakStart.value = payload.breakStart || '';
        if (formBreakEnd) formBreakEnd.value = payload.breakEnd || '';
        if (title) title.textContent = payload.id ? 'Edit Shift' : 'Tambah Shift';
        if (subtitle) subtitle.textContent = payload.id ? 'Perbarui detail shift kerja.' : 'Shift baru';
        if (submitText) submitText.textContent = payload.id ? 'Simpan Shift' : 'Tambah Shift';
    }

    function openModal(payload) {
        if (!modal) return;
        if (payload) fillForm(payload);
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        setBodyLock(true);
        setTimeout(function () {
            if (formName) formName.focus();
        }, 40);
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        setBodyLock(false);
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
                window.location.href = 'index.php?route=shifts';
            }
        });
    }

    openBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var mode = btn.getAttribute('data-shift-open') || 'add';
            if (mode === 'edit') {
                openModal({
                    id: btn.getAttribute('data-id') || '',
                    name: btn.getAttribute('data-name') || '',
                    jamMasuk: btn.getAttribute('data-jam-masuk') || '',
                    jamKeluar: btn.getAttribute('data-jam-keluar') || '',
                    breakStart: btn.getAttribute('data-break-start') || '',
                    breakEnd: btn.getAttribute('data-break-end') || ''
                });
                return;
            }

            if (form) form.reset();
            fillForm({});
            openModal();
        });
    });

    closeBtns.forEach(function (btn) {
        btn.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeModal();
    });

    if (modal && modal.classList.contains('open')) {
        setBodyLock(true);
    }
})();
</script>
