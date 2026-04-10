<style>
.visits-page{display:flex;flex-direction:column;gap:22px;padding:10px 4px 0}
.visits-card{background:#fff;border:1px solid #e8edf5;border-radius:26px;box-shadow:0 14px 32px rgba(21,34,72,.06)}
.visits-header{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:6px}
.visits-header h1{margin:0;font-size:22px;line-height:1.1;color:#0f1f3d}
.visits-header p{margin:8px 0 0;color:#94a3bd;font-size:13px}
.visits-actions{display:flex;gap:10px;align-items:center}
.visits-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:40px;padding:0 18px;border-radius:14px;border:none;font-weight:700;font-size:14px;text-decoration:none;cursor:pointer;box-shadow:0 10px 20px rgba(17,24,39,.08)}
.visits-btn svg{width:16px;height:16px;stroke:currentColor;stroke-width:2;fill:none}
.visits-btn-export{background:#62c269;color:#fff}
.visits-btn-add{background:linear-gradient(135deg,#6557ff,#4c35f2);color:#fff}
.visits-shell{padding:22px 22px 16px}
.visits-filters{display:grid;grid-template-columns:minmax(220px,1.2fr) minmax(150px,.8fr) minmax(150px,.8fr) 54px;gap:12px;align-items:center;margin-bottom:18px}
.visits-field,.visits-search-btn{height:36px;border:1px solid #d7dfeb;background:#fff;border-radius:14px}
.visits-field{padding:0 14px;font-size:13px;color:#253858;width:100%}
.visits-search-btn{display:flex;align-items:center;justify-content:center;background:#fff;color:#5d6b82;box-shadow:0 10px 18px rgba(30,41,59,.05)}
.visits-search-btn svg{width:18px;height:18px;stroke:currentColor;stroke-width:2;fill:none}
.visits-table-wrap{overflow-x:auto;padding-bottom:6px}
.visits-table{width:100%;min-width:860px;border-collapse:separate;border-spacing:0}
.visits-table th{font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#92a0b8;font-weight:800;padding:18px 18px 14px;text-align:left;border-top:1px solid #eef2f8;border-bottom:1px solid #eef2f8;white-space:nowrap}
.visits-table td{padding:16px 18px;border-bottom:1px solid #eef2f8;color:#1d2b45;font-size:14px;vertical-align:top}
.visits-table tbody tr:last-child td{border-bottom:none}
.visits-status{display:inline-flex;align-items:center;min-height:24px;padding:0 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;background:#eeebff;color:#635bff}
.visits-empty{padding:36px 20px;text-align:center;color:#8190a8}
.visits-empty strong{display:block;color:#1d2b45;font-size:17px;margin-bottom:6px}
.visits-mini{color:#6f7e97;font-weight:600}
@media (max-width: 900px){.visits-header{flex-direction:column;align-items:stretch}.visits-actions{justify-content:flex-start}.visits-filters{grid-template-columns:1fr 1fr}.visits-search-btn{width:54px}.visits-shell{padding:18px 16px 14px}}
@media (max-width: 640px){.visits-page{padding:0}.visits-filters{grid-template-columns:1fr}.visits-search-btn{width:100%}.visits-actions{flex-wrap:wrap}.visits-btn{width:100%}}
</style>

<?php
$entries = $entries ?? [];
$employees = $employees ?? [];
$employeeId = (int) ($employeeId ?? 0);
$startDate = (string) ($startDate ?? '');
$endDate = (string) ($endDate ?? '');
?>

<div class="visits-page">
    <div class="visits-header">
        <div>
            <h1>Kunjungan</h1>
            <p>Data kunjungan lapangan dan aktivitas visit pegawai.</p>
        </div>
        <div class="visits-actions">
            <a class="visits-btn visits-btn-export" href="index.php?route=visits&amp;export=csv&amp;employee_id=<?php echo e((string) $employeeId); ?>&amp;start_date=<?php echo e($startDate); ?>&amp;end_date=<?php echo e($endDate); ?>">
                <svg viewBox="0 0 24 24"><path d="M12 3v11"></path><path d="m7 10 5 5 5-5"></path><path d="M4 20h16"></path></svg>
                Export Excel
            </a>
            <a class="visits-btn visits-btn-add" href="index.php?route=visits&amp;create=1">
                <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="visits-card visits-shell">
        <form method="get" action="index.php" class="visits-filters">
            <input type="hidden" name="route" value="visits">
            <select class="visits-field" name="employee_id">
                <option value="0">Pilih Pegawai</option>
                <?php foreach ($employees as $employee): ?>
                    <option value="<?php echo e((string) $employee['id']); ?>" <?php echo $employeeId === (int) $employee['id'] ? 'selected' : ''; ?>><?php echo e((string) $employee['label']); ?></option>
                <?php endforeach; ?>
            </select>
            <input class="visits-field" type="date" name="start_date" value="<?php echo e($startDate); ?>" placeholder="Tanggal Mulai">
            <input class="visits-field" type="date" name="end_date" value="<?php echo e($endDate); ?>" placeholder="Tanggal Akhir">
            <button class="visits-search-btn" type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
            </button>
        </form>

        <div class="visits-table-wrap">
            <table class="visits-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Visit In</th>
                        <th>Visit Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$entries): ?>
                        <tr>
                            <td colspan="6" class="visits-empty">
                                <strong>Belum ada data kunjungan.</strong>
                                <span>Gunakan tombol tambah untuk input Visit In baru.</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($entries as $index => $row): ?>
                            <tr>
                                <td><?php echo e((string) ($index + 1)); ?></td>
                                <td><strong><?php echo e((string) ($row['employee_name'] ?? '-')); ?></strong></td>
                                <td><?php echo e((string) ($row['visit_date'] ?? '-')); ?></td>
                                <td class="visits-mini"><?php echo e((string) ($row['visit_in_at'] ?? '-')); ?></td>
                                <td class="visits-mini"><?php echo e((string) ($row['visit_out_at'] ?: '-')); ?></td>
                                <td><span class="visits-status"><?php echo e(strtoupper((string) ($row['status'] ?? 'berlangsung'))); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
