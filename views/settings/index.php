<?php
$row = is_array($row ?? null) ? $row : [];
$logoPath = trim((string) ($row['logo'] ?? ''));
$logoUrl = $logoPath !== '' ? asset($logoPath) : asset('assets/brand-avatar.png');

if (!function_exists('settings_file_label')) {
    function settings_file_label($path, $emptyLabel)
    {
        $path = trim((string) $path);
        return $path !== '' ? basename($path) : $emptyLabel;
    }
}
?>
<style>
.settings-page{max-width:1120px;margin:0 auto}
.settings-hero{display:flex;align-items:flex-start;gap:16px;margin-bottom:22px}
.settings-hero-icon{width:40px;height:40px;border-radius:14px;background:rgba(92,93,254,.1);display:flex;align-items:center;justify-content:center;color:#5c5dfe;flex:0 0 auto}
.settings-hero-icon svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8}
.settings-hero-copy h1{margin:0;color:#1b2640;font-size:24px;font-weight:800;line-height:1.1}
.settings-hero-copy p{margin:4px 0 0;color:#7d8ca5;font-size:15px}
.settings-card{background:#fff;border:1px solid rgba(148,163,184,.18);border-radius:32px;padding:28px 30px 22px;box-shadow:0 16px 40px rgba(15,23,42,.06)}
.settings-section+.settings-section{margin-top:26px;padding-top:26px;border-top:1px solid rgba(226,232,240,.9)}
.settings-section h2{margin:0 0 18px;color:#1f2c47;font-size:15px;font-weight:800}
.settings-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px}
.settings-field label,.settings-upload-label{display:block;margin:0 0 8px;color:#a1aec4;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.settings-field input,.settings-field textarea,.settings-file-shell{width:100%;border:1px solid #dbe4f0;background:#fbfcff;border-radius:18px;min-height:52px;padding:14px 16px;color:#334155;font-size:14px;outline:none;transition:border-color .18s ease,box-shadow .18s ease}
.settings-field textarea{min-height:104px;resize:vertical}
.settings-field input:focus,.settings-field textarea:focus,.settings-file-shell:focus-within{border-color:#8489ff;box-shadow:0 0 0 4px rgba(92,93,254,.08)}
.settings-span-2{grid-column:1 / -1}
.settings-upload-row{display:grid;grid-template-columns:102px minmax(0,1fr);gap:14px;align-items:center}
.settings-logo-preview{width:102px;height:62px;border-radius:16px;border:1px solid #dbe4f0;background:#f8fafc center/cover no-repeat;display:flex;align-items:center;justify-content:center;overflow:hidden;color:#64748b;font-weight:700;font-size:13px}
.settings-logo-preview img{width:100%;height:100%;object-fit:cover;display:block}
.settings-file-shell{display:flex;align-items:center;gap:14px;padding:8px 12px;min-height:52px}
.settings-file-shell input[type=file]{display:none}
.settings-file-trigger{display:inline-flex;align-items:center;justify-content:center;height:34px;padding:0 18px;border-radius:12px;border:none;background:rgba(92,93,254,.12);color:#5c5dfe;font-size:13px;font-weight:800;white-space:nowrap;cursor:pointer}
.settings-file-name{min-width:0;color:#64748b;font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.settings-template-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px}
.settings-template-item{display:grid;grid-template-columns:94px minmax(0,1fr);gap:14px;align-items:center}
.settings-template-preview{height:60px;border-radius:16px;border:1px solid #dbe4f0;background:#f8fafc;display:flex;align-items:center;justify-content:center;padding:8px 10px;text-align:center;color:#94a3b8;font-size:11px;font-weight:700;line-height:1.35}
.settings-actions{display:flex;justify-content:flex-end;gap:14px;margin-top:28px}
.settings-btn{height:48px;padding:0 24px;border-radius:18px;border:none;font-size:14px;font-weight:800;cursor:pointer;transition:transform .18s ease,box-shadow .18s ease,opacity .18s ease}
.settings-btn:hover{transform:translateY(-1px)}
.settings-btn-secondary{background:#eef2f7;color:#64748b}
.settings-btn-primary{background:linear-gradient(135deg,#5c5dfe 0%,#6d37ff 100%);box-shadow:0 14px 26px rgba(92,93,254,.24);color:#fff}
.settings-helper{margin-top:6px;color:#97a4bb;font-size:12px}
.settings-hidden{display:none!important}
@media (max-width: 900px){.settings-card{padding:22px 18px}.settings-grid,.settings-template-grid{grid-template-columns:1fr}.settings-template-item,.settings-upload-row{grid-template-columns:1fr}.settings-logo-preview{width:100%;height:84px}.settings-actions{justify-content:stretch;flex-direction:column-reverse}.settings-btn{width:100%}}
</style>

<div class="settings-page">
    <div class="settings-hero">
        <div class="settings-hero-icon"><?php echo nav_icon('settings'); ?></div>
        <div class="settings-hero-copy">
            <h1>Settings</h1>
            <p>Manage your account and system preferences.</p>
        </div>
    </div>

    <form method="post" action="<?php echo e(route_url('settings/save')); ?>" enctype="multipart/form-data" class="settings-card">
        <section class="settings-section">
            <h2>Company Information</h2>
            <div class="settings-grid">
                <div class="settings-field">
                    <label for="settings-name">NAMA PERUSAHAAN</label>
                    <input id="settings-name" type="text" name="name" value="<?php echo e($row['name'] ?? ''); ?>" placeholder="Nama perusahaan">
                </div>
                <div class="settings-field">
                    <label for="settings-email">EMAIL</label>
                    <input id="settings-email" type="email" name="email" value="<?php echo e($row['email'] ?? ''); ?>" placeholder="Email perusahaan">
                </div>
                <div class="settings-field settings-span-2">
                    <label for="settings-address">ALAMAT</label>
                    <textarea id="settings-address" name="alamat" placeholder="Alamat perusahaan"><?php echo e($row['alamat'] ?? ''); ?></textarea>
                </div>
                <div class="settings-field">
                    <label for="settings-phone">TELFON</label>
                    <input id="settings-phone" type="text" name="phone" value="<?php echo e($row['phone'] ?? ''); ?>" placeholder="Nomor telepon">
                </div>
                <div class="settings-field">
                    <label for="settings-whatsapp">NOMOR WHATSAPP (UNTUK NOTIFIKASI - BERAWALAN 62)</label>
                    <input id="settings-whatsapp" type="text" name="whatsapp" value="<?php echo e($row['whatsapp'] ?? ''); ?>" placeholder="628xxxxxxxxxx">
                </div>
            </div>
        </section>

        <section class="settings-section">
            <h2>API Configuration</h2>
            <div class="settings-grid">
                <div class="settings-field">
                    <label for="settings-api-url">API URL</label>
                    <input id="settings-api-url" type="text" name="api_url" value="<?php echo e($row['api_url'] ?? ''); ?>" placeholder="https://api.example.com">
                </div>
                <div class="settings-field">
                    <label for="settings-api-whatsapp">API KEY WHATSAPP</label>
                    <input id="settings-api-whatsapp" type="text" name="api_whatsapp" value="<?php echo e($row['api_whatsapp'] ?? ''); ?>" placeholder="Api Key Whatsapp">
                </div>
                <div class="settings-field settings-span-2">
                    <div class="settings-upload-label">LOGO</div>
                    <div class="settings-upload-row">
                        <div class="settings-logo-preview" data-logo-preview>
                            <img src="<?php echo e($logoUrl); ?>" alt="Logo Preview">
                        </div>
                        <label class="settings-file-shell" for="settings-logo-input">
                            <span class="settings-file-trigger">Choose File</span>
                            <span class="settings-file-name" data-file-name><?php echo e(settings_file_label($row['logo'] ?? '', 'No file chosen')); ?></span>
                            <input id="settings-logo-input" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,.gif,.svg" data-file-input data-preview-target="logo">
                        </label>
                    </div>
                </div>
            </div>
        </section>

        <section class="settings-section">
            <h2>Dokumen &amp; Template</h2>
            <div class="settings-template-grid">
                <div class="settings-field">
                    <label for="settings-form-cuti">FORM CUTI</label>
                    <div class="settings-template-item">
                        <div class="settings-template-preview" data-template-preview><?php echo !empty($row['form_cuti']) ? e(basename((string) $row['form_cuti'])) : 'Tidak ada file'; ?></div>
                        <label class="settings-file-shell" for="settings-form-cuti">
                            <span class="settings-file-trigger">Choose File</span>
                            <span class="settings-file-name" data-file-name><?php echo e(settings_file_label($row['form_cuti'] ?? '', 'No file chosen')); ?></span>
                            <input id="settings-form-cuti" type="file" name="form_cuti" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" data-file-input>
                        </label>
                    </div>
                </div>
                <div class="settings-field">
                    <label for="settings-form-lembur">FORM LEMBUR</label>
                    <div class="settings-template-item">
                        <div class="settings-template-preview" data-template-preview><?php echo !empty($row['form_lembur']) ? e(basename((string) $row['form_lembur'])) : 'Tidak ada file'; ?></div>
                        <label class="settings-file-shell" for="settings-form-lembur">
                            <span class="settings-file-trigger">Choose File</span>
                            <span class="settings-file-name" data-file-name><?php echo e(settings_file_label($row['form_lembur'] ?? '', 'No file chosen')); ?></span>
                            <input id="settings-form-lembur" type="file" name="form_lembur" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" data-file-input>
                        </label>
                    </div>
                </div>
                <div class="settings-field">
                    <label for="settings-slip-gaji">SLIP GAJI</label>
                    <div class="settings-template-item">
                        <div class="settings-template-preview" data-template-preview><?php echo !empty($row['slip_gaji']) ? e(basename((string) $row['slip_gaji'])) : 'Tidak ada file'; ?></div>
                        <label class="settings-file-shell" for="settings-slip-gaji">
                            <span class="settings-file-trigger">Choose File</span>
                            <span class="settings-file-name" data-file-name><?php echo e(settings_file_label($row['slip_gaji'] ?? '', 'No file chosen')); ?></span>
                            <input id="settings-slip-gaji" type="file" name="slip_gaji" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" data-file-input>
                        </label>
                    </div>
                </div>
            </div>
            <div class="settings-helper">Upload template dokumen resmi agar bisa dipakai ulang oleh tim HR dan admin.</div>
        </section>

        <input type="hidden" name="nama_kantor" value="<?php echo e($row['nama_kantor'] ?? ''); ?>">
        <input type="hidden" name="lat_kantor" value="<?php echo e($row['lat_kantor'] ?? ''); ?>">
        <input type="hidden" name="long_kantor" value="<?php echo e($row['long_kantor'] ?? ''); ?>">
        <input type="hidden" name="radius_kantor" value="<?php echo e($row['radius_kantor'] ?? ''); ?>">
        <input type="hidden" name="keterangan_kantor" value="<?php echo e($row['keterangan_kantor'] ?? ''); ?>">

        <div class="settings-actions">
            <button type="reset" class="settings-btn settings-btn-secondary">Reset</button>
            <button type="submit" class="settings-btn settings-btn-primary">Save Changes</button>
        </div>
    </form>
</div>

<script>
(function () {
    function updateText(target, text) {
        if (target) {
            target.textContent = text;
        }
    }

    document.querySelectorAll('[data-file-input]').forEach(function (input) {
        input.addEventListener('change', function () {
            var shell = input.closest('.settings-file-shell');
            var fileName = shell ? shell.querySelector('[data-file-name]') : null;
            var templatePreview = input.closest('.settings-field') ? input.closest('.settings-field').querySelector('[data-template-preview]') : null;
            var file = input.files && input.files[0] ? input.files[0] : null;
            var label = file ? file.name : 'No file chosen';
            updateText(fileName, label);

            if (templatePreview && file) {
                updateText(templatePreview, file.name);
            }

            if (input.getAttribute('data-preview-target') === 'logo') {
                var logoPreview = document.querySelector('[data-logo-preview] img');
                if (logoPreview && file) {
                    var reader = new FileReader();
                    reader.onload = function (event) {
                        logoPreview.src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            }
        });
    });
})();
</script>
