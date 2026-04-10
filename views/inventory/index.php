<?php
$search = $search ?? '';
$formatQty = static function ($value): string {
    $value = (float) $value;
    return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
};
?>
<style>
.inv-wrap{display:flex;flex-direction:column;gap:18px}
.inv-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px}
.inv-head h1{margin:0;font-size:28px;line-height:1.08;color:#18253d;font-weight:800;letter-spacing:-.03em}
.inv-head p{margin:6px 0 0;color:#72839e;font-size:15px}
.inv-btns{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.inv-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:48px;padding:0 24px;border-radius:18px;border:none;text-decoration:none;font-weight:800;font-size:13px;letter-spacing:.02em;cursor:pointer;box-shadow:0 12px 24px rgba(63,86,195,.16)}
.inv-btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.inv-btn-primary{background:#254cbc;color:#fff}
.inv-btn-soft{background:#e9faf1;color:#17a36b;box-shadow:none;border:1px solid #cceedd}
.inv-card{background:#fff;border:1px solid #edf1f7;border-radius:32px;box-shadow:0 16px 34px rgba(17,24,39,.06);overflow:hidden}
.inv-top{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:28px 30px 12px;flex-wrap:wrap}
.inv-search{flex:1 1 520px;max-width:560px;display:flex;align-items:center;gap:12px;height:58px;padding:0 18px;border-radius:20px;background:#f9fbff;border:1px solid #e8eef8}
.inv-search svg{width:20px;height:20px;stroke:#9aa9c1;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.inv-search input{flex:1;border:none;background:transparent;outline:none;font-size:15px;color:#21304a}
.inv-search input::placeholder{color:#98a8c2}
.inv-export{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:52px;padding:0 24px;border-radius:18px;background:#e9faf1;border:1px solid #cceedd;color:#17a36b;text-decoration:none;font-weight:800;font-size:13px;letter-spacing:.04em}
.inv-export svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2}
.inv-table-wrap{overflow-x:auto}
.inv-table{width:100%;min-width:1200px;border-collapse:collapse}
.inv-table thead th{padding:18px 24px;background:#fbfcff;border-top:1px solid #eef3fa;border-bottom:1px solid #eef3fa;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#8ea0bb;text-align:left;white-space:nowrap}
.inv-table tbody td{padding:18px 24px;border-bottom:1px solid #edf2f8;vertical-align:middle;font-size:14px;color:#2b3b55}
.inv-num{width:50px;color:#a2afc6;font-weight:800;font-style:italic}
.inv-code{display:inline-flex;align-items:center;justify-content:center;padding:5px 10px;border-radius:10px;background:#eef0ff;color:#6a63ff;font-size:11px;font-weight:800;letter-spacing:.04em}
.inv-name-cell{display:flex;align-items:center;gap:12px;min-width:180px}
.inv-name-icon{width:36px;height:36px;border-radius:12px;display:inline-flex;align-items:center;justify-content:center;background:#f1f5fb;border:1px solid #dde7f4;color:#8fa2be}
.inv-name-icon svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2}
.inv-name-title{font-weight:800;color:#22314b}
.inv-stock{display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:32px;padding:0 10px;border-radius:999px;background:#fff7e8;border:1px solid #f0dfb0;color:#d69512;font-weight:800}
.inv-uom,.inv-loc,.inv-job{font-weight:700;color:#5e6f8a}
.inv-loc{display:flex;align-items:center;gap:8px}
.inv-loc svg,.inv-job svg{width:14px;height:14px;stroke:#a8b4c8;fill:none;stroke-width:2}
.inv-job{display:flex;align-items:center;gap:8px}
.inv-desc{max-width:220px;color:#6f7f98}
.inv-actions{display:flex;gap:10px;align-items:center}
.inv-action{width:34px;height:34px;border-radius:12px;border:1px solid #e4ebf5;background:#fff;display:inline-flex;align-items:center;justify-content:center;color:#91a3be;text-decoration:none;cursor:pointer}
.inv-action svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.inv-action:hover{border-color:#c8d7ea;color:#4f6384}
.inv-action-danger:hover{color:#e25a66;border-color:#f0c7cd}
.inv-empty{padding:48px 24px;text-align:center;color:#8294af}
.inv-empty strong{display:block;font-size:16px;color:#273752;margin-bottom:6px}
@media (max-width:760px){.inv-head{flex-direction:column}.inv-top{padding:22px 18px 10px}.inv-table thead th,.inv-table tbody td{padding:16px 14px}.inv-search{height:52px;max-width:none;flex-basis:100%}.inv-export{width:100%}}
</style>
<div class="inv-wrap">
  <div class="inv-head">
    <div>
      <h1>Inventory System</h1>
      <p>Management stok dan alat kerja MeAndPay</p>
    </div>
    <div class="inv-btns">
      <a class="inv-btn inv-btn-primary" href="<?php echo e(route_url('inventory/form')); ?>">
        <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
        <span>TAMBAH BARANG</span>
      </a>
    </div>
  </div>

  <div class="inv-card">
    <div class="inv-top">
      <form class="inv-search" method="get" action="<?php echo e(route_url('inventory')); ?>">
        <input type="hidden" name="route" value="inventory">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari kode atau nama barang...">
      </form>
      <a class="inv-export" href="<?php echo e(route_url('inventory')); ?>&export=csv<?php echo $search !== '' ? '&q=' . urlencode($search) : ''; ?>">
        <svg viewBox="0 0 24 24"><path d="M12 3v12"></path><path d="m7 10 5 5 5-5"></path><path d="M5 21h14"></path></svg>
        <span>Export Excel</span>
      </a>
    </div>

    <div class="inv-table-wrap">
      <table class="inv-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>UOM</th>
            <th>Description</th>
            <th>Lokasi</th>
            <th>Divisi / Jabatan</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($rows): ?>
            <?php foreach ($rows as $index => $row): ?>
              <tr>
                <td class="inv-num"><?php echo e(($index + 1) . '.'); ?></td>
                <td><span class="inv-code"><?php echo e($row['kode_barang'] ?: 'CD'); ?></span></td>
                <td>
                  <div class="inv-name-cell">
                    <span class="inv-name-icon"><svg viewBox="0 0 24 24"><path d="M12 3 4 7.5 12 12l8-4.5L12 3Z"></path><path d="M4 7.5V16.5L12 21"></path><path d="M20 7.5V16.5L12 21"></path></svg></span>
                    <span class="inv-name-title"><?php echo e($row['nama_barang']); ?></span>
                  </div>
                </td>
                <td><span class="inv-stock"><?php echo e($formatQty($row['stok'] ?? 0)); ?></span></td>
                <td class="inv-uom"><?php echo e($row['uom'] ?: '-'); ?></td>
                <td class="inv-desc"><?php echo e($row['desc'] ?: '-'); ?></td>
                <td>
                  <span class="inv-loc">
                    <svg viewBox="0 0 24 24"><path d="M12 21s6-5.686 6-11a6 6 0 1 0-12 0c0 5.314 6 11 6 11Z"></path><circle cx="12" cy="10" r="2.5"></circle></svg>
                    <?php echo e($row['nama_lokasi'] ?: '-'); ?>
                  </span>
                </td>
                <td>
                  <span class="inv-job">
                    <svg viewBox="0 0 24 24"><path d="M3 7h18v11H3z"></path><path d="M9 7V5a3 3 0 0 1 6 0v2"></path></svg>
                    <?php echo e($row['nama_jabatan'] ?: '-'); ?>
                  </span>
                </td>
                <td>
                  <div class="inv-actions">
                    <form method="post" action="<?php echo e(route_url('inventory/adjust')); ?>" style="display:inline">
                      <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                      <input type="hidden" name="mode" value="plus">
                      <input type="hidden" name="qty" value="1">
                      <button class="inv-action" type="submit" title="Tambah stok">
                        <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
                      </button>
                    </form>
                    <a class="inv-action" href="<?php echo e(route_url('inventory/form')); ?>&id=<?php echo e($row['id']); ?>" title="Edit barang">
                      <svg viewBox="0 0 24 24"><path d="m4 20 4.5-1 9.8-9.8a1.8 1.8 0 0 0 0-2.5l-1-1a1.8 1.8 0 0 0-2.5 0L5 15.5 4 20Z"></path></svg>
                    </a>
                    <form method="post" action="<?php echo e(route_url('inventory/delete')); ?>" style="display:inline" onsubmit="return confirm('Hapus barang ini?');">
                      <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                      <button class="inv-action inv-action-danger" type="submit" title="Hapus barang">
                        <svg viewBox="0 0 24 24"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path></svg>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="9" class="inv-empty"><strong>Belum ada data inventory.</strong><span>Tambahkan barang pertama untuk mulai mencatat stok.</span></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
