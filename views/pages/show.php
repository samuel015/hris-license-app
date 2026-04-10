<?php
$canManagePage = !empty($page['manageable']) && in_array($_SESSION['user']['is_admin'], ['admin', 'superadmin'], true);
$formLabels = $page['form_labels'] ?? [];
$formPlaceholders = $page['form_placeholders'] ?? [];
$formHelp = $page['form_help'] ?? [];
$quickCategories = $page['quick_categories'] ?? [];
$statuses = $page['statuses'] ?? ['aktif', 'review', 'draft', 'arsip'];
$statusSummary = $page['status_summary'] ?? [];
$tips = $page['tips'] ?? [];
$searchPlaceholder = $page['search_placeholder'] ?? 'Cari data...';
$emptyMessage = $page['empty_message'] ?? 'Belum ada data';
$emptyHint = $page['empty_hint'] ?? 'Tambahkan data pertama.';
?>
<div class="page-header">
    <div class="page-heading">
        <?php if (!empty($page['eyebrow'])): ?><div class="eyebrow-pill"><?php echo e($page['eyebrow']); ?></div><?php endif; ?>
        <h1><?php echo e($page['title']); ?></h1>
        <p><?php echo e($page['description']); ?></p>
    </div>
    <div class="header-actions">
        <a class="btn btn-outline" href="javascript:window.print()">Cetak</a>
        <?php if ($canManagePage): ?><a class="btn" href="#form-entry"><?php echo e($page['primary_action'] ?? 'Tambah Data'); ?></a><?php endif; ?>
    </div>
</div>

<?php if (!empty($page['stats'])): ?>
<div class="stat-grid">
    <?php foreach ($page['stats'] as $index => $stat): ?>
        <div class="stat-card">
            <div class="stat-icon <?php echo $index % 4 === 1 ? 'green' : ($index % 4 === 2 ? 'orange' : ($index % 4 === 3 ? 'pink' : '')); ?>"><?php echo nav_icon($index % 2 === 0 ? 'report' : 'profile'); ?></div>
            <div class="stat-meta"><span><?php echo e($stat['label']); ?></span><strong><?php echo e($stat['value']); ?></strong></div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="single-surface-grid">
    <div class="surface-card surface-card-wide" data-live-search>
        <div class="surface-header">
            <div class="surface-title">
                <h3>Data <?php echo e($page['title']); ?></h3>
                <p>Tampilan dibuat lebih sederhana agar lebih mirip referensi foto dan lebih cepat dipakai user.</p>
            </div>
            <div class="surface-actions">
                <a class="btn btn-outline btn-small" href="index.php?route=<?php echo e($slug); ?>">Refresh</a>
                <?php if ($canManagePage): ?><a class="btn btn-small" href="#form-entry"><?php echo e($page['primary_action'] ?? 'Tambah Data'); ?></a><?php endif; ?>
            </div>
        </div>

        <?php if (!empty($statusSummary)): ?>
        <div class="filter-stack">
            <div class="filter-top">
                <form class="search-inline" onsubmit="return false;">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    <input type="text" data-live-search-input placeholder="<?php echo e($searchPlaceholder); ?>">
                </form>
                <div class="search-result" data-live-search-result>Menampilkan <?php echo e(count($page['table']['rows'] ?? [])); ?> data</div>
            </div>
            <div class="toolbar-chips">
                <?php foreach ($statusSummary as $item): ?>
                    <div class="filter-chip"><strong><?php echo e($item['label']); ?></strong> <?php echo e($item['value']); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($page['table'])): ?>
        <div class="table-shell">
            <table>
                <thead>
                    <tr>
                        <?php foreach (($page['table']['headers'] ?? []) as $header): ?>
                            <th><?php echo e($header); ?></th>
                        <?php endforeach; ?>
                        <?php if ($canManagePage): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($page['table']['rows'] ?? []) as $rowIndex => $row): ?>
                        <?php $liveText = implode(' ', array_map(function ($value) { return is_scalar($value) ? (string) $value : ''; }, $row)); ?>
                        <tr data-live-row="<?php echo e($liveText); ?>">
                            <?php foreach ($row as $cellIndex => $cell): ?>
                                <td>
                                    <?php if ($cellIndex === 0): ?>
                                        <div class="table-title">
                                            <strong><?php echo e($cell); ?></strong>
                                            <span><?php echo e($slug); ?></span>
                                        </div>
                                    <?php elseif ($cellIndex === 2): ?>
                                        <?php $statusClass = 'neutral'; $statusValue = strtolower((string) $cell); if (in_array($statusValue, ['aktif', 'selesai', 'disetujui', 'publish', 'hadir', 'dibayar', 'lunas', 'final', 'on-track', 'tercapai'], true)) { $statusClass = 'success'; } elseif (in_array($statusValue, ['review', 'draft', 'diajukan', 'verifikasi', 'berjalan', 'baru', 'diproses', 'akan berakhir'], true)) { $statusClass = 'warning'; } elseif (in_array($statusValue, ['ditolak', 'nonaktif', 'arsip', 'batal', 'tertunda', 'mangkir'], true)) { $statusClass = 'danger'; } ?>
                                        <span class="badge <?php echo e($statusClass); ?>"><?php echo e($cell); ?></span>
                                    <?php else: ?>
                                        <?php echo e($cell); ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <?php if ($canManagePage): ?>
                                <td>
                                    <div class="data-actions">
                                        <?php if (!empty($entries[$rowIndex]['id'])): ?>
                                            <a class="btn btn-outline btn-small" href="index.php?route=<?php echo e($slug); ?>&edit=<?php echo e($entries[$rowIndex]['id']); ?>#form-entry">Edit</a>
                                            <form method="post" class="inline" action="index.php?route=pages/delete" onsubmit="return confirm('Hapus data ini?')">
                                                <input type="hidden" name="slug" value="<?php echo e($slug); ?>">
                                                <input type="hidden" name="id" value="<?php echo e($entries[$rowIndex]['id']); ?>">
                                                <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                            </form>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($page['table']['rows'])): ?>
                        <tr><td colspan="<?php echo e(count($page['table']['headers']) + ($canManagePage ? 1 : 0)); ?>" class="empty-state"><div class="empty-icon"><?php echo nav_icon('report'); ?></div><strong><?php echo e($emptyMessage); ?></strong><span><?php echo e($emptyHint); ?></span></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="table-note">Gunakan pencarian dan tombol tambah data di atas untuk mempercepat input dan penelusuran data.</div>
        <?php else: ?>
        <div class="surface-body">
            <div class="page-note">Belum ada tabel untuk modul ini.</div>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php if ($canManagePage): ?>
