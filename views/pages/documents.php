
<?php
$documentRows = $documentRows ?? [];
$documentFilters = $documentFilters ?? ['q' => '', 'category' => ''];
$documentCategoryOptions = $documentCategoryOptions ?? ['Semua File'];
$searchValue = trim((string) ($documentFilters['q'] ?? ''));
$currentCategory = trim((string) ($documentFilters['category'] ?? ''));
?>
<style>
.documents-page{display:flex;flex-direction:column;gap:22px;max-width:1240px;margin:0 auto}
.documents-header{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap}
.documents-title h1{margin:0;font-size:48px;line-height:1.06;letter-spacing:-.04em;color:#101a36}
.documents-title p{margin:8px 0 0;font-size:20px;color:#6f7f9b}
.documents-upload-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-width:220px;padding:0 26px;height:60px;border-radius:18px;background:linear-gradient(180deg,#18c56f 0%,#12ad61 100%);box-shadow:0 16px 34px rgba(18,173,97,.26);color:#fff;font-size:16px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;text-decoration:none}
.documents-upload-btn svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none}
.documents-card{background:#fff;border:1px solid #e6edf6;border-radius:34px;box-shadow:0 18px 40px rgba(15,23,42,.05);overflow:hidden}
.documents-toolbar{display:flex;align-items:center;gap:18px;padding:30px 30px 26px;flex-wrap:wrap}
.documents-search{position:relative;flex:1 1 560px;min-width:320px}
.documents-search svg{position:absolute;left:22px;top:50%;transform:translateY(-50%);width:20px;height:20px;stroke:#b6c2d9;stroke-width:2;fill:none}
.documents-search input{width:100%;height:66px;padding:0 22px 0 58px;border-radius:22px;border:1px solid #e4ebf5;background:#f9fbff;color:#23324d;font-size:17px;font-weight:600;outline:none}
.documents-search input::placeholder{color:#97a6c0}
.documents-filter{display:flex;align-items:center;gap:14px;flex:0 0 auto}
.documents-filter-badge{display:flex;align-items:center;justify-content:center;width:66px;height:66px;border-radius:22px;border:1px solid #e4ebf5;background:#f9fbff;color:#8fa1c3}
.documents-filter-badge svg{width:22px;height:22px;stroke:currentColor;stroke-width:2;fill:none}
.documents-filter select{height:66px;min-width:170px;padding:0 52px 0 22px;border-radius:22px;border:1px solid #e4ebf5;background:#f9fbff;color:#22314d;font-size:15px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;outline:none;appearance:none;background-image:linear-gradient(45deg,transparent 50%,#7f90b0 50%),linear-gradient(135deg,#7f90b0 50%,transparent 50%);background-position:calc(100% - 28px) 29px,calc(100% - 22px) 29px;background-size:6px 6px,6px 6px;background-repeat:no-repeat}
.documents-table-wrap{overflow-x:auto;padding-bottom:10px}
.documents-table{width:100%;border-collapse:collapse;min-width:1050px}
.documents-table thead th{padding:18px 24px;border-top:1px solid #eef3f9;border-bottom:1px solid #eef3f9;color:#9aabc7;font-size:12px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;text-align:left;background:#fff;white-space:nowrap}
.documents-table tbody td{padding:24px;border-bottom:1px solid #eef3f9;font-size:16px;color:#1e2c47;vertical-align:middle}
.documents-name{font-weight:800;color:#17233d}
.documents-category{display:inline-flex;align-items:center;justify-content:center;padding:8px 14px;border-radius:999px;background:#eef2ff;color:#4f52ff;font-size:13px;font-weight:800}
.documents-owner{font-weight:700;color:#253551}
.documents-date{font-weight:700;color:#526480}
.documents-actions{display:flex;align-items:center;gap:12px}
.documents-icon-link,.documents-icon-btn{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:14px;border:1px solid #e8eef6;background:#fff;color:#7d8eaf;text-decoration:none;cursor:pointer}
.documents-icon-link svg,.documents-icon-btn svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none}
.documents-icon-link:hover,.documents-icon-btn:hover{color:#4f52ff;border-color:#d7def0;box-shadow:0 8px 18px rgba(79,82,255,.12)}
.documents-icon-btn{padding:0}
.documents-icon-btn-danger{color:#ff5c7d}
.documents-empty{padding:70px 30px 84px;text-align:center;color:#92a3bf}
.documents-empty-spinner{width:50px;height:50px;margin:0 auto 18px;border-radius:999px;border:4px solid #eaeeff;border-top-color:#5b4dff;animation:spinDoc 1s linear infinite}
.documents-empty strong{display:block;margin-bottom:8px;color:#1a2942;font-size:20px}
.documents-flash{margin-top:10px;padding:16px 18px;border-radius:18px;font-weight:700}
.documents-flash-success{background:#ecfff5;color:#0f8b4c}
.documents-flash-error{background:#fff0f3;color:#cf3457}
@keyframes spinDoc{to{transform:rotate(360deg)}}
@media (max-width: 900px){.documents-title h1{font-size:34px}.documents-toolbar{padding:22px}.documents-search{min-width:100%;flex-basis:100%}.documents-filter{width:100%;justify-content:space-between}.documents-filter select{flex:1 1 auto;min-width:0}.documents-upload-btn{width:100%}}
</style>
<div class="documents-page">
    <div class="documents-header">
        <div class="documents-title">
            <h1>Dokumen Pegawai</h1>
            <p>Penyimpanan dokumen digital terpusat</p>
            <?php if ($message = flash('success')): ?>
                <div class="documents-flash documents-flash-success"><?php echo e($message); ?></div>
            <?php endif; ?>
            <?php if ($message = flash('error')): ?>
                <div class="documents-flash documents-flash-error"><?php echo e($message); ?></div>
            <?php endif; ?>
        </div>
        <a href="<?php echo route_url('documents'); ?>&create=1" class="documents-upload-btn">
            <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
            Upload Dokumen
        </a>
    </div>

    <div class="documents-card">
        <form method="get" action="<?php echo route_url('documents'); ?>" class="documents-toolbar">
            <input type="hidden" name="route" value="documents">
            <label class="documents-search">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="search" name="q" value="<?php echo e($searchValue); ?>" placeholder="Cari nama dokumen atau pemilik...">
            </label>
            <div class="documents-filter">
                <div class="documents-filter-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 8v8"></path><path d="M8 12h8"></path><circle cx="12" cy="12" r="9"></circle></svg>
                </div>
                <select name="category" onchange="this.form.submit()">
                    <?php foreach ($documentCategoryOptions as $option):
                        $value = $option === 'Semua File' ? '' : $option;
                    ?>
                        <option value="<?php echo e($value); ?>" <?php echo $currentCategory === $value ? 'selected' : ''; ?>><?php echo e($option); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
        <div class="documents-table-wrap">
            <table class="documents-table">
                <thead>
                    <tr>
                        <th>Nama File</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th>Pemilik</th>
                        <th>Tanggal Upload</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($documentRows): ?>
                        <?php foreach ($documentRows as $row): ?>
                            <tr>
                                <td>
                                    <div class="documents-name"><?php echo e($row['title'] ?: ($row['original_name'] ?: 'Dokumen')); ?></div>
                                </td>
                                <td><span class="documents-category"><?php echo e($row['category'] ?: 'Dokumen'); ?></span></td>
                                <td><?php echo e($row['file_size_label'] ?? '-'); ?></td>
                                <td><span class="documents-owner"><?php echo e($row['owner_name'] ?? 'Tidak diketahui'); ?></span></td>
                                <td><span class="documents-date"><?php echo e($row['uploaded_at_label'] ?? '-'); ?></span></td>
                                <td>
                                    <div class="documents-actions">
                                        <?php if (!empty($row['download_url'])): ?>
                                            <a class="documents-icon-link" href="<?php echo e($row['download_url']); ?>" target="_blank" rel="noopener" title="Lihat / Download">
                                                <svg viewBox="0 0 24 24"><path d="M12 5v10"></path><path d="m8 11 4 4 4-4"></path><path d="M5 19h14"></path></svg>
                                            </a>
                                        <?php else: ?>
                                            <span class="documents-icon-link" style="opacity:.45;pointer-events:none">
                                                <svg viewBox="0 0 24 24"><path d="M12 5v10"></path><path d="m8 11 4 4 4-4"></path><path d="M5 19h14"></path></svg>
                                            </span>
                                        <?php endif; ?>
                                        <form method="post" action="<?php echo route_url('documents/delete'); ?>" onsubmit="return confirm('Hapus dokumen ini?');" style="margin:0">
                                            <input type="hidden" name="id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                            <button type="submit" class="documents-icon-btn documents-icon-btn-danger" title="Hapus">
                                                <svg viewBox="0 0 24 24"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="documents-empty">
                                    <div class="documents-empty-spinner"></div>
                                    <strong>Belum ada dokumen</strong>
                                    <div>Upload dokumen pertama untuk mulai mengelola arsip pegawai.</div>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
