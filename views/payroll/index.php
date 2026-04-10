<?php
$filters = $filters ?? ['year' => date('Y'), 'month' => '', 'search' => ''];
$yearOptions = $yearOptions ?? [['tahun' => date('Y')]];
$monthOptions = [
    '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April', '5' => 'Mei', '6' => 'Juni',
    '7' => 'Juli', '8' => 'Agustus', '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
];
?>
<style>
body[data-route="payroll"] .page-body{padding:18px 26px 30px!important}
.payx-shell{display:grid;gap:16px}
.payx-top-card,.payx-table-card{background:#fff;border:1px solid #e4ebf3;border-radius:26px;box-shadow:0 10px 30px rgba(15,23,42,.05)}
.payx-top-card{padding:14px 18px;display:flex;align-items:center;justify-content:space-between;gap:18px}
.payx-title{font-size:18px;font-weight:900;color:#18233d}
.payx-actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.payx-btn{height:30px;padding:0 14px;border-radius:12px;border:none;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-size:12px;font-weight:800;letter-spacing:.01em;cursor:pointer;box-shadow:0 8px 20px rgba(15,23,42,.08);color:#fff}
.payx-btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9}
.payx-btn-dark{background:#162742}
.payx-btn-green{background:#70ba4d}
.payx-btn-blue{background:#5d9bf3}
.payx-btn-light{background:#edf3fb;color:#4f6281;box-shadow:none;border:1px solid #d7e1ee}
.payx-export{position:relative}
.payx-export-menu{position:absolute;right:0;top:calc(100% + 8px);display:none;min-width:160px;padding:8px;background:#fff;border:1px solid #e3eaf3;border-radius:16px;box-shadow:0 18px 30px rgba(15,23,42,.12);z-index:25}
.payx-export.open .payx-export-menu{display:grid;gap:6px}
.payx-export-menu a{padding:10px 12px;border-radius:10px;text-decoration:none;color:#30415f;font-size:12px;font-weight:700}
.payx-export-menu a:hover{background:#f5f8fd}
.payx-table-card{overflow:hidden}
.payx-filters{padding:22px 24px 18px;border-bottom:1px solid #edf2f8;display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
.payx-filter-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.payx-field,.payx-search{position:relative}
.payx-field select,.payx-search input{height:34px;border-radius:13px;border:1px solid #d7e0ec;background:#f8fbff;padding:0 14px;font-size:12px;font-weight:700;color:#41516d;font-family:inherit;outline:none}
.payx-field select{min-width:138px;padding-right:36px;appearance:none;background-image:linear-gradient(45deg,transparent 50%,#8ea0bc 50%),linear-gradient(135deg,#8ea0bc 50%,transparent 50%);background-position:calc(100% - 16px) 14px,calc(100% - 11px) 14px;background-size:5px 5px,5px 5px;background-repeat:no-repeat}
.payx-search input{min-width:182px;padding-left:34px}
.payx-search svg{position:absolute;left:11px;top:50%;transform:translateY(-50%);width:14px;height:14px;stroke:#97a6bf;fill:none;stroke-width:1.9}
.payx-select-all{display:flex;align-items:center;gap:10px;font-size:12px;font-weight:700;color:#60718f}
.payx-select-all input{width:16px;height:16px;border-radius:4px}
.payx-table-wrap{overflow:auto}
.payx-table{width:100%;border-collapse:separate;border-spacing:0;min-width:820px}
.payx-table thead th{padding:14px 16px;background:#f5f8fd;border-bottom:1px solid #e7eef7;font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:#9ba8bf;font-weight:900;white-space:nowrap}
.payx-table thead th:first-child{padding-left:18px}
.payx-table tbody td{padding:16px;border-bottom:1px solid #eef3f8;font-size:13px;color:#2a3953;vertical-align:middle}
.payx-table tbody td:first-child{padding-left:18px}
.payx-name{font-weight:800;color:#1d2a44}
.payx-job{margin-top:4px;font-size:11px;color:#95a1b6;font-weight:700}
.payx-money{font-weight:900;color:#1b2742}
.payx-empty td{padding:58px 20px!important;text-align:center;color:#b7c3d5;font-weight:800;font-size:20px}
.payx-actions-cell{display:flex;align-items:center;gap:10px;white-space:nowrap}
.payx-icon-link,.payx-icon-btn{width:26px;height:26px;border:none;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:transparent;color:#9babbe;text-decoration:none;cursor:pointer}
.payx-icon-link svg,.payx-icon-btn svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9}
.payx-icon-link:hover,.payx-icon-btn:hover{background:#f1f5fb;color:#4c5f7e}
.payx-inline{display:inline}
@media (max-width: 900px){
  body[data-route="payroll"] .page-body{padding:14px!important}
  .payx-top-card,.payx-filters{padding:16px}
  .payx-actions,.payx-filter-row{width:100%}
  .payx-btn{flex:1 1 auto}
}
</style>

<div class="payx-shell">
    <div class="payx-top-card">
        <div class="payx-title">Payroll</div>
        <div class="payx-actions">
            <a class="payx-btn payx-btn-dark" href="index.php?route=payroll/form">
                <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                <span>Tambah</span>
            </a>
            <a class="payx-btn payx-btn-green" href="index.php?route=payroll/form">
                <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path><circle cx="12" cy="12" r="9"></circle></svg>
                <span>Generate All</span>
            </a>
            <div class="payx-export" data-payx-export>
                <button class="payx-btn payx-btn-blue" type="button" data-payx-export-toggle>
                    <svg viewBox="0 0 24 24"><path d="M12 4v11"></path><path d="m7 10 5 5 5-5"></path><path d="M4 20h16"></path></svg>
                    <span>Export</span>
                    <svg viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"></path></svg>
                </button>
                <div class="payx-export-menu">
                    <a href="javascript:window.print()">Print Preview</a>
                    <a href="index.php?route=payroll&year=<?php echo e(urlencode((string) $filters['year'])); ?>&month=<?php echo e(urlencode((string) $filters['month'])); ?>&search=<?php echo e(urlencode((string) $filters['search'])); ?>&export=excel">Export Excel</a>
                </div>
            </div>
        </div>
    </div>

    <div class="payx-table-card">
        <form class="payx-filters" method="get" action="index.php">
            <input type="hidden" name="route" value="payroll">
            <div class="payx-filter-row">
                <div class="payx-field">
                    <select name="year">
                        <?php foreach ($yearOptions as $option): $tahun = (string) ($option['tahun'] ?? ''); ?>
                            <option value="<?php echo e($tahun); ?>" <?php echo $filters['year'] === $tahun ? 'selected' : ''; ?>><?php echo e($tahun); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="payx-field">
                    <select name="month">
                        <option value="">Semua Bulan</option>
                        <?php foreach ($monthOptions as $key => $label): ?>
                            <option value="<?php echo e($key); ?>" <?php echo (string) $filters['month'] === (string) $key ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="payx-search">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                    <input type="text" name="search" value="<?php echo e($filters['search']); ?>" placeholder="Search...">
                </div>
                <button class="payx-btn payx-btn-light" type="submit">Filter</button>
            </div>
            <label class="payx-select-all">
                <span>Select All</span>
                <input type="checkbox" data-payx-check-all>
            </label>
        </form>

        <div class="payx-table-wrap">
            <table class="payx-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" data-payx-head-check></th>
                        <th>No.</th>
                        <th>Nomor Gaji</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Bulan</th>
                        <th>Grand Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($rows): ?>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td><input type="checkbox" class="payx-row-check"></td>
                                <td><?php echo e((string) ($index + 1)); ?></td>
                                <td><?php echo e($row['no_gaji'] ?: '-'); ?></td>
                                <td>
                                    <div class="payx-name"><?php echo e($row['name'] ?: '-'); ?></div>
                                </td>
                                <td><?php echo e($row['nama_jabatan'] ?: '-'); ?></td>
                                <td><?php echo e(($monthOptions[(string) ((int) ($row['bulan'] ?? 0))] ?? 'Bulan') . ' ' . ($row['tahun'] ?? '')); ?></td>
                                <td class="payx-money">Rp <?php echo e(number_format((int) ($row['grand_total'] ?? 0), 0, ',', '.')); ?></td>
                                <td>
                                    <div class="payx-actions-cell">
                                        <a class="payx-icon-link" href="index.php?route=payroll/form&id=<?php echo e($row['id']); ?>" title="Edit">
                                            <svg viewBox="0 0 24 24"><path d="M4 20h4l10-10-4-4L4 16v4Z"></path><path d="m13 7 4 4"></path></svg>
                                        </a>
                                        <form method="post" class="payx-inline" action="index.php?route=payroll/delete" onsubmit="return confirm('Hapus payroll ini?')">
                                            <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                                            <button class="payx-icon-btn" type="submit" title="Hapus">
                                                <svg viewBox="0 0 24 24"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="payx-empty">
                            <td colspan="8">No data available in table</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function(){
  var exportWrap = document.querySelector('[data-payx-export]');
  if (exportWrap) {
    var toggle = exportWrap.querySelector('[data-payx-export-toggle]');
    toggle.addEventListener('click', function(){ exportWrap.classList.toggle('open'); });
    document.addEventListener('click', function(e){ if (!exportWrap.contains(e.target)) exportWrap.classList.remove('open'); });
  }
  var master = document.querySelector('[data-payx-check-all]');
  var header = document.querySelector('[data-payx-head-check]');
  var rows = Array.prototype.slice.call(document.querySelectorAll('.payx-row-check'));
  function apply(checked){ rows.forEach(function(el){ el.checked = checked; }); if (master) master.checked = checked; if (header) header.checked = checked; }
  if (master) master.addEventListener('change', function(){ apply(master.checked); });
  if (header) header.addEventListener('change', function(){ apply(header.checked); });
})();
</script>