<div class="surface-card" id="form-entry">
    <div class="surface-header">
        <div class="surface-title">
            <h3><?php echo !empty($editRow) ? 'Edit' : 'Tambah'; ?> <?php echo e($page['entry_label'] ?? 'Data'); ?></h3>
            <p>Form dibuat lebih sederhana agar admin cepat input tanpa bingung.</p>
        </div>
    </div>
    <div class="surface-body">
        <form method="post" action="index.php?route=pages/save" class="form-shell">
            <input type="hidden" name="slug" value="<?php echo e($slug); ?>">
            <input type="hidden" name="id" value="<?php echo e($editRow['id'] ?? ''); ?>">

            <div class="form-section">
                <h3>Informasi Utama</h3>
                <p>Isi data inti terlebih dahulu. Bagian ini yang paling sering dicari oleh user.</p>
                <div class="form-grid">
                    <div>
                        <label><?php echo e($formLabels['judul'] ?? 'Judul / Nama'); ?></label>
                        <input id="form-judul" type="text" name="judul" value="<?php echo e($editRow['judul'] ?? ''); ?>" placeholder="<?php echo e($formPlaceholders['judul'] ?? 'Masukkan nama data'); ?>" required>
                        <div class="field-help"><?php echo e($formHelp['judul'] ?? ''); ?></div>
                    </div>
                    <div>
                        <label><?php echo e($formLabels['kategori'] ?? 'Kategori'); ?></label>
                        <input id="form-kategori" type="text" name="kategori" value="<?php echo e($editRow['kategori'] ?? ''); ?>" placeholder="<?php echo e($formPlaceholders['kategori'] ?? 'Masukkan kategori'); ?>">
                        <div class="field-help"><?php echo e($formHelp['kategori'] ?? ''); ?></div>
                    </div>
                </div>
                <?php if (!empty($quickCategories)): ?>
                <div class="helper-actions" style="margin-top:14px;">
                    <?php foreach ($quickCategories as $category): ?>
                        <button class="form-chip" type="button" data-fill-target="#form-kategori" data-fill-value="<?php echo e($category); ?>"><?php echo e($category); ?></button>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="form-section">
                <h3>Status & Waktu</h3>
                <p>Pilih progres data dan tanggal pencatatan agar laporan lebih mudah dibaca.</p>
                <div class="form-grid">
                    <div>
                        <label><?php echo e($formLabels['status'] ?? 'Status'); ?></label>
                        <select id="form-status" name="status">
                            <?php foreach ($statuses as $status): ?>
                                <?php $statusValue = strtolower((string) $status); $currentStatus = strtolower((string) ($editRow['status'] ?? $statuses[0] ?? 'aktif')); ?>
                                <option value="<?php echo e($statusValue); ?>" <?php echo $currentStatus === $statusValue ? 'selected' : ''; ?>><?php echo e(ucfirst(str_replace('_', ' ', $statusValue))); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label><?php echo e($formLabels['tanggal'] ?? 'Tanggal'); ?></label>
                        <input type="date" name="tanggal" value="<?php echo e($editRow['tanggal'] ?? date('Y-m-d')); ?>">
                    </div>
                </div>
                <div class="helper-actions" style="margin-top:14px;">
                    <?php foreach ($statuses as $status): ?>
                        <button class="form-chip" type="button" data-fill-target="#form-status" data-fill-value="<?php echo e(strtolower((string) $status)); ?>"><?php echo e(ucfirst(str_replace('_', ' ', (string) $status))); ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-section">
                <h3>Catatan Tambahan</h3>
                <p>Bagian ini opsional, isi hanya informasi yang penting untuk membantu user lain.</p>
                <div class="form-grid">
                    <div style="grid-column:1 / -1">
                        <label><?php echo e($formLabels['keterangan'] ?? 'Keterangan'); ?></label>
                        <textarea name="keterangan" placeholder="<?php echo e($formPlaceholders['keterangan'] ?? 'Tulis catatan singkat'); ?>"><?php echo e($editRow['keterangan'] ?? ''); ?></textarea>
                        <div class="field-help"><?php echo e($formHelp['keterangan'] ?? ''); ?></div>
                    </div>
                </div>
            </div>

            <div class="actions">
                <button class="btn" type="submit"><?php echo !empty($editRow) ? 'Simpan Perubahan' : ($page['primary_action'] ?? 'Tambah Data'); ?></button>
                <a class="btn btn-outline" href="index.php?route=<?php echo e($slug); ?>">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
