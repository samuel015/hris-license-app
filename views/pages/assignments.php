<style>
.assignments-page{display:grid;gap:22px;max-width:1280px}
.assignments-page-header{display:flex;align-items:center;justify-content:space-between;gap:18px}
.assignments-page-header h1{margin:0;font-size:18px;font-weight:800;letter-spacing:-.02em;color:#17233a}
.assignments-add-btn{height:38px;padding:0 16px;border:none;border-radius:13px;background:linear-gradient(135deg,#6557ff 0%,#4a3af0 100%);box-shadow:0 10px 20px rgba(82,63,240,.18);color:#fff;font-size:12px;font-weight:800;display:inline-flex;align-items:center;gap:7px;cursor:pointer}
.assignments-add-btn span:first-child{font-size:14px;line-height:1}
.assignments-shell{background:#fff;border:1px solid #e5ebf3;border-radius:22px;overflow:hidden}
.assignments-filters{display:flex;align-items:center;gap:8px;padding:16px 18px;border-bottom:1px solid #eef3f8}
.assignments-filter-input input{height:36px;width:190px;border:1px solid #d9e1ec;background:#f9fbff;border-radius:12px;padding:0 14px;font-size:13px;color:#64748b;outline:none}
.assignments-search-btn{width:36px;height:36px;border:1px solid #d9e1ec;border-radius:12px;background:#fbfdff;display:grid;place-items:center;color:#7385a2;cursor:pointer;flex:0 0 36px}
.assignments-search-btn svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.assignments-table-wrap{overflow-x:auto;overflow-y:hidden}
.assignments-table{width:100%;min-width:970px;table-layout:fixed;border-collapse:separate;border-spacing:0}
.assignments-table col.col-no{width:56px}
.assignments-table col.col-number{width:150px}
.assignments-table col.col-date{width:96px}
.assignments-table col.col-employee{width:150px}
.assignments-table col.col-title{width:110px}
.assignments-table col.col-detail{width:160px}
.assignments-table col.col-progress{width:210px}
.assignments-table col.col-status{width:120px}
.assignments-table thead th{padding:12px 16px;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#97a6bc;text-align:left;border-bottom:1px solid #edf2f8;white-space:nowrap}
.assignments-table tbody td{padding:14px 16px;font-size:12px;color:#1f2c44;border-bottom:1px solid #f1f5fa;vertical-align:middle;white-space:nowrap}
.assignments-table tbody tr:last-child td{border-bottom:none}
.assignments-number{color:#5b52ff;text-decoration:none;font-weight:800;font-size:12px}
.assignments-ellipsis{overflow:hidden;text-overflow:ellipsis}
.assignments-progress-cell{display:flex;align-items:center;gap:8px;min-width:0}
.assignments-progress-bar{width:138px;height:6px;border-radius:999px;background:#ecefff;overflow:hidden}
.assignments-progress-bar span{display:block;height:100%;border-radius:999px;background:linear-gradient(90deg,#6557ff 0%,#5a52ff 100%)}
.assignments-progress-cell strong{font-size:10px;color:#66758b;min-width:32px}
.assignments-status-badge{display:inline-flex;align-items:center;min-height:22px;padding:0 10px;border-radius:999px;background:#f0edff;color:#5f56ff;font-size:9px;font-weight:800;letter-spacing:.09em;text-transform:uppercase}
.assignments-empty{text-align:center;padding:42px 20px;color:#97a6bc}
.assignments-table-wrap::-webkit-scrollbar{height:8px}
.assignments-table-wrap::-webkit-scrollbar-thumb{background:#b8beca;border-radius:999px}
.assignments-modal{position:fixed;inset:0;z-index:140;display:none}
.assignments-modal.open{display:block}
.assignment-modal-open{overflow:hidden}
.assignments-modal-backdrop{position:absolute;inset:0;background:rgba(15,23,42,.28);backdrop-filter:blur(4px)}
.assignments-modal-dialog{position:relative;width:min(calc(100vw - 32px),500px);margin:48px auto;background:#fff;border-radius:22px;box-shadow:0 26px 60px rgba(15,23,42,.18);overflow:hidden}
.assignments-modal-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:18px 18px 16px;border-bottom:1px solid #edf2f8}
.assignments-modal-title-wrap{display:flex;align-items:flex-start;gap:12px}
.assignments-modal-badge{width:32px;height:32px;border-radius:50%;background:#f1efff;color:#6557ff;display:grid;place-items:center;flex-shrink:0}
.assignments-modal-badge svg,.assignments-modal-close svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.assignments-modal-title-wrap h3{margin:0;font-size:18px;line-height:1.2;color:#1c243b}
.assignments-modal-close{width:28px;height:28px;border:none;background:transparent;color:#9aa8bc;display:grid;place-items:center;cursor:pointer}
.assignments-modal-form{padding:18px;display:grid;gap:14px}
.assignments-modal-grid.two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.assignments-modal-field{display:grid;gap:8px}
.assignments-modal-field label{font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#8f9db3}
.assignments-modal-field input,.assignments-modal-field select,.assignments-modal-field textarea{width:100%;border:1px solid #dbe4f0;background:#f9fbff;border-radius:14px;padding:14px 16px;font-size:14px;color:#334155;outline:none}
.assignments-modal-field textarea{min-height:110px;resize:vertical}
.assignments-modal-actions{display:flex;justify-content:flex-end;gap:10px;padding-top:8px;border-top:1px solid #eef2f7}
.assignments-modal-btn{height:40px;padding:0 16px;border:none;border-radius:14px;font-size:13px;font-weight:800;cursor:pointer}
.assignments-modal-btn.light{background:#eef2f7;color:#5f6f86}
.assignments-modal-btn.primary{background:linear-gradient(135deg,#6557ff 0%,#4a3af0 100%);color:#fff;box-shadow:0 14px 24px rgba(82,63,240,.22)}
@media (max-width: 860px){
  .assignments-page-header{flex-direction:column;align-items:flex-start}
  .assignments-filters{flex-wrap:wrap}
  .assignments-filter-input{flex:1 1 calc(50% - 4px)}
  .assignments-filter-input input{width:100%}
  .assignments-modal-grid.two{grid-template-columns:1fr}
  .assignments-modal-dialog{width:min(calc(100vw - 16px),500px);margin:16px auto}
}
</style>
<?php
$rows = $assignmentRows ?? [];
$employees = $assignmentEmployees ?? [];
$filters = $assignmentFilters ?? ['start_date' => '', 'end_date' => ''];
$editRow = $assignmentEditRow ?? null;
$openModal = !empty($assignmentOpenModal);
$formAction = route_url('assignments/save');
?>
<div class="assignments-page">
    <div class="assignments-page-header">
        <div>
            <h1>Penugasan Kerja</h1>
        </div>
        <button type="button" class="assignments-add-btn" data-assignment-open>
            <span>+</span>
            <span>Tambah Penugasan</span>
        </button>
    </div>

    <div class="assignments-shell">
        <form class="assignments-filters" method="get" action="<?php echo e(route_url('assignments')); ?>">
            <input type="hidden" name="route" value="assignments">
            <div class="assignments-filter-input">
                <input type="date" name="start_date" value="<?php echo e($filters['start_date'] ?? ''); ?>" placeholder="Tanggal Mulai">
            </div>
            <div class="assignments-filter-input">
                <input type="date" name="end_date" value="<?php echo e($filters['end_date'] ?? ''); ?>" placeholder="Tanggal Akhir">
            </div>
            <button class="assignments-search-btn" type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
            </button>
        </form>

        <div class="assignments-table-wrap">
            <table class="assignments-table">
                <colgroup>
                    <col class="col-no">
                    <col class="col-number">
                    <col class="col-date">
                    <col class="col-employee">
                    <col class="col-title">
                    <col class="col-detail">
                    <col class="col-progress">
                    <col class="col-status">
                </colgroup>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Penugasan</th>
                        <th>Tanggal</th>
                        <th>Nama Pegawai</th>
                        <th>Judul</th>
                        <th>Rincian</th>
                        <th>Progress</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($rows): ?>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>
                                <td><a class="assignments-number" href="<?php echo e(route_url('assignments')); ?>?edit=<?php echo e($row['id']); ?>&modal=edit"><?php echo e($row['task_number']); ?></a></td>
                                <td><?php echo e(date('j/n/Y', strtotime((string) $row['task_date']))); ?></td>
                                <td class="assignments-ellipsis" title="<?php echo e($row['employee_display']); ?>"><?php echo e($row['employee_display']); ?></td>
                                <td class="assignments-ellipsis" title="<?php echo e($row['task_title']); ?>"><?php echo e($row['task_title']); ?></td>
                                <td class="assignments-ellipsis" title="<?php echo e($row['task_description'] ?: '-'); ?>"><?php echo e($row['task_description'] ?: '-'); ?></td>
                                <td>
                                    <div class="assignments-progress-cell">
                                        <div class="assignments-progress-bar"><span style="width: <?php echo e((string) $row['progress_value']); ?>%"></span></div>
                                        <strong><?php echo e((string) $row['progress_value']); ?>%</strong>
                                    </div>
                                </td>
                                <td><span class="assignments-status-badge"><?php echo e($row['status_label']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="assignments-empty">Belum ada data penugasan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="assignments-modal<?php echo $openModal ? ' open' : ''; ?>" data-assignment-modal>
    <div class="assignments-modal-backdrop" data-assignment-close></div>
    <div class="assignments-modal-dialog">
        <div class="assignments-modal-header">
            <div class="assignments-modal-title-wrap">
                <span class="assignments-modal-badge">
                    <svg viewBox="0 0 24 24"><path d="M4 12h16"></path><path d="M12 4v16"></path></svg>
                </span>
                <div>
                    <h3>Tambah Penugasan Baru</h3>
                </div>
            </div>
            <button type="button" class="assignments-modal-close" data-assignment-close>
                <svg viewBox="0 0 24 24"><path d="M6 6l12 12"></path><path d="M18 6 6 18"></path></svg>
            </button>
        </div>

        <form method="post" action="<?php echo e($formAction); ?>" class="assignments-modal-form">
            <input type="hidden" name="id" value="<?php echo e($editRow['id'] ?? ''); ?>">
            <div class="assignments-modal-grid two">
                <div class="assignments-modal-field">
                    <label>Karyawan</label>
                    <select name="employee_id">
                        <option value="">-- Pilih Karyawan --</option>
                        <?php foreach ($employees as $employee): ?>
                            <option value="<?php echo e($employee['id']); ?>" <?php echo ((int) ($editRow['employee_id'] ?? 0) === (int) $employee['id']) ? 'selected' : ''; ?>><?php echo e($employee['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="employee_name" value="<?php echo e($editRow['employee_name'] ?? ''); ?>">
                </div>
                <div class="assignments-modal-field">
                    <label>Nomor Penugasan</label>
                    <input type="text" name="task_number" value="<?php echo e($editRow['task_number'] ?? ''); ?>" placeholder="Contoh: PK-2026-003" required>
                </div>
            </div>
            <div class="assignments-modal-grid two">
                <div class="assignments-modal-field">
                    <label>Tanggal</label>
                    <input type="date" name="task_date" value="<?php echo e($editRow['task_date'] ?? date('Y-m-d')); ?>" required>
                </div>
                <div class="assignments-modal-field">
                    <label>Judul Tugas</label>
                    <input type="text" name="task_title" value="<?php echo e($editRow['task_title'] ?? ''); ?>" required>
                </div>
            </div>
            <div class="assignments-modal-field">
                <label>Rincian / Deskripsi</label>
                <textarea name="task_description"><?php echo e($editRow['task_description'] ?? ''); ?></textarea>
            </div>
            <input type="hidden" name="status" value="<?php echo e($editRow['status'] ?? 'in progress'); ?>">
            <input type="hidden" name="progress" value="<?php echo e((string) ($editRow['progress'] ?? 0)); ?>">
            <div class="assignments-modal-actions">
                <button type="button" class="assignments-modal-btn light" data-assignment-close>Batal</button>
                <button type="submit" class="assignments-modal-btn primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
(function(){
    const modal = document.querySelector('[data-assignment-modal]');
    if (!modal) return;
    const openBtn = document.querySelector('[data-assignment-open]');
    const open = () => document.body.classList.add('assignment-modal-open');
    const close = () => {
        document.body.classList.remove('assignment-modal-open');
        modal.classList.remove('open');
        if (window.location.search.includes('modal=')) {
            const url = new URL(window.location.href);
            url.searchParams.delete('modal');
            url.searchParams.delete('edit');
            window.history.replaceState({}, '', url.toString());
        }
    };
    if (modal.classList.contains('open')) {
        open();
    }
    openBtn && openBtn.addEventListener('click', function(){
        modal.classList.add('open');
        open();
    });
    modal.querySelectorAll('[data-assignment-close]').forEach(function(el){
        el.addEventListener('click', close);
    });
})();
</script>
