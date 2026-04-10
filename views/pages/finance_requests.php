<?php
$financeRequestRows = $financeRequestRows ?? [];
$financeRequestFilters = $financeRequestFilters ?? ['q' => '', 'status' => 'all'];
$financeRequestStatusOptions = $financeRequestStatusOptions ?? ['all' => 'Semua Status'];
$flashSuccess = flash('success');
?>
<style>
.finance-requests-page{max-width:1220px;margin:0 auto;padding:26px 8px 36px;color:#21324b}
.finance-requests-hero{background:#fff;border:1px solid #e6edf5;border-radius:30px;padding:26px 28px;display:flex;justify-content:space-between;align-items:center;gap:22px;box-shadow:0 10px 30px rgba(27,39,94,.04)}
.finance-requests-hero-left{display:flex;align-items:center;gap:18px;min-width:0}
.finance-requests-icon{width:58px;height:58px;border-radius:22px;background:#0e1738;color:#6b64ff;display:flex;align-items:center;justify-content:center;box-shadow:0 14px 24px rgba(14,23,56,.18)}
.finance-requests-icon svg{width:28px;height:28px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.finance-requests-title{margin:0;font-size:24px;line-height:1.1;letter-spacing:-.03em;color:#14233d}
.finance-requests-subtitle{margin:6px 0 0;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#9aaaca}
.finance-requests-toolbar{display:flex;gap:12px;flex-wrap:wrap;align-items:center;justify-content:flex-end}
.finance-requests-search{display:flex;align-items:center;gap:10px;height:52px;min-width:220px;padding:0 16px;background:#f7f9fc;border:1px solid #edf2f7;border-radius:18px;color:#9aaaca}
.finance-requests-search svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.finance-requests-search input{border:none;background:transparent;outline:none;width:100%;font-size:14px;color:#314567}
.finance-requests-select{height:52px;min-width:156px;padding:0 42px 0 18px;border:1px solid #edf2f7;border-radius:18px;background:#fff;color:#21324b;font-size:14px;font-weight:700;outline:none;appearance:none;background-image:linear-gradient(45deg,transparent 50%,#6e7b97 50%),linear-gradient(135deg,#6e7b97 50%,transparent 50%);background-position:calc(100% - 18px) 23px,calc(100% - 12px) 23px;background-size:6px 6px,6px 6px;background-repeat:no-repeat}
.finance-requests-add{display:inline-flex;align-items:center;gap:10px;height:54px;padding:0 28px;border-radius:20px;background:#0e1738;color:#fff;font-size:16px;font-weight:800;text-decoration:none;box-shadow:0 18px 28px rgba(14,23,56,.18)}
.finance-requests-add svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2.2;stroke-linecap:round}
.finance-requests-table-card{margin-top:22px;background:#fff;border:1px solid #e6edf5;border-radius:30px;overflow:hidden;box-shadow:0 10px 30px rgba(27,39,94,.04)}
.finance-requests-table-wrap{overflow-x:auto}
.finance-requests-table{width:100%;min-width:980px;border-collapse:collapse}
.finance-requests-table thead th{padding:22px 22px;font-size:11px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#9aaaca;text-align:left;border-bottom:1px solid #edf2f7;white-space:nowrap}
.finance-requests-table tbody td{padding:22px;font-size:14px;color:#34496b;border-bottom:1px solid #eef3f8;vertical-align:middle}
.finance-requests-table tbody tr:last-child td{border-bottom:none}
.finance-requests-empty{padding:82px 20px 88px;text-align:center;color:#c4cfdf}
.finance-requests-empty-icon{width:56px;height:56px;border-radius:20px;margin:0 auto 18px;border:1px solid #edf2f7;display:flex;align-items:center;justify-content:center;font-size:32px;color:#d2dceb;background:#fafcff}
.finance-requests-empty-title{margin:0;font-size:30px;line-height:1;font-weight:900;letter-spacing:.08em;color:#d8e1ee}
.finance-requests-empty-sub{margin-top:8px;font-size:14px;color:#b7c4d7}
.finance-requests-no{width:62px;color:#7f91af;font-weight:800}
.finance-requests-number{font-weight:800;color:#5c59ff}
.finance-requests-total{font-weight:900;color:#132238;white-space:nowrap}
.finance-requests-badge{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap}
.finance-requests-badge-diajukan{background:#eef0ff;color:#5f58ff}
.finance-requests-badge-review{background:#fff4de;color:#f39b12}
.finance-requests-badge-disetujui{background:#e8fbf0;color:#0ea66c}
.finance-requests-badge-ditolak{background:#ffe9ec;color:#ff5470}
.finance-requests-flash{margin:0 0 18px;padding:16px 18px;border-radius:16px;background:#e8fbf0;color:#0d8b5d;border:1px solid #c9f2db;font-weight:700}
@media (max-width: 900px){
  .finance-requests-page{padding:18px 4px 26px}
  .finance-requests-hero{padding:22px 20px;align-items:flex-start;flex-direction:column}
  .finance-requests-toolbar{width:100%;justify-content:stretch}
  .finance-requests-search,.finance-requests-select,.finance-requests-add{width:100%}
}
</style>

<div class="finance-requests-page">
    <?php if ($flashSuccess): ?><div class="finance-requests-flash"><?php echo e($flashSuccess); ?></div><?php endif; ?>

    <div class="finance-requests-hero">
        <div class="finance-requests-hero-left">
            <div class="finance-requests-icon">
                <svg viewBox="0 0 24 24"><path d="M12 2v20"></path><path d="M17 6.5c0-1.38-2.24-2.5-5-2.5s-5 1.12-5 2.5 2.24 2.5 5 2.5 5 1.12 5 2.5-2.24 2.5-5 2.5-5 1.12-5 2.5 2.24 2.5 5 2.5 5-1.12 5-2.5"></path></svg>
            </div>
            <div>
                <h1 class="finance-requests-title">Pengajuan Keuangan</h1>
                <p class="finance-requests-subtitle">KELOLA &amp; PANTAU ALUR KAS PERUSAHAAN</p>
            </div>
        </div>

        <form method="get" action="<?php echo e(route_url('finance-requests')); ?>" class="finance-requests-toolbar">
            <div class="finance-requests-search">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="text" name="q" value="<?php echo e($financeRequestFilters['q'] ?? ''); ?>" placeholder="Cari pengajuan...">
            </div>
            <select name="status" class="finance-requests-select" onchange="this.form.submit()">
                <?php foreach ($financeRequestStatusOptions as $value => $label): ?>
                    <option value="<?php echo e($value); ?>" <?php echo (($financeRequestFilters['status'] ?? 'all') === $value) ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="finance-requests-add" style="border:none;cursor:pointer;display:none"></button>
            <a href="<?php echo e(route_url('finance-requests&create=1')); ?>" class="finance-requests-add">
                <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                Buat Pengajuan
            </a>
        </form>
    </div>

    <div class="finance-requests-table-card">
        <div class="finance-requests-table-wrap">
            <table class="finance-requests-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NOMOR PENGAJUAN</th>
                        <th>NAMA PEGAWAI</th>
                        <th>TANGGAL</th>
                        <th>ITEMS</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($financeRequestRows): ?>
                    <?php foreach ($financeRequestRows as $index => $row): ?>
                        <?php $statusClass = 'finance-requests-badge-' . strtolower(str_replace(' ', '-', (string) ($row['status'] ?? 'diajukan'))); ?>
                        <tr>
                            <td class="finance-requests-no"><?php echo e((string) ($index + 1)); ?></td>
                            <td class="finance-requests-number"><?php echo e($row['request_number'] ?? '-'); ?></td>
                            <td><?php echo e($row['employee_name'] ?? '-'); ?></td>
                            <td><?php echo e($row['request_date'] ?? '-'); ?></td>
                            <td><?php echo e((string) ($row['items_count'] ?? 0)); ?></td>
                            <td class="finance-requests-total">Rp <?php echo e(number_format((float) ($row['total_amount'] ?? 0), 0, ',', '.')); ?></td>
                            <td><span class="finance-requests-badge <?php echo e($statusClass); ?>"><?php echo e($row['status'] ?? '-'); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="finance-requests-empty">
                            <div class="finance-requests-empty-icon">!</div>
                            <h3 class="finance-requests-empty-title">TIDAK ADA DATA</h3>
                            <div class="finance-requests-empty-sub">Belum ada pengajuan keuangan yang tercatat</div>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
