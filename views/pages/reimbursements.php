<?php
$rows = $reimbursementRows ?? [];
$summary = $reimbursementSummary ?? ['total_reimbursement' => 0, 'total_sisa' => 0, 'waiting_approval' => 0];
$search = (string) ($reimbursementSearch ?? '');
$baseUrl = route_url('reimbursements');
$buildUrl = static function (array $extra = []) use ($search): string {
    $params = array_merge([
        'route' => 'reimbursements',
        'q' => $search,
    ], $extra);
    return 'index.php?' . http_build_query($params);
};
$fmt = static function ($amount): string {
    return 'Rp ' . number_format((int) $amount, 0, ',', '.');
};
$badgeClass = static function ($status): string {
    $status = strtolower(trim((string) $status));
    if ($status === 'disetujui' || $status === 'dibayar') {
        return 'reimb-badge reimb-badge-green';
    }
    if ($status === 'ditolak') {
        return 'reimb-badge reimb-badge-red';
    }
    return 'reimb-badge reimb-badge-orange';
};
?>
<style>
.reimb-shell{display:flex;flex-direction:column;gap:18px}
.reimb-head{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;background:#fff;border:1px solid #e8eef6;border-radius:32px;padding:26px 28px;box-shadow:0 18px 34px rgba(15,23,42,.06)}
.reimb-head-main{display:flex;align-items:center;gap:18px}
.reimb-head-icon{width:44px;height:44px;border-radius:16px;background:linear-gradient(180deg,#5c4cff 0%,#4837f4 100%);display:flex;align-items:center;justify-content:center;box-shadow:0 14px 24px rgba(76,55,244,.22);color:#fff}
.reimb-head-icon svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.reimb-head-copy h1{margin:0;font-size:22px;line-height:1.1;font-weight:900;letter-spacing:-.03em;color:#15253d}
.reimb-head-copy p{margin:5px 0 0;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#95a4bb}
.reimb-head-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.reimb-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:42px;padding:0 22px;border:none;border-radius:16px;text-decoration:none;font-size:14px;font-weight:800;letter-spacing:-.01em;cursor:pointer}
.reimb-btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.reimb-btn-export{background:#0cc17a;color:#fff;box-shadow:0 12px 24px rgba(12,193,122,.2)}
.reimb-btn-add{background:#0f1d42;color:#fff;box-shadow:0 12px 24px rgba(15,29,66,.2)}
.reimb-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.reimb-stat{background:#fff;border:1px solid #e8eef6;border-radius:26px;padding:20px 22px;display:flex;align-items:center;gap:16px;box-shadow:0 14px 28px rgba(15,23,42,.05)}
.reimb-stat-icon{width:48px;height:48px;border-radius:18px;display:flex;align-items:center;justify-content:center}
.reimb-stat-icon svg{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.reimb-stat-purple{background:#eef0ff;color:#5b4cff}
.reimb-stat-green{background:#eefbf4;color:#10b871}
.reimb-stat-orange{background:#fff7e8;color:#f2a12f}
.reimb-stat-copy small{display:block;font-size:11px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;color:#9ba9bf}
.reimb-stat-copy strong{display:block;margin-top:4px;font-size:18px;font-weight:900;color:#17253d}
.reimb-card{background:#fff;border:1px solid #e8eef6;border-radius:28px;box-shadow:0 16px 30px rgba(15,23,42,.05);overflow:hidden}
.reimb-toolbar{padding:12px 14px 0}
.reimb-search{position:relative}
.reimb-search svg{position:absolute;left:15px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:#9eb0c9;fill:none;stroke-width:2}
.reimb-search input{width:100%;height:42px;border:1px solid #e1e9f4;border-radius:16px;background:#fbfdff;padding:0 16px 0 42px;font-size:14px;color:#31455f;outline:none;box-sizing:border-box}
.reimb-table-wrap{overflow:auto}
.reimb-table{width:100%;min-width:1220px;border-collapse:collapse}
.reimb-table th{padding:16px 14px;background:#fbfcff;border-top:1px solid #edf2f8;border-bottom:1px solid #edf2f8;font-size:10px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;color:#93a4bc;text-align:left;white-space:nowrap}
.reimb-table td{padding:16px 14px;border-bottom:1px solid #edf2f8;font-size:13px;color:#334860;vertical-align:top}
.reimb-no{font-weight:800;color:#9aaac0;width:48px}
.reimb-name{font-weight:800;color:#1c2b45;min-width:120px}
.reimb-status-cell{white-space:nowrap}
.reimb-badge{display:inline-flex;align-items:center;justify-content:center;padding:6px 10px;border-radius:999px;font-size:10px;font-weight:900;letter-spacing:.08em;text-transform:uppercase}
.reimb-badge-green{background:#e8fbf2;color:#0aa869}
.reimb-badge-orange{background:#fff4dd;color:#da9300}
.reimb-badge-red{background:#ffe8ec;color:#f05270}
.reimb-money{font-weight:800;color:#23334d;white-space:nowrap}
.reimb-file{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:12px;border:1px solid #e4ebf5;background:#fbfcff;color:#6e82a0;text-decoration:none}
.reimb-file svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2}
.reimb-empty{padding:70px 24px;text-align:center}
.reimb-empty-title{margin:0;font-size:30px;font-weight:900;letter-spacing:.06em;color:#d4dde9}
.reimb-empty-text{margin:8px 0 0;font-size:14px;font-weight:700;color:#9eb0c5}
.reimb-flash{display:flex;flex-direction:column;gap:10px}
.reimb-flash .alert{margin:0}
@media (max-width:1050px){.reimb-summary{grid-template-columns:1fr}.reimb-head{padding:22px}.reimb-head-actions{width:100%}.reimb-btn{flex:1 1 180px}}
</style>

<div class="reimb-shell">
  <div class="reimb-head">
    <div class="reimb-head-main">
      <div class="reimb-head-icon">
        <svg viewBox="0 0 24 24"><path d="M12 2v20"></path><path d="M17 5H9a3 3 0 0 0 0 6h6a3 3 0 0 1 0 6H6"></path></svg>
      </div>
      <div class="reimb-head-copy">
        <h1>Reimbursement</h1>
        <p>Kelola pengajuan reimbursement karyawan</p>
      </div>
    </div>
    <div class="reimb-head-actions">
      <a class="reimb-btn reimb-btn-export" href="<?php echo e($buildUrl(['export' => 'csv'])); ?>">
        <svg viewBox="0 0 24 24"><path d="M12 4v10"></path><path d="m8 10 4 4 4-4"></path><path d="M4 20h16"></path></svg>
        <span>Export Excel</span>
      </a>
      <a class="reimb-btn reimb-btn-add" href="index.php?route=reimbursements&amp;create=1">
        <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
        <span>Tambah Data</span>
      </a>
    </div>
  </div>

  <div class="reimb-summary">
    <div class="reimb-stat">
      <div class="reimb-stat-icon reimb-stat-purple">
        <svg viewBox="0 0 24 24"><path d="M12 2v20"></path><path d="M17 5H9a3 3 0 0 0 0 6h6a3 3 0 0 1 0 6H6"></path></svg>
      </div>
      <div class="reimb-stat-copy"><small>Total Reimbursement</small><strong><?php echo e($fmt($summary['total_reimbursement'] ?? 0)); ?></strong></div>
    </div>
    <div class="reimb-stat">
      <div class="reimb-stat-icon reimb-stat-green">
        <svg viewBox="0 0 24 24"><path d="M4 12h8"></path><path d="m8 8-4 4 4 4"></path><path d="M20 6h-8"></path><path d="m16 2 4 4-4 4"></path></svg>
      </div>
      <div class="reimb-stat-copy"><small>Total Sisa</small><strong><?php echo e($fmt($summary['total_sisa'] ?? 0)); ?></strong></div>
    </div>
    <div class="reimb-stat">
      <div class="reimb-stat-icon reimb-stat-orange">
        <svg viewBox="0 0 24 24"><path d="M12 6v6l4 2"></path><circle cx="12" cy="12" r="9"></circle></svg>
      </div>
      <div class="reimb-stat-copy"><small>Menunggu Approval</small><strong><?php echo e((string) ($summary['waiting_approval'] ?? 0)); ?></strong></div>
    </div>
  </div>

  <div class="reimb-flash">
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert alert-error"><?php echo e($message); ?></div><?php endif; ?>
  </div>

  <div class="reimb-card">
    <div class="reimb-toolbar">
      <form class="reimb-search" method="get" action="<?php echo e($baseUrl); ?>">
        <input type="hidden" name="route" value="reimbursements">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari nama pegawai, event pengajuan...">
      </form>
    </div>
    <div class="reimb-table-wrap">
      <table class="reimb-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Event</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Jumlah</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Partner</th>
            <th>Sisa</th>
            <th>File</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($rows): ?>
            <?php foreach ($rows as $index => $row): ?>
              <tr>
                <td class="reimb-no"><?php echo e((string) ($index + 1) . '.'); ?></td>
                <td><?php echo e(!empty($row['reimbursement_date']) ? date('j/n/Y', strtotime((string) $row['reimbursement_date'])) : '-'); ?></td>
                <td class="reimb-name"><?php echo e($row['employee_name'] ?? '-'); ?></td>
                <td><?php echo e(trim((string) ($row['event_name'] ?? '')) ?: '-'); ?></td>
                <td><?php echo e(trim((string) ($row['category_name'] ?? '')) ?: '-'); ?></td>
                <td class="reimb-status-cell"><span class="<?php echo e($badgeClass($row['status'] ?? '')); ?>"><?php echo e($row['status_label'] ?? '-'); ?></span></td>
                <td class="reimb-money"><?php echo e($row['amount_label'] ?? 'Rp 0'); ?></td>
                <td><?php echo e((string) ($row['qty'] ?? 0)); ?></td>
                <td class="reimb-money"><?php echo e($row['total_label'] ?? 'Rp 0'); ?></td>
                <td><?php echo e(trim((string) ($row['partner_names'] ?? '')) ?: '-'); ?></td>
                <td class="reimb-money"><?php echo e($row['remaining_label'] ?? 'Rp 0'); ?></td>
                <td>
                  <?php if (!empty($row['file_path'])): ?>
                    <a class="reimb-file" href="<?php echo e(asset((string) $row['file_path'])); ?>" target="_blank" rel="noopener">
                      <svg viewBox="0 0 24 24"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"></path><path d="M14 3v5h5"></path></svg>
                    </a>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="12" class="reimb-empty">
                <p class="reimb-empty-title">TIDAK ADA DATA</p>
                <p class="reimb-empty-text">Tidak ada data reimbursement</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
