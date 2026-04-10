<?php
$roles = $roles ?? [];
$totalRoles = count($roles);
$activeGuards = 1;
$systemRoles = $totalRoles;
$editRole = $editRole ?? null;
?>
<div class="role-exact-page">
    <div class="role-exact-hero">
        <div class="role-exact-copy">
            <h1>Role Management</h1>
            <p>Define and manage access levels for your organization.</p>
        </div>
        <a class="role-add-btn" href="index.php?route=roles/form">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
            <span>Tambah Role</span>
        </a>
    </div>

    <div class="role-exact-kpis">
        <div class="role-exact-kpi-card">
            <div class="role-exact-kpi-icon purple"><?php echo nav_icon('role'); ?></div>
            <div class="role-exact-kpi-meta">
                <span>Total Roles</span>
                <strong><?php echo e((string) $totalRoles); ?></strong>
            </div>
        </div>
        <div class="role-exact-kpi-card">
            <div class="role-exact-kpi-icon green">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="8" width="16" height="11" rx="2"></rect><path d="M8 8V6a4 4 0 1 1 8 0v2"></path></svg>
            </div>
            <div class="role-exact-kpi-meta">
                <span>Active Guards</span>
                <strong><?php echo e((string) $activeGuards); ?></strong>
            </div>
        </div>
        <div class="role-exact-kpi-card">
            <div class="role-exact-kpi-icon orange">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-2.7 7.64-7 9-4.3-1.36-7-4.5-7-9V6l7-3Z"></path></svg>
            </div>
            <div class="role-exact-kpi-meta">
                <span>System Roles</span>
                <strong><?php echo e((string) $systemRoles); ?></strong>
            </div>
        </div>
    </div>

    <div class="role-exact-table-card">
        <div class="role-exact-toolbar">
            <div class="role-exact-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="text" id="roleSearchInput" placeholder="Search roles...">
            </div>
            <div class="role-exact-count" id="roleCounter">SHOWING <?php echo e((string) $totalRoles); ?> ROLES</div>
        </div>

        <div class="role-exact-table-wrap">
            <table class="role-exact-table">
                <thead>
                    <tr>
                        <th>NO .</th>
                        <th>NAMA ROLE</th>
                        <th>GUARD</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="roleTableBody">
                    <?php foreach ($roles as $index => $role): ?>
                        <?php
                        $rowText = strtolower(trim(($role['nama_role'] ?? '') . ' ' . ($role['slug'] ?? '') . ' web'));
                        $roleName = trim((string) ($role['nama_role'] ?? '-')) ?: '-';
                        $roleDesc = trim((string) ($role['deskripsi'] ?? ''));
                        ?>
                        <tr data-role-row="<?php echo e($rowText); ?>">
                            <td class="role-exact-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                            <td>
                                <div class="role-exact-name-cell">
                                    <span class="role-exact-name-icon"><?php echo nav_icon('role'); ?></span>
                                    <div class="role-exact-name-meta">
                                        <strong><?php echo e($roleName); ?></strong>
                                    </div>
                                </div>
                            </td>
                            <td><span class="role-exact-guard">WEB</span></td>
                            <td>
                                <div class="role-exact-actions">
                                    <button
                                        class="role-exact-action edit"
                                        type="button"
                                        data-role-edit
                                        data-id="<?php echo e((string) ($role['id'] ?? '')); ?>"
                                        data-name="<?php echo e($roleName); ?>"
                                        data-description="<?php echo e($roleDesc); ?>"
                                        data-status="<?php echo e((string) ($role['status'] ?? 'aktif')); ?>"
                                        aria-label="Edit role <?php echo e($roleName); ?>"
                                    >
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4l10-10-4-4L4 16v4Z"></path><path d="m13.5 6.5 4 4"></path></svg>
                                    </button>
                                    <form method="post" action="index.php?route=pages/delete" onsubmit="return confirm('Hapus role ini?')">
                                        <input type="hidden" name="slug" value="roles">
                                        <input type="hidden" name="id" value="<?php echo e((string) ($role['id'] ?? '')); ?>">
                                        <button class="role-exact-action delete" type="submit" aria-label="Hapus role <?php echo e($roleName); ?>">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14"></path><path d="M9 7V5h6v2"></path><path d="M8 7v12"></path><path d="M16 7v12"></path><path d="M6 19h12"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$roles): ?>
                        <tr>
                            <td colspan="4" class="role-exact-empty">Belum ada role.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="role-exact-footer">
            <div class="role-exact-page-meta">Page 1 of 1</div>
            <div class="role-exact-pagination">
                <button type="button" class="role-exact-page-btn muted" aria-label="Previous page">
                    <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
                </button>
                <button type="button" class="role-exact-page-btn active">1</button>
                <button type="button" class="role-exact-page-btn muted" aria-label="Next page">
                    <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"></path></svg>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="role-modal<?php echo $editRole ? ' open' : ''; ?>" id="roleModal" aria-hidden="<?php echo $editRole ? 'false' : 'true'; ?>">
    <div class="role-modal-backdrop" data-role-close></div>
    <div class="role-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="roleModalTitle">
        <div class="role-modal-header">
            <div>
                <h3 id="roleModalTitle"><?php echo $editRole ? 'Edit Role' : 'Tambah Role'; ?></h3>
                <p>Lengkapi nama role dan deskripsi aksesnya.</p>
            </div>
            <button type="button" class="role-modal-close" data-role-close aria-label="Tutup">
                <svg viewBox="0 0 24 24"><path d="m6 6 12 12"></path><path d="m18 6-12 12"></path></svg>
            </button>
        </div>
        <form method="post" action="index.php?route=pages/save" class="role-modal-form">
            <input type="hidden" name="slug" value="roles">
            <input type="hidden" name="id" id="roleFormId" value="<?php echo e((string) ($editRole['id'] ?? '')); ?>">
            <input type="hidden" name="status" id="roleFormStatus" value="<?php echo e((string) ($editRole['status'] ?? 'aktif')); ?>">

            <div class="role-modal-field">
                <label for="roleFormName">Nama Role</label>
                <input type="text" name="judul" id="roleFormName" value="<?php echo e((string) ($editRole['nama_role'] ?? '')); ?>" placeholder="Masukkan nama role" required>
            </div>

            <div class="role-modal-field">
                <label for="roleFormDescription">Keterangan</label>
                <textarea name="keterangan" id="roleFormDescription" placeholder="Jelaskan fungsi dan akses utama role"><?php echo e((string) ($editRole['deskripsi'] ?? '')); ?></textarea>
            </div>

            <div class="role-modal-inline">
                <div class="role-modal-field">
                    <label>Guard</label>
                    <input type="text" value="WEB" readonly>
                </div>
                <div class="role-modal-field">
                    <label>Status</label>
                    <input type="text" value="Aktif" readonly>
                </div>
            </div>

            <div class="role-modal-actions">
                <button type="button" class="role-modal-btn light" data-role-close>Batal</button>
                <button type="submit" class="role-modal-btn primary">Simpan Role</button>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var input = document.getElementById('roleSearchInput');
    var body = document.getElementById('roleTableBody');
    var rows = body ? Array.prototype.slice.call(body.querySelectorAll('tr[data-role-row]')) : [];
    var counter = document.getElementById('roleCounter');
    var modal = document.getElementById('roleModal');
    var openBtn = document.querySelector('[data-role-open]');
    var closeBtns = document.querySelectorAll('[data-role-close]');
    var editBtns = document.querySelectorAll('[data-role-edit]');
    var idField = document.getElementById('roleFormId');
    var nameField = document.getElementById('roleFormName');
    var descField = document.getElementById('roleFormDescription');
    var statusField = document.getElementById('roleFormStatus');
    var title = document.getElementById('roleModalTitle');

    function updateCounter(count) {
        if (!counter) return;
        counter.textContent = 'SHOWING ' + count + ' ROLES';
    }

    function applyFilter() {
        if (!input) return;
        var q = (input.value || '').trim().toLowerCase();
        var visible = 0;
        rows.forEach(function (row) {
            var match = !q || (row.getAttribute('data-role-row') || '').indexOf(q) !== -1;
            row.style.display = match ? '' : 'none';
            if (match) visible += 1;
        });
        updateCounter(visible);
    }

    function openModal(payload) {
        if (!modal) return;
        payload = payload || {};
        if (idField) idField.value = payload.id || '';
        if (nameField) nameField.value = payload.name || '';
        if (descField) descField.value = payload.description || '';
        if (statusField) statusField.value = payload.status || 'aktif';
        if (title) title.textContent = payload.id ? 'Edit Role' : 'Tambah Role';
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        setTimeout(function () { if (nameField) nameField.focus(); }, 20);
    }

    function closeModal() {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    if (input) {
        input.addEventListener('input', applyFilter);
        applyFilter();
    }

    if (openBtn) {
        openBtn.addEventListener('click', function () {
            openModal({});
        });
    }

    editBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal({
                id: btn.getAttribute('data-id') || '',
                name: btn.getAttribute('data-name') || '',
                description: btn.getAttribute('data-description') || '',
                status: btn.getAttribute('data-status') || 'aktif'
            });
        });
    });

    closeBtns.forEach(function (btn) {
        btn.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeModal();
    });
})();
</script>
