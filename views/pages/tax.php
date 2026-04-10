<?php
$rows = $taxRows ?? [];
$meta = $taxMeta ?? ['page' => 1, 'last_page' => 1, 'total' => count($rows)];
$filters = $taxFilters ?? ['month' => date('m'), 'year' => date('Y'), 'q' => ''];
$monthOptions = $taxMonthOptions ?? [];
$yearOptions = $taxYearOptions ?? [date('Y')];
$currency = static function ($value): string {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
};
$currentPage = max(1, (int) ($meta['page'] ?? 1));
$lastPage = max(1, (int) ($meta['last_page'] ?? 1));
$baseUrl = route_url('tax');
?>
<style>
.tax-shell{display:flex;flex-direction:column;gap:18px}
.tax-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap}
.tax-head h1{margin:0;font-size:24px;font-weight:800;letter-spacing:-.02em;color:#17253d}
.tax-export{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:96px;height:40px;padding:0 18px;border-radius:14px;background:#57b257;color:#fff;text-decoration:none;font-size:13px;font-weight:800;box-shadow:0 10px 18px rgba(87,178,87,.18)}
.tax-export svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.tax-filter-card,.tax-table-card{background:#fff;border:1px solid #ecf1f7;border-radius:30px;box-shadow:0 12px 28px rgba(15,23,42,.06)}
.tax-filter-card{padding:22px 24px}
.tax-filter-form{display:grid;grid-template-columns:160px 140px minmax(220px,1fr);gap:14px;align-items:center}
.tax-control{height:48px;border-radius:18px;border:1px solid #e3eaf4;background:#f9fbff;padding:0 16px;font-size:14px;color:#253650;outline:none;width:100%;box-sizing:border-box}
.tax-search-wrap{position:relative}
.tax-search-wrap svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:18px;height:18px;stroke:#a0aec0;fill:none;stroke-width:2}
.tax-search-wrap input{padding-left:42px}
.tax-table-card{overflow:hidden}
.tax-table-wrap{overflow-x:auto}
.tax-table{width:100%;min-width:1450px;border-collapse:collapse}
.tax-table thead th{padding:18px 20px;background:#fbfcff;border-bottom:1px solid #edf2f8;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#8fa0ba;text-align:left;white-space:nowrap}
.tax-table tbody td{padding:16px 20px;border-bottom:1px solid #edf2f8;font-size:14px;color:#33445e;vertical-align:middle}
.tax-no{width:64px;color:#98a8c2;font-weight:800}
.tax-name{min-width:200px;font-weight:700;color:#22314b}
.tax-money{font-weight:700;color:#2f405a;white-space:nowrap}
.tax-pill{display:inline-flex;align-items:center;justify-content:center;min-width:66px;padding:5px 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.04em}
.tax-pill-ok{background:#eaf8ef;color:#16a06a}
.tax-pill-muted{background:#f4f6fa;color:#7c8ca6}
.tax-pill-ptkp{background:#eef0ff;color:#5d5df6}
.tax-empty td{padding:68px 24px !important;text-align:center;color:#b8c3d3;font-size:30px;font-weight:800;letter-spacing:.04em}
.tax-foot{display:flex;align-items:center;justify-content:flex-end;gap:8px;padding:16px 18px;background:#fff}
.tax-page{display:inline-flex;align-items:center;justify-content:center;min-width:28px;height:28px;padding:0 8px;border-radius:9px;text-decoration:none;font-size:13px;font-weight:700;color:#7f8ea8}
.tax-page.active{background:#5848f6;color:#fff}
.tax-page.arrow{font-size:18px;padding-bottom:2px}
@media (max-width:900px){.tax-filter-form{grid-template-columns:1fr}.tax-head{align-items:flex-start}.tax-export{width:100%}}
</style>

<div class="tax-shell">
  <div class="tax-head">
    <h1>Pajak</h1>
    <a class="tax-export" href="<?php echo e($baseUrl . '&month=' . urlencode((string) $filters['month']) . '&year=' . urlencode((string) $filters['year']) . '&q=' . urlencode((string) $filters['q']) . '&export=csv'); ?>">
      <svg viewBox="0 0 24 24"><path d="M12 4v10"></path><path d="m8 10 4 4 4-4"></path><path d="M4 20h16"></path></svg>
      <span>Export Excel</span>
    </a>
  </div>

  <div class="tax-filter-card">
    <form class="tax-filter-form" method="get" action="<?php echo e($baseUrl); ?>">
      <select class="tax-control" name="month">
        <?php foreach ($monthOptions as $monthValue => $monthLabel): ?>
          <option value="<?php echo e($monthValue); ?>" <?php echo (string) $filters['month'] === (string) $monthValue ? 'selected' : ''; ?>><?php echo e($monthLabel); ?></option>
        <?php endforeach; ?>
      </select>
      <select class="tax-control" name="year">
        <?php foreach ($yearOptions as $yearValue): ?>
          <option value="<?php echo e($yearValue); ?>" <?php echo (string) $filters['year'] === (string) $yearValue ? 'selected' : ''; ?>><?php echo e($yearValue); ?></option>
        <?php endforeach; ?>
      </select>
      <label class="tax-search-wrap">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
        <input class="tax-control" type="text" name="q" value="<?php echo e((string) $filters['q']); ?>" placeholder="Cari nama pegawai...">
      </label>
    </form>
  </div>

  <div class="tax-table-card">
    <div class="tax-table-wrap">
      <table class="tax-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama Pegawai</th>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Status Pajak</th>
            <th>Penghasilan Bruto</th>
            <th>Penghasilan Netto Sebulan</th>
            <th>Penghasilan Netto Setahun</th>
            <th>PTKP</th>
            <th>PPh 21</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($rows): ?>
            <?php foreach ($rows as $index => $row): ?>
              <tr>
                <td class="tax-no"><?php echo e((string) (($currentPage - 1) * 10 + $index + 1) . '.'); ?></td>
                <td class="tax-name"><?php echo e($row['employee_name'] ?? '-'); ?></td>
                <td><?php echo e($row['bulan_label'] ?? '-'); ?></td>
                <td><?php echo e($row['tahun_label'] ?? '-'); ?></td>
                <td><span class="tax-pill <?php echo ($row['tax_status_label'] ?? '') === 'NPWP' ? 'tax-pill-ok' : 'tax-pill-muted'; ?>"><?php echo e($row['tax_status_label'] ?? '-'); ?></span></td>
                <td class="tax-money"><?php echo e($currency($row['gross_income'] ?? 0)); ?></td>
                <td class="tax-money"><?php echo e($currency($row['net_income_month'] ?? 0)); ?></td>
                <td class="tax-money"><?php echo e($currency($row['net_income_year'] ?? 0)); ?></td>
                <td><span class="tax-pill tax-pill-ptkp"><?php echo e($row['ptkp_label'] ?? '-'); ?></span></td>
                <td class="tax-money"><?php echo e($currency($row['pph21_amount'] ?? 0)); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr class="tax-empty"><td colspan="10">TIDAK ADA DATA</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="tax-foot">
      <?php if ($lastPage > 1): ?>
        <?php $prev = max(1, $currentPage - 1); $next = min($lastPage, $currentPage + 1); ?>
        <a class="tax-page arrow" href="<?php echo e($baseUrl . '&month=' . urlencode((string) $filters['month']) . '&year=' . urlencode((string) $filters['year']) . '&q=' . urlencode((string) $filters['q']) . '&page=' . $prev); ?>">‹</a>
        <?php for ($page = 1; $page <= min($lastPage, 3); $page++): ?>
          <a class="tax-page <?php echo $page === $currentPage ? 'active' : ''; ?>" href="<?php echo e($baseUrl . '&month=' . urlencode((string) $filters['month']) . '&year=' . urlencode((string) $filters['year']) . '&q=' . urlencode((string) $filters['q']) . '&page=' . $page); ?>"><?php echo e((string) $page); ?></a>
        <?php endfor; ?>
        <a class="tax-page arrow" href="<?php echo e($baseUrl . '&month=' . urlencode((string) $filters['month']) . '&year=' . urlencode((string) $filters['year']) . '&q=' . urlencode((string) $filters['q']) . '&page=' . $next); ?>">›</a>
      <?php else: ?>
        <span class="tax-page active">1</span>
      <?php endif; ?>
    </div>
  </div>
</div>
