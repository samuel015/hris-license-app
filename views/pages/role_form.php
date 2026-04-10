<?php
$permissionCatalog = $permissionCatalog ?? [];
$selectedPermissions = array_fill_keys($selectedPermissions ?? [], true);
$wrapPermissionText = static function (string $text): string {
    return e($text);
};
?>
<style>
.role-form-fallback{display:flex;flex-direction:column;gap:24px;padding:10px 18px 40px;max-width:none;width:100%;margin:0}
.role-form-fallback *,.role-form-fallback *::before,.role-form-fallback *::after{box-sizing:border-box}
.role-form-fallback .role-create-header{display:flex;align-items:flex-start;justify-content:space-between;gap:24px;flex-wrap:wrap;margin-bottom:0}
.role-form-fallback .role-create-heading-wrap{display:flex;align-items:flex-start;gap:18px}
.role-form-fallback .role-create-back{width:58px;height:58px;border-radius:999px;border:1.5px solid #dde5f0;background:#fff;box-shadow:0 8px 18px rgba(15,23,42,.06);display:inline-flex;align-items:center;justify-content:center;color:#8e9bb3;flex-shrink:0;text-decoration:none}
.role-form-fallback .role-create-back svg{width:26px;height:26px;stroke:currentColor;fill:none;stroke-width:2.05;stroke-linecap:round;stroke-linejoin:round}
.role-form-fallback .role-create-heading h1{margin:0;font-size:48px;line-height:1.04;letter-spacing:-.045em;color:#0f1731;font-weight:800}
.role-form-fallback .role-create-heading p{margin:10px 0 0;font-size:16px;line-height:1.5;color:#71829e}
.role-form-fallback .role-create-save-btn{height:68px;padding:0 36px;border:none;border-radius:28px;background:linear-gradient(135deg,#6556ff 0%,#4837ef 100%);color:#fff;font-size:17px;font-weight:800;display:inline-flex;align-items:center;gap:14px;box-shadow:0 16px 32px rgba(94,77,255,.22);cursor:pointer}
.role-form-fallback .role-create-save-btn svg{width:24px;height:24px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.role-form-fallback .role-create-grid{display:grid;grid-template-columns:300px minmax(0,1fr);gap:26px;align-items:start;width:100%}
.role-form-fallback .role-create-info-card,.role-form-fallback .role-create-permissions-card{background:#fff !important;border:1px solid #dfe7f1 !important;border-radius:38px !important;box-shadow:0 4px 18px rgba(15,23,42,.03) !important;width:100%}
.role-form-fallback .role-create-info-card{padding:32px 32px 30px;position:sticky;top:20px}
.role-form-fallback .role-create-info-head{display:flex;align-items:center;gap:20px;margin-bottom:8px}
.role-form-fallback .role-create-card-icon{width:72px;height:72px;border-radius:24px;background:#eef1ff;color:#6050ff;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.role-form-fallback .role-create-card-icon svg{width:34px;height:34px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.role-form-fallback .role-create-info-heading h2,.role-form-fallback .role-create-permissions-head h2{margin:0;color:#101832;font-weight:800}
.role-form-fallback .role-create-info-heading h2{font-size:24px;line-height:1.15;letter-spacing:-.03em}
.role-form-fallback .role-create-field{margin-top:26px}
.role-form-fallback .role-create-field label{display:block;margin-bottom:12px;font-size:13px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#91a1ba}
.role-form-fallback .role-create-field input{width:100%;height:66px;border-radius:24px;background:#f8fafc;border:1.5px solid #dde5ef;padding:0 22px;font-size:18px;color:#23304b;outline:none}
.role-form-fallback .role-create-field input[readonly]{background:#f8fafc;color:#1f2c46}
.role-form-fallback .role-create-permissions-card{padding:28px 42px 34px 28px !important;min-height:640px;display:flex;flex-direction:column;gap:0;overflow:hidden;width:100%}
.role-form-fallback .role-create-permissions-head{display:flex;flex-direction:column;gap:6px;margin-bottom:16px}
.role-form-fallback .role-create-permissions-head h2{font-size:28px;line-height:1.1;letter-spacing:-.03em;color:#0f1731}
.role-form-fallback .role-create-permissions-head p{margin:0;font-size:14px;line-height:1.5;color:#71829e;max-width:620px}
.role-form-fallback .role-create-permission-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;align-items:start;justify-content:stretch;width:100%;padding-right:4px}
.role-form-fallback .permission-group-card{display:flex;flex-direction:column;min-height:208px;padding:18px 22px 18px;border:1px solid #e4ebf5;border-radius:26px;background:#fff;transition:border-color .16s ease, box-shadow .16s ease;width:100%;min-width:0}
.role-form-fallback .permission-group-card--selected{border-color:#cfc9ff;box-shadow:0 10px 24px rgba(96,80,255,.08)}
.role-form-fallback .permission-group-master,.role-form-fallback .permission-item-row{display:grid;grid-template-columns:24px minmax(0,1fr);column-gap:12px;align-items:start;cursor:pointer}
.role-form-fallback .permission-group-heading{display:block;min-width:0}
.role-form-fallback .permission-group-master input,.role-form-fallback .permission-item-row input{position:absolute;opacity:0;pointer-events:none}
.role-form-fallback .permission-check-ui{width:20px;height:20px;border-radius:5px;border:2px solid #c4cfdd;background:#fff;margin-top:1px;display:inline-flex;align-items:center;justify-content:center;position:relative;flex-shrink:0}
.role-form-fallback .permission-group-master input:checked + .permission-check-ui,
.role-form-fallback .permission-item-row input:checked + .permission-check-ui{border-color:#7b6dff;background:#fff}
.role-form-fallback .permission-group-master input:checked + .permission-check-ui::after,
.role-form-fallback .permission-item-row input:checked + .permission-check-ui::after{content:'';width:7px;height:12px;border-right:2px solid #7b6dff;border-bottom:2px solid #7b6dff;transform:rotate(45deg) translate(-1px,-1px)}
.role-form-fallback .permission-group-master input:indeterminate + .permission-check-ui::after{content:'';width:11px;height:2px;border-radius:2px;background:#7b6dff;transform:none}
.role-form-fallback .permission-group-title{font-size:16px;line-height:1.3;letter-spacing:-.02em;color:#111a33;font-weight:800;display:block;word-break:normal;overflow-wrap:break-word;hyphens:auto}
.role-form-fallback .permission-group-divider{height:1px;background:#e7edf6;margin:14px 0 12px}
.role-form-fallback .permission-group-list{display:grid;grid-template-columns:1fr;gap:9px;align-content:start}
.role-form-fallback .permission-item-row .permission-check-ui{margin-top:1px;width:18px;height:18px;border-width:2px;border-radius:4px}
.role-form-fallback .permission-item-label{font-size:13px;line-height:1.45;color:#6a7c99;letter-spacing:0;word-break:normal;overflow-wrap:break-word;hyphens:none}
@media (max-width:1400px){.role-form-fallback .role-create-grid{grid-template-columns:280px minmax(0,1fr);gap:22px}.role-form-fallback .role-create-permission-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}.role-form-fallback .role-create-heading h1{font-size:44px}.role-form-fallback .role-create-permissions-head h2{font-size:26px}}
@media (max-width:1180px){.role-form-fallback .role-create-grid{grid-template-columns:1fr}.role-form-fallback .role-create-info-card{position:static}.role-form-fallback .role-create-permission-grid{grid-template-columns:repeat(2,minmax(220px,1fr))}}
@media (max-width:860px){.role-form-fallback .role-create-permission-grid{grid-template-columns:1fr}.role-form-fallback .role-create-permissions-head h2,.role-form-fallback .role-create-heading h1{font-size:34px}}
</style>
<form method="post" action="index.php?route=pages/save" class="role-create-page role-create-page--exact role-form-fallback" id="roleCreateForm">
    <input type="hidden" name="slug" value="roles">
    <input type="hidden" name="status" value="aktif">
    <input type="hidden" name="keterangan" value="">

    <div class="role-create-header">
        <div class="role-create-heading-wrap">
            <a href="index.php?route=roles" class="role-create-back" aria-label="Kembali ke role">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14.5 6.5-5 5.5 5 5.5"></path></svg>
            </a>
            <div class="role-create-heading">
                <h1>Tambah Role</h1>
                <p>Buat role baru dan atur hak aksesnya.</p>
            </div>
        </div>

        <button type="submit" class="role-create-save-btn">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h11l3 3v13H5z"></path><path d="M8 4v6h8V4"></path><path d="M9 18h6"></path></svg>
            <span>Simpan Role</span>
        </button>
    </div>

    <div class="role-create-grid">
        <section class="role-create-info-card">
            <div class="role-create-info-head">
                <div class="role-create-card-icon"><?php echo nav_icon('role'); ?></div>
                <div class="role-create-info-heading">
                    <h2>Info Role</h2>
                </div>
            </div>

            <div class="role-create-field">
                <label for="roleNameInput">Nama Role</label>
                <input id="roleNameInput" name="judul" type="text" placeholder="Mis. Admin" required>
            </div>

            <div class="role-create-field">
                <label for="roleGuardInput">Guard</label>
                <input id="roleGuardInput" type="text" value="web" readonly>
            </div>
        </section>

        <section class="role-create-permissions-card">
            <div class="role-create-permissions-head">
                <h2>Hak Akses Permission</h2>
                <p>Pilih pengaturan akses (permission) yang dapat digunakan oleh role ini.</p>
            </div>

            <div class="role-create-permission-grid">
                <?php foreach ($permissionCatalog as $group): ?>
                    <?php
                    $groupKey = (string) ($group['key'] ?? 'group');
                    $groupTitle = (string) ($group['title'] ?? 'Permission');
                    $items = array_values($group['items'] ?? []);
                    ?>
                    <article class="permission-group-card" data-permission-group="<?php echo e($groupKey); ?>">
                        <label class="permission-group-master">
                            <input type="checkbox" class="permission-master-checkbox" data-master-checkbox>
                            <span class="permission-check-ui"></span>
                            <span class="permission-group-heading">
                                <span class="permission-group-title"><?php echo e($groupTitle); ?></span>
                            </span>
                        </label>
                        <div class="permission-group-divider"></div>
                        <div class="permission-group-list" aria-label="Daftar permission">
                            <?php foreach ($items as $permission): ?>
                                <label class="permission-item-row">
                                    <input type="checkbox" name="permissions[]" value="<?php echo e((string) $permission); ?>" <?php echo isset($selectedPermissions[(string) $permission]) ? 'checked' : ''; ?> data-child-checkbox>
                                    <span class="permission-check-ui"></span>
                                    <span class="permission-item-label"><?php echo $wrapPermissionText((string) $permission); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</form>

<script>
(function () {
    var groups = document.querySelectorAll('[data-permission-group]');

    function syncMaster(group) {
        var master = group.querySelector('[data-master-checkbox]');
        var items = Array.prototype.slice.call(group.querySelectorAll('[data-child-checkbox]'));
        if (!master || !items.length) return;
        var checked = items.filter(function (item) { return item.checked; }).length;
        master.indeterminate = checked > 0 && checked < items.length;
        master.checked = checked === items.length;
    }

    function syncVisual(group) {
        var checked = group.querySelectorAll('[data-child-checkbox]:checked').length > 0;
        group.classList.toggle('permission-group-card--selected', checked);
    }

    groups.forEach(function (group) {
        var master = group.querySelector('[data-master-checkbox]');
        var items = Array.prototype.slice.call(group.querySelectorAll('[data-child-checkbox]'));
        if (master) {
            master.addEventListener('change', function () {
                items.forEach(function (item) { item.checked = master.checked; });
                syncMaster(group);
                syncVisual(group);
            });
        }
        items.forEach(function (item) {
            item.addEventListener('change', function () {
                syncMaster(group);
                syncVisual(group);
            });
        });
        syncMaster(group);
        syncVisual(group);
    });
})();
</script>
