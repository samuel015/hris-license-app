<?php
$rows = $performanceTypeRows ?? [];
$search = $performanceTypeSearch ?? '';
$editRow = $performanceTypeEditRow ?? null;
$openModal = !empty($performanceTypeOpenModal);
$formAction = route_url('performance-types/save');
$deleteAction = route_url('performance-types/delete');
$baseUrl = route_url('performance-types');
$isEditing = is_array($editRow) && !empty($editRow['id']);
$formValues = [
    'id' => $isEditing ? (int) ($editRow['id'] ?? 0) : 0,
    'performance_name' => $isEditing ? (string) ($editRow['performance_name'] ?? '') : '',
    'weight_score' => $isEditing ? (string) ($editRow['weight_score'] ?? '') : '',
    'detail_information' => $isEditing ? (string) ($editRow['detail_information'] ?? '') : '',
];
?>
<style>
.performance-types-page{display:grid;gap:22px;max-width:1280px;padding:10px 4px 0}
.performance-types-header{display:flex;align-items:flex-start;justify-content:space-between;gap:18px}
.performance-types-header h1{margin:0;font-size:18px;font-weight:800;letter-spacing:-.02em;color:#17233a}
.performance-types-add-btn{height:38px;padding:0 16px;border:none;border-radius:14px;background:linear-gradient(135deg,#6557ff 0%,#4a3af0 100%);box-shadow:0 10px 20px rgba(82,63,240,.18);color:#fff;font-size:12px;font-weight:800;display:inline-flex;align-items:center;gap:7px;cursor:pointer;text-decoration:none}
.performance-types-add-btn svg{width:14px;height:14px;stroke:currentColor;stroke-width:2;fill:none}
.performance-types-shell{background:#fff;border:1px solid #e8edf5;border-radius:26px;box-shadow:0 14px 30px rgba(18,32,72,.06);overflow:hidden}
.performance-types-filters{display:flex;align-items:center;gap:10px;padding:22px 22px 18px}
.performance-types-search-wrap{position:relative;max-width:395px;flex:1 1 395px}
.performance-types-search-wrap svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:#9cadc3;stroke-width:2;fill:none}
.performance-types-search{height:36px;width:100%;border:1px solid #d7dfeb;border-radius:14px;padding:0 14px 0 38px;font-size:13px;color:#253858;background:#fbfcff}
.performance-types-search::placeholder{color:#99a8be}
.performance-types-search-btn{width:38px;height:36px;border:1px solid #d7dfeb;border-radius:14px;background:#fff;display:flex;align-items:center;justify-content:center;color:#5f6f88;box-shadow:0 10px 18px rgba(30,41,59,.05);cursor:pointer}
.performance-types-search-btn svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none}
.performance-types-table-wrap{overflow-x:auto;padding-bottom:6px}
.performance-types-table{width:100%;min-width:920px;border-collapse:separate;border-spacing:0}
.performance-types-table th{padding:16px 18px 14px;border-top:1px solid #eef2f8;border-bottom:1px solid #eef2f8;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#92a0b8;text-align:left;white-space:nowrap}
.performance-types-table td{padding:14px 18px;border-bottom:1px solid #eef2f8;font-size:13px;color:#1d2b45;vertical-align:top}
.performance-types-table tbody tr:last-child td{border-bottom:none}
.performance-types-index{width:56px;color:#70819c;font-weight:700}
.performance-types-name{min-width:170px;max-width:170px;font-weight:800;line-height:1.35;color:#17233a}
.performance-types-detail{min-width:270px;max-width:270px;color:#60728d;line-height:1.4}
.performance-types-weight{display:inline-flex;align-items:center;justify-content:center;min-width:40px;height:18px;padding:0 8px;border-radius:999px;font-size:10px;font-weight:800;letter-spacing:.04em}
.performance-types-weight.positive{background:#e7f7ed;color:#14a76c}
.performance-types-weight.negative{background:#ffe9ed;color:#ff4a65}
.performance-types-actions{display:flex;align-items:center;gap:12px;white-space:nowrap}
.performance-types-icon-link,.performance-types-icon-btn{display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;color:#97a7bf;background:none;border:none;padding:0;cursor:pointer}
.performance-types-icon-link svg,.performance-types-icon-btn svg{width:15px;height:15px;stroke:currentColor;stroke-width:2;fill:none}
.performance-types-empty{padding:40px 20px;text-align:center;color:#8190a8}
.performance-types-empty strong{display:block;color:#17233a;font-size:16px;margin-bottom:6px}
.performance-types-modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:60;padding:20px}
.performance-types-modal.open{display:flex}
.performance-types-modal-backdrop{position:absolute;inset:0;background:rgba(15,23,42,.28);backdrop-filter:blur(2px)}
.performance-types-modal-dialog{position:relative;width:min(100%,380px);background:#fff;border:1px solid #e8edf5;border-radius:22px;box-shadow:0 22px 60px rgba(20,33,68,.24);overflow:hidden}
.performance-types-modal-header{display:flex;align-items:center;justify-content:space-between;padding:18px 16px;border-bottom:1px solid #eef2f8}
.performance-types-modal-header h2{margin:0;font-size:16px;font-weight:800;color:#17233a}
.performance-types-modal-close{width:28px;height:28px;border:none;border-radius:999px;background:#f6f8fc;color:#96a5bc;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}
.performance-types-modal-close svg{width:16px;height:16px;stroke:currentColor;stroke-width:2;fill:none}
.performance-types-modal-form{padding:18px 16px 16px;display:grid;gap:14px}
.performance-types-modal-field{display:grid;gap:8px}
.performance-types-modal-field label{font-size:11px;font-weight:800;letter-spacing:.15em;text-transform:uppercase;color:#8898b1}
.performance-types-modal-field input,.performance-types-modal-field textarea{width:100%;border:1px solid #dbe3ee;border-radius:14px;background:#f9fbfe;padding:0 14px;font-size:13px;color:#1f2d45}
.performance-types-modal-field input{height:36px}
.performance-types-modal-field textarea{min-height:74px;padding-top:12px;padding-bottom:12px;resize:vertical}
.performance-types-modal-field input::placeholder,.performance-types-modal-field textarea::placeholder{color:#9aa8bd}
.performance-types-modal-actions{display:flex;justify-content:flex-end;gap:10px;padding-top:2px}
.performance-types-modal-btn{min-width:96px;height:36px;border:none;border-radius:14px;font-size:13px;font-weight:800;cursor:pointer}
.performance-types-modal-btn.light{background:#eef2f7;color:#60708a}
.performance-types-modal-btn.primary{background:linear-gradient(135deg,#6557ff 0%,#4b39f0 100%);box-shadow:0 12px 26px rgba(82,63,240,.22);color:#fff}
@media (max-width:860px){.performance-types-page{padding:0}.performance-types-header{flex-direction:column;align-items:stretch}.performance-types-add-btn{width:100%;justify-content:center}.performance-types-filters{padding:18px 16px 14px}.performance-types-search-wrap{max-width:none;flex:1 1 auto}.performance-types-table{min-width:860px}}
@media (max-width:640px){.performance-types-modal{padding:10px}.performance-types-modal-dialog{width:100%}}
</style>

<div class="performance-types-page">
    <div class="performance-types-header">
        <h1>Jenis Kinerja</h1>
        <button type="button" class="performance-types-add-btn" data-performance-open>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
            <span>Tambah</span>
        </button>
    </div>

    <div class="performance-types-shell">
        <form class="performance-types-filters" method="get" action="<?php echo e($baseUrl); ?>">
            <input type="hidden" name="route" value="performance-types">
            <div class="performance-types-search-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input class="performance-types-search" type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search...">
            </div>
            <button class="performance-types-search-btn" type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
            </button>
        </form>

        <div class="performance-types-table-wrap">
            <table class="performance-types-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kinerja</th>
                        <th>Bobot Penilaian</th>
                        <th>Detail</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($rows): ?>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td class="performance-types-index"><?php echo e((string) ($index + 1)); ?>.</td>
                                <td class="performance-types-name"><?php echo nl2br(e($row['performance_name'] ?? '-')); ?></td>
                                <td><span class="performance-types-weight <?php echo e($row['weight_class'] ?? 'positive'); ?>"><?php echo e($row['weight_label'] ?? '0'); ?></span></td>
                                <td class="performance-types-detail"><?php echo e($row['detail_preview'] ?? '-'); ?></td>
                                <td>
                                    <div class="performance-types-actions">
                                        <a class="performance-types-icon-link" href="<?php echo e($baseUrl); ?>?edit=<?php echo e((string) ($row['id'] ?? 0)); ?>&modal=edit" aria-label="Edit">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4l10-10-4-4L4 16v4Z"></path><path d="m13 7 4 4"></path></svg>
                                        </a>
                                        <form method="post" action="<?php echo e($deleteAction); ?>" onsubmit="return confirm('Hapus jenis kinerja ini?');">
                                            <input type="hidden" name="id" value="<?php echo e((string) ($row['id'] ?? 0)); ?>">
                                            <button type="submit" class="performance-types-icon-btn" aria-label="Hapus">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16"></path><path d="M9 7V5h6v2"></path><path d="M8 7v12"></path><path d="M16 7v12"></path><path d="M6 7l1 13h10l1-13"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="performance-types-empty">
                                <strong>Belum ada jenis kinerja.</strong>
                                Tambahkan data jenis kinerja baru menggunakan tombol Tambah.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="performance-types-modal<?php echo $openModal ? ' open' : ''; ?>" data-performance-modal>
    <div class="performance-types-modal-backdrop" data-performance-close></div>
    <div class="performance-types-modal-dialog">
        <div class="performance-types-modal-header">
            <h2><?php echo $isEditing ? 'Edit Jenis Kinerja' : 'Tambah Jenis Kinerja'; ?></h2>
            <button type="button" class="performance-types-modal-close" data-performance-close>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12"></path><path d="m18 6-12 12"></path></svg>
            </button>
        </div>
        <form class="performance-types-modal-form" method="post" action="<?php echo e($formAction); ?>">
            <input type="hidden" name="id" value="<?php echo e((string) $formValues['id']); ?>">
            <div class="performance-types-modal-field">
                <label>Nama Kinerja</label>
                <input type="text" name="performance_name" placeholder="Contoh: Telat Presensi" value="<?php echo e($formValues['performance_name']); ?>" required>
            </div>
            <div class="performance-types-modal-field">
                <label>Bobot Penilaian</label>
                <input type="text" name="weight_score" placeholder="Contoh: -10 atau 10" value="<?php echo e($formValues['weight_score']); ?>" required>
            </div>
            <div class="performance-types-modal-field">
                <label>Detail Informasi</label>
                <textarea name="detail_information" placeholder="Keterangan mengenai kinerja..."><?php echo e($formValues['detail_information']); ?></textarea>
            </div>
            <div class="performance-types-modal-actions">
                <button type="button" class="performance-types-modal-btn light" data-performance-close>Batal</button>
                <button type="submit" class="performance-types-modal-btn primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
(function(){
    var modal = document.querySelector('[data-performance-modal]');
    if (!modal) return;
    var openers = document.querySelectorAll('[data-performance-open]');
    var closers = document.querySelectorAll('[data-performance-close]');
    openers.forEach(function(btn){
        btn.addEventListener('click', function(){ modal.classList.add('open'); });
    });
    closers.forEach(function(btn){
        btn.addEventListener('click', function(){
            modal.classList.remove('open');
            if (window.location.search.indexOf('modal=') !== -1 || window.location.search.indexOf('edit=') !== -1) {
                window.location.href = <?php echo json_encode($baseUrl); ?>;
            }
        });
    });
})();
</script>
