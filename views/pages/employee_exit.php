<?php
$rows = $rows ?? [];
$stats = $stats ?? ['total' => count($rows), 'pending' => 0, 'approved' => 0];
$employees = $employees ?? [];

if (!function_exists('employee_exit_date_label')) {
    function employee_exit_date_label($value)
    {
        if (empty($value)) {
            return '-';
        }
        $time = strtotime((string) $value);
        if (!$time) {
            return (string) $value;
        }
        return date('d', $time) . '<br>' . date('F', $time) . '<br>' . date('Y', $time);
    }
}
if (!function_exists('employee_exit_status_class')) {
    function employee_exit_status_class($status)
    {
        $status = strtolower((string) $status);
        if ($status === 'approved') {
            return 'approved';
        }
        if ($status === 'pending approval') {
            return 'pending';
        }
        return 'rejected';
    }
}
if (!function_exists('employee_exit_icon')) {
    function employee_exit_icon($name)
    {
        $icons = [
            'resignation' => '<svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.3"></circle><path d="M4.5 18c1.25-2.9 3.8-4.4 6.4-4.4"></path><path d="M16 8h5"></path><path d="M18.5 5.5v5"></path></svg>',
            'clock' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 8v4l2.8 1.8"></path></svg>',
            'check' => '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="m9.2 12 2 2 3.8-4"></path></svg>',
            'search' => '<svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>',
            'calendar' => '<svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="15" rx="2"></rect><path d="M8 3v4"></path><path d="M16 3v4"></path><path d="M4 10h16"></path></svg>',
            'eye' => '<svg viewBox="0 0 24 24"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>',
            'trash' => '<svg viewBox="0 0 24 24"><path d="M4 7h16"></path><path d="M9 7V4h6v3"></path><path d="M7 7l1 12h8l1-12"></path></svg>',
            'plus' => '<svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>',
            'close' => '<svg viewBox="0 0 24 24"><path d="M6 6l12 12"></path><path d="M18 6 6 18"></path></svg>',
        ];
        return $icons[$name] ?? '';
    }
}
?>
<div class="employee-exit-page">
    <style>
        .employee-exit-page{display:grid;gap:24px}
        .employee-exit-header{display:flex;justify-content:space-between;align-items:flex-start;gap:18px}
        .employee-exit-heading h1{margin:0;font-size:52px;line-height:1.02;letter-spacing:-.04em;color:#111b38;font-weight:900}
        .employee-exit-heading p{margin:12px 0 0;font-size:16px;color:#66768f}
        .employee-exit-add{margin-top:14px;display:inline-flex;align-items:center;gap:10px;border:none;border-radius:999px;background:linear-gradient(135deg,#5f55ff,#4d38eb);box-shadow:0 18px 38px rgba(79,57,234,.25);color:#fff;padding:0 28px;height:56px;font-weight:800;font-size:20px;cursor:pointer}
        .employee-exit-add svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none;stroke-linecap:round;stroke-linejoin:round}
        .employee-exit-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
        .employee-exit-stat{background:#fff;border:1px solid #e9eef6;border-radius:34px;padding:26px 30px;display:flex;align-items:center;gap:22px;min-height:124px;box-shadow:0 12px 28px rgba(15,23,42,.05)}
        .employee-exit-stat-icon{width:58px;height:58px;border-radius:20px;display:grid;place-items:center;border:1px solid transparent}
        .employee-exit-stat-icon svg{width:30px;height:30px;stroke-width:1.8;fill:none;stroke-linecap:round;stroke-linejoin:round}
        .employee-exit-stat-icon.purple{background:#eef0ff;color:#5d54ff}
        .employee-exit-stat-icon.orange{background:#fff6e8;color:#e8951f}
        .employee-exit-stat-icon.green{background:#e9f9f0;color:#17a56d}
        .employee-exit-stat-meta{display:grid;gap:10px}
        .employee-exit-stat-meta span{font-size:13px;letter-spacing:.16em;text-transform:uppercase;color:#9aa8bf;font-weight:800}
        .employee-exit-stat-meta strong{font-size:52px;line-height:1;color:#111b38;font-weight:900;letter-spacing:-.05em}
        .employee-exit-board{background:#fff;border:1px solid #e7edf7;border-radius:38px;overflow:hidden;box-shadow:0 16px 34px rgba(15,23,42,.05)}
        .employee-exit-filters{display:grid;grid-template-columns:1.15fr 1fr 1fr;gap:22px;padding:30px 30px 12px}
        .employee-exit-filter{display:grid;gap:10px}
        .employee-exit-filter label{font-size:13px;letter-spacing:.16em;text-transform:uppercase;color:#99a9c0;font-weight:800}
        .employee-exit-input{min-height:52px;border:1px solid #dfe6f1;border-radius:999px;background:#fbfcff;display:flex;align-items:center;padding:0 16px;gap:12px}
        .employee-exit-input svg{width:18px;height:18px;stroke:#94a3ba;stroke-width:1.9;fill:none;stroke-linecap:round;stroke-linejoin:round;flex:0 0 auto}
        .employee-exit-input input{width:100%;border:none;background:transparent;outline:none;font-size:15px;color:#4e5d77;font-family:inherit}
        .employee-exit-meta{display:flex;justify-content:flex-end;padding:0 30px 18px;font-size:13px;font-weight:800;letter-spacing:.15em;text-transform:uppercase;color:#9aabbe}
        .employee-exit-table{width:100%;border-collapse:collapse}
        .employee-exit-table th{padding:18px 16px;border-top:1px solid #edf2f8;border-bottom:1px solid #edf2f8;font-size:13px;letter-spacing:.16em;text-transform:uppercase;color:#9aa8bf;font-weight:800;text-align:left;background:#fff}
        .employee-exit-table td{padding:22px 16px;border-bottom:1px solid #eff3f8;vertical-align:middle;font-size:15px;color:#3e4f69}
        .employee-exit-table tbody tr:hover{background:#fbfcff}
        .employee-exit-number{font-size:28px;font-weight:900;color:#d4dcea;letter-spacing:-.04em;width:52px}
        .employee-exit-person strong{display:block;font-size:16px;color:#19233f;font-weight:800}
        .employee-exit-person span{display:block;margin-top:4px;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#9aa8bf;font-weight:800}
        .employee-exit-date{font-weight:800;color:#30415e;line-height:1.28}
        .employee-exit-reason{max-width:170px;color:#5e6f89}
        .employee-exit-file{max-width:290px;word-break:break-word;color:#566884;font-weight:700}
        .employee-exit-status{display:inline-flex;align-items:center;padding:7px 14px;border-radius:999px;font-size:12px;letter-spacing:.14em;text-transform:uppercase;font-weight:900}
        .employee-exit-status.approved{background:#eaf9ef;color:#18a467}
        .employee-exit-status.pending{background:#fff7e8;color:#d8911d}
        .employee-exit-status.rejected{background:#ffecef;color:#ec4c70}
        .employee-exit-actions{display:flex;align-items:center;gap:10px}
        .employee-exit-icon-btn{width:34px;height:34px;border:none;border-radius:50%;display:grid;place-items:center;cursor:pointer;text-decoration:none}
        .employee-exit-icon-btn svg{width:16px;height:16px;stroke-width:1.9;fill:none;stroke-linecap:round;stroke-linejoin:round}
        .employee-exit-icon-btn.view{background:#eef5ff;color:#3f8bff}
        .employee-exit-icon-btn.delete{background:#ffecee;color:#ef4d72}
        .employee-exit-empty{padding:50px 20px;text-align:center;color:#8d9bb0;font-weight:700}
        .employee-exit-modal-backdrop{position:fixed;inset:0;background:rgba(15,23,42,.34);display:none;align-items:center;justify-content:center;padding:20px;z-index:9999;backdrop-filter:blur(3px)}
        .employee-exit-modal-backdrop.is-open{display:flex}
        .employee-exit-modal{width:min(620px,100%);background:#fff;border:1px solid #e8edf6;border-radius:30px;box-shadow:0 26px 60px rgba(15,23,42,.18);overflow:hidden}
        .employee-exit-modal-head{display:flex;align-items:center;justify-content:space-between;padding:22px 24px;border-bottom:1px solid #eef2f8}
        .employee-exit-modal-head h3{margin:0;font-size:26px;letter-spacing:-.03em;color:#111b38;font-weight:900}
        .employee-exit-modal-close{width:40px;height:40px;border:none;border-radius:50%;background:#f4f7fb;color:#98a6be;display:grid;place-items:center;cursor:pointer}
        .employee-exit-modal-close svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none;stroke-linecap:round;stroke-linejoin:round}
        .employee-exit-modal-body{padding:24px;display:grid;gap:18px;max-height:min(84vh,760px);overflow:auto}
        .employee-exit-modal-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px 18px}
        .employee-exit-modal-field{display:grid;gap:10px}
        .employee-exit-modal-field.full{grid-column:1/-1}
        .employee-exit-modal-field label{font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#9aa9bf;font-weight:900}
        .employee-exit-modal-shell{min-height:50px;border:1px solid #dfe5f0;border-radius:18px;background:#fbfcff;display:flex;align-items:center;padding:0 14px;gap:10px}
        .employee-exit-modal-shell input,.employee-exit-modal-shell select,.employee-exit-modal-shell textarea{width:100%;border:none;background:transparent;outline:none;font-size:15px;font-family:inherit;color:#41516d}
        .employee-exit-modal-shell textarea{padding:12px 0;min-height:90px;resize:vertical}
        .employee-exit-modal-shell.is-textarea{height:auto}
        .employee-exit-modal-actions{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .employee-exit-modal-btn{height:52px;border-radius:999px;border:1px solid #dce4ef;background:#fff;font-size:16px;font-weight:800;color:#55637c;cursor:pointer}
        .employee-exit-modal-btn.primary{background:linear-gradient(135deg,#5f55ff,#4d38eb);border:none;color:#fff;box-shadow:0 16px 32px rgba(79,57,234,.24)}
        .employee-exit-flash{padding:14px 18px;border-radius:18px;font-weight:700}
        .employee-exit-flash.success{background:#ebf9f1;color:#14805a;border:1px solid #d2f0e0}
        .employee-exit-flash.error{background:#fff1f2;color:#c13d5a;border:1px solid #ffd8df}
        @media (max-width: 1200px){.employee-exit-stats{grid-template-columns:1fr}.employee-exit-filters{grid-template-columns:1fr}.employee-exit-meta{justify-content:flex-start}.employee-exit-board{overflow:auto}.employee-exit-table{min-width:1020px}}
        @media (max-width: 840px){.employee-exit-header{flex-direction:column}.employee-exit-heading h1{font-size:40px}.employee-exit-modal-grid,.employee-exit-modal-actions{grid-template-columns:1fr}}
    </style>

    <?php if ($message = flash('success')): ?>
        <div class="employee-exit-flash success"><?php echo e($message); ?></div>
    <?php endif; ?>
    <?php if ($message = flash('error')): ?>
        <div class="employee-exit-flash error"><?php echo e($message); ?></div>
    <?php endif; ?>

    <div class="employee-exit-header">
        <div class="employee-exit-heading">
            <h1>Pegawai Keluar</h1>
            <p>Manage employee resignations and offboarding processes.</p>
        </div>
        <button class="employee-exit-add" type="button" data-open-exit-modal>
            <?php echo employee_exit_icon('plus'); ?>
            <span>Tambah</span>
        </button>
    </div>

    <div class="employee-exit-stats">
        <div class="employee-exit-stat">
            <div class="employee-exit-stat-icon purple"><?php echo employee_exit_icon('resignation'); ?></div>
            <div class="employee-exit-stat-meta"><span>Total Resignations</span><strong><?php echo e((string) $stats['total']); ?></strong></div>
        </div>
        <div class="employee-exit-stat">
            <div class="employee-exit-stat-icon orange"><?php echo employee_exit_icon('clock'); ?></div>
            <div class="employee-exit-stat-meta"><span>Pending Approval</span><strong><?php echo e((string) $stats['pending']); ?></strong></div>
        </div>
        <div class="employee-exit-stat">
            <div class="employee-exit-stat-icon green"><?php echo employee_exit_icon('check'); ?></div>
            <div class="employee-exit-stat-meta"><span>Approved</span><strong><?php echo e((string) $stats['approved']); ?></strong></div>
        </div>
    </div>

    <div class="employee-exit-board">
        <form class="employee-exit-filters" method="get" action="index.php">
            <input type="hidden" name="route" value="employee-exit">
            <div class="employee-exit-filter">
                <label>Nama Pegawai</label>
                <div class="employee-exit-input">
                    <?php echo employee_exit_icon('search'); ?>
                    <input type="text" name="search" value="<?php echo e($search ?? ''); ?>" placeholder="Search employee...">
                </div>
            </div>
            <div class="employee-exit-filter">
                <label>Tanggal Mulai</label>
                <div class="employee-exit-input">
                    <?php echo employee_exit_icon('calendar'); ?>
                    <input type="date" name="start_date" value="<?php echo e($startDate ?? ''); ?>">
                </div>
            </div>
            <div class="employee-exit-filter">
                <label>Tanggal Akhir</label>
                <div class="employee-exit-input">
                    <?php echo employee_exit_icon('calendar'); ?>
                    <input type="date" name="end_date" value="<?php echo e($endDate ?? ''); ?>">
                </div>
            </div>
        </form>
        <div class="employee-exit-meta">Showing <?php echo e((string) count($rows)); ?> of <?php echo e((string) count($rows)); ?> records</div>
        <div style="overflow:auto;">
            <table class="employee-exit-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pegawai</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Alasan</th>
                        <th>File</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $index => $row): ?>
                    <tr>
                        <td class="employee-exit-number"><?php echo e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></td>
                        <td>
                            <div class="employee-exit-person">
                                <strong><?php echo e($row['employee_name'] ?? '-'); ?></strong>
                                <?php if (!empty($row['employee_job'])): ?><span><?php echo e($row['employee_job']); ?></span><?php endif; ?>
                            </div>
                        </td>
                        <td class="employee-exit-date"><?php echo employee_exit_date_label($row['exit_date'] ?? null); ?></td>
                        <td><strong><?php echo e($row['exit_type'] ?? '-'); ?></strong></td>
                        <td class="employee-exit-reason"><?php echo e($row['reason'] ?? '-'); ?></td>
                        <td class="employee-exit-file"><?php echo e($row['file_name'] ?? '-'); ?></td>
                        <td><span class="employee-exit-status <?php echo e(employee_exit_status_class($row['status'] ?? '')); ?>"><?php echo e(strtoupper((string) ($row['status'] ?? '-'))); ?></span></td>
                        <td>
                            <div class="employee-exit-actions">
                                <a class="employee-exit-icon-btn view" href="#" title="Lihat"><?php echo employee_exit_icon('eye'); ?></a>
                                <form method="post" action="index.php?route=employee-exit/delete" onsubmit="return confirm('Hapus data pegawai keluar ini?')">
                                    <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                                    <button type="submit" class="employee-exit-icon-btn delete" title="Hapus"><?php echo employee_exit_icon('trash'); ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (!$rows): ?>
                    <tr><td colspan="8" class="employee-exit-empty">Belum ada data pegawai keluar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="employee-exit-modal-backdrop" id="employeeExitModal" aria-hidden="true">
        <div class="employee-exit-modal" role="dialog" aria-modal="true" aria-labelledby="employeeExitModalTitle">
            <div class="employee-exit-modal-head">
                <h3 id="employeeExitModalTitle">Tambah Pegawai Keluar</h3>
                <button class="employee-exit-modal-close" type="button" data-close-exit-modal aria-label="Tutup"><?php echo employee_exit_icon('close'); ?></button>
            </div>
            <form class="employee-exit-modal-body" method="post" action="index.php?route=employee-exit/save" enctype="multipart/form-data">
                <div class="employee-exit-modal-grid">
                    <div class="employee-exit-modal-field full">
                        <label>Pegawai *</label>
                        <div class="employee-exit-modal-shell">
                            <select name="user_id" required>
                                <option value="">Pilih pegawai...</option>
                                <?php foreach ($employees as $employee): ?>
                                <option value="<?php echo e($employee['id']); ?>"><?php echo e($employee['name']); ?><?php echo !empty($employee['jabatan_name']) ? ' - ' . e($employee['jabatan_name']) : ''; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="employee-exit-modal-field">
                        <label>Tanggal</label>
                        <div class="employee-exit-modal-shell"><input type="date" name="exit_date" value="<?php echo e(date('Y-m-d')); ?>"></div>
                    </div>
                    <div class="employee-exit-modal-field">
                        <label>Jenis</label>
                        <div class="employee-exit-modal-shell">
                            <select name="exit_type">
                                <option value="Mengundurkan Diri">Mengundurkan Diri</option>
                                <option value="PHK">PHK</option>
                                <option value="Selesai Kontrak">Selesai Kontrak</option>
                                <option value="Mutasi">Mutasi</option>
                            </select>
                        </div>
                    </div>
                    <div class="employee-exit-modal-field full">
                        <label>File</label>
                        <div class="employee-exit-modal-shell"><input type="file" name="file_exit" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"></div>
                    </div>
                    <div class="employee-exit-modal-field full">
                        <label>Status</label>
                        <div class="employee-exit-modal-shell">
                            <select name="status">
                                <option value="pending approval">Pending Approval</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="employee-exit-modal-field full">
                        <label>Alasan</label>
                        <div class="employee-exit-modal-shell is-textarea"><textarea name="reason" placeholder="Tulis alasan pegawai keluar..."></textarea></div>
                    </div>
                </div>
                <div class="employee-exit-modal-actions">
                    <button class="employee-exit-modal-btn" type="button" data-close-exit-modal>Batal</button>
                    <button class="employee-exit-modal-btn primary" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function(){
        var modal = document.getElementById('employeeExitModal');
        var openBtn = document.querySelector('[data-open-exit-modal]');
        if (!modal || !openBtn) return;
        function openModal(){ modal.classList.add('is-open'); document.body.style.overflow='hidden'; }
        function closeModal(){ modal.classList.remove('is-open'); document.body.style.overflow=''; }
        openBtn.addEventListener('click', function(e){ e.preventDefault(); openModal(); });
        modal.querySelectorAll('[data-close-exit-modal]').forEach(function(el){ el.addEventListener('click', closeModal); });
        modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });
    });
    </script>
</div>
