<?php
$rows = $cashAdvanceRows ?? [];
$filters = $cashAdvanceFilters ?? ['q' => '', 'status' => 'all'];
$statusOptions = $cashAdvanceStatusOptions ?? ['all' => 'Semua Status'];
$baseUrl = route_url('cash-advance');
$buildUrl = static function (array $extra = []) use ($filters, $baseUrl): string {
    $params = array_merge([
        'route' => 'cash-advance',
        'q' => (string) ($filters['q'] ?? ''),
        'status' => (string) ($filters['status'] ?? 'all'),
    ], $extra);
    return 'index.php?' . http_build_query($params);
};
?>
<style>
.kasbon-shell{display:flex;flex-direction:column;gap:24px}
.kasbon-head{display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;background:#fff;border:1px solid #e9eef6;border-radius:30px;padding:24px 26px;box-shadow:0 16px 30px rgba(15,23,42,.06)}
.kasbon-head-main{display:flex;align-items:center;gap:18px}
.kasbon-head-icon{width:42px;height:42px;border-radius:16px;background:linear-gradient(180deg,#5c51ff 0%,#4838f4 100%);display:flex;align-items:center;justify-content:center;box-shadow:0 10px 24px rgba(82,74,245,.24);color:#fff}
.kasbon-head-icon svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.kasbon-head-copy h1{margin:0;font-size:23px;font-weight:900;letter-spacing:-.03em;color:#17253d}
.kasbon-head-copy p{margin:4px 0 0;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#8ea0b9}
.kasbon-toolbar{display:grid;grid-template-columns:minmax(220px,1fr) auto auto auto;gap:12px;align-items:center}
.kasbon-search{position:relative;min-width:210px}
.kasbon-search svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:#a4b2c8;fill:none;stroke-width:2}
.kasbon-control{height:40px;border:1px solid #e5ecf5;background:#f8fbff;border-radius:16px;padding:0 14px;font-size:13px;color:#324761;outline:none;box-sizing:border-box;width:100%}
.kasbon-search .kasbon-control{padding-left:40px}
.kasbon-status{min-width:150px;font-weight:700}
.kasbon-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:40px;padding:0 20px;border-radius:16px;text-decoration:none;border:none;cursor:pointer;font-size:13px;font-weight:800;letter-spacing:-.01em}
.kasbon-btn svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.kasbon-btn-export{background:#0cc17a;color:#fff;box-shadow:0 10px 24px rgba(12,193,122,.18)}
.kasbon-btn-add{background:#0f1d42;color:#fff;box-shadow:0 10px 24px rgba(15,29,66,.18)}
.kasbon-card{background:#fff;border:1px solid #e9eef6;border-radius:32px;box-shadow:0 16px 30px rgba(15,23,42,.06);overflow:hidden}
.kasbon-table-wrap{overflow:auto}
.kasbon-table{width:100%;min-width:880px;border-collapse:collapse}
.kasbon-table th{padding:18px 22px;background:#fbfcff;border-bottom:1px solid #edf2f8;font-size:11px;font-weight:900;letter-spacing:.14em;text-transform:uppercase;color:#8fa0ba;text-align:left;white-space:nowrap}
.kasbon-table td{padding:18px 22px;border-bottom:1px solid #edf2f8;font-size:14px;color:#324761;vertical-align:top}
.kasbon-no{width:54px;font-weight:800;color:#9aabc2}
.kasbon-name{font-weight:800;color:#21324b;min-width:180px}
.kasbon-date{min-width:118px;font-weight:700;color:#445975}
.kasbon-total{font-weight:900;color:#1a2b48;white-space:nowrap}
.kasbon-purpose{min-width:220px;color:#69819d}
.kasbon-empty{padding:72px 24px;text-align:center}
.kasbon-empty-icon{width:58px;height:58px;border-radius:18px;margin:0 auto 16px;background:#f5f8fc;border:1px solid #ecf1f7;display:flex;align-items:center;justify-content:center;color:#d1dae8}
.kasbon-empty-icon svg{width:28px;height:28px;stroke:currentColor;fill:none;stroke-width:2}
.kasbon-empty-title{margin:0;font-size:34px;line-height:1;font-weight:900;letter-spacing:.04em;color:#d6dfec}
.kasbon-empty-text{margin:8px 0 0;font-size:14px;color:#9cadc2;font-weight:700}
.kasbon-flashes{display:flex;flex-direction:column;gap:10px}
.kasbon-flashes .alert{margin:0}
@media (max-width:1100px){.kasbon-toolbar{grid-template-columns:1fr 1fr;}.kasbon-btn{width:100%}}
@media (max-width:700px){.kasbon-head{padding:20px}.kasbon-head-main{align-items:flex-start}.kasbon-toolbar{grid-template-columns:1fr}.kasbon-head-copy h1{font-size:20px}}
</style>

<div class="kasbon-shell">
  <div class="kasbon-head">
    <div class="kasbon-head-main">
      <div class="kasbon-head-icon">
        <svg viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="12" rx="2"></rect><path d="M7 12h4"></path><path d="M15 10h2"></path><path d="M15 14h3"></path></svg>
      </div>
      <div class="kasbon-head-copy">
        <h1>Data Kasbon Pegawai</h1>
        <p>Sertakan rincian kasbon pegawai</p>
      </div>
    </div>

    <form class="kasbon-toolbar" method="get" action="<?php echo e($baseUrl); ?>">
      <input type="hidden" name="route" value="cash-advance">
      <label class="kasbon-search">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
        <input class="kasbon-control" type="text" name="q" value="<?php echo e((string) ($filters['q'] ?? '')); ?>" placeholder="Cari nama pegawai...">
      </label>

      <a class="kasbon-btn kasbon-btn-export" href="<?php echo e($buildUrl(['export' => 'csv'])); ?>">
        <svg viewBox="0 0 24 24"><path d="M12 4v10"></path><path d="m8 10 4 4 4-4"></path><path d="M4 20h16"></path></svg>
        <span>Export Excel</span>
      </a>

      <select class="kasbon-control kasbon-status" name="status" onchange="this.form.submit()">
        <?php foreach ($statusOptions as $value => $label): ?>
          <option value="<?php echo e($value); ?>" <?php echo (string) ($filters['status'] ?? 'all') === (string) $value ? 'selected' : ''; ?>><?php echo e($label); ?></option>
        <?php endforeach; ?>
      </select>

      <a class="kasbon-btn kasbon-btn-add" href="index.php?route=cash-advance&amp;create=1">
        <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
        <span>Tambah</span>
      </a>
    </form>
  </div>

  <div class="kasbon-flashes">
    <?php if ($message = flash('success')): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
    <?php if ($message = flash('error')): ?><div class="alert alert-error"><?php echo e($message); ?></div><?php endif; ?>
  </div>

  <div class="kasbon-card">
    <div class="kasbon-table-wrap">
      <table class="kasbon-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Keperluan</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($rows): ?>
            <?php foreach ($rows as $index => $row): ?>
              <tr>
                <td class="kasbon-no"><?php echo e((string) ($index + 1) . '.'); ?></td>
                <td class="kasbon-name"><?php echo e($row['employee_name'] ?? '-'); ?></td>
                <td class="kasbon-date"><?php echo e(!empty($row['advance_date']) ? date('j/n/Y', strtotime((string) $row['advance_date'])) : '-'); ?></td>
                <td class="kasbon-total"><?php echo e($row['amount_label'] ?? 'Rp 0'); ?></td>
                <td class="kasbon-purpose"><?php echo e(trim((string) ($row['purpose_text'] ?? '')) ?: '-'); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="kasbon-empty">
                <div class="kasbon-empty-icon">
                  <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 8v5"></path><path d="M12 16h.01"></path></svg>
                </div>
                <p class="kasbon-empty-title">TIDAK ADA DATA</p>
                <p class="kasbon-empty-text">Belum ada kasbon yang tercatat</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
