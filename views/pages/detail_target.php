<style>
.dtd-wrap{padding:28px 26px 36px;display:flex;flex-direction:column;gap:24px}
.dtd-hero{background:#fff;border:1px solid #e7edf6;border-radius:30px;padding:26px 24px;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:0 12px 32px rgba(18,34,74,.05)}
.dtd-hero-main{display:flex;align-items:center;gap:18px;min-width:0}
.dtd-icon{width:56px;height:56px;border-radius:20px;background:linear-gradient(180deg,#5e55ff,#4537ef);display:grid;place-items:center;box-shadow:0 14px 28px rgba(84,70,255,.24)}
.dtd-icon svg{width:26px;height:26px;stroke:#fff;fill:none;stroke-width:2}
.dtd-copy h1{margin:0;font-size:22px;color:#101f3d;letter-spacing:-.03em}
.dtd-copy p{margin:4px 0 0;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#97a8c3}
.dtd-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.dtd-search{display:flex;align-items:center;gap:10px;height:40px;min-width:210px;padding:0 14px;border:1px solid #edf1f7;background:#f7f9fc;border-radius:16px}
.dtd-search svg{width:17px;height:17px;stroke:#a0aec4;fill:none;stroke-width:2}
.dtd-search input{border:none;background:transparent;outline:none;width:100%;font-size:13px;color:#22314d}
.dtd-add{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-width:140px;height:40px;padding:0 18px;border-radius:16px;background:#08132f;color:#fff;text-decoration:none;font-weight:800;box-shadow:0 14px 26px rgba(8,19,47,.18)}
.dtd-add svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2.2}
.dtd-card{background:#fff;border:1px solid #e7edf6;border-radius:30px;box-shadow:0 12px 32px rgba(18,34,74,.05);overflow:hidden}
.dtd-table-wrap{overflow:auto}
.dtd-table{width:100%;min-width:1320px;border-collapse:separate;border-spacing:0}
.dtd-table thead th{padding:18px 18px;border-bottom:1px solid #eef3f9;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#96a5be;text-align:left;white-space:nowrap}
.dtd-table tbody td{padding:18px;border-bottom:1px solid #eef3f9;font-size:14px;color:#24324f;vertical-align:middle;white-space:nowrap}
.dtd-table tbody tr:last-child td{border-bottom:none}
.dtd-no{width:48px;color:#9aa9c1;font-weight:800}
.dtd-avatar{width:30px;height:30px;border-radius:12px;background:#eef2ff;color:#6357ff;font-weight:800;display:grid;place-items:center}
.dtd-namebox{display:flex;align-items:center;gap:12px}
.dtd-name{font-weight:700;color:#1b2a48}
.dtd-pill{display:inline-flex;align-items:center;justify-content:center;padding:6px 10px;border-radius:10px;background:#eef1ff;color:#6256ff;font-size:11px;font-weight:800;line-height:1}
.dtd-money{font-weight:800;color:#1f2e4b}
.dtd-money.green{color:#06a970}.dtd-money.red{color:#ff406f}
.dtd-percent.red{color:#ff597f;font-weight:800}.dtd-percent.blue{color:#6659ff;font-weight:800}
.dtd-progress{display:flex;align-items:center;gap:12px;min-width:108px}.dtd-progress-bar{flex:1;height:4px;background:#edf1f8;border-radius:999px;overflow:hidden}.dtd-progress-bar span{display:block;height:100%;background:#e2e8f7;border-radius:inherit}.dtd-progress-text{font-size:12px;font-weight:800;color:#6a5cff}
.dtd-grade{display:inline-flex;align-items:center;justify-content:center;min-width:28px;height:18px;padding:0 8px;border-radius:8px;background:#e8faf1;color:#46b47d;font-size:10px;font-weight:800}
.dtd-empty{padding:50px 24px;text-align:center;color:#97a5bf}.dtd-empty strong{display:block;margin-bottom:8px;font-size:18px;color:#1d2d4a}
@media (max-width:960px){.dtd-wrap{padding:18px 14px 24px}.dtd-hero{padding:20px 18px;flex-direction:column;align-items:flex-start;border-radius:24px}.dtd-actions{width:100%}.dtd-search{min-width:0;width:100%}.dtd-add{width:100%}}
</style>
<div class="dtd-wrap">
  <section class="dtd-hero">
    <div class="dtd-hero-main">
      <div class="dtd-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="7"></circle><circle cx="12" cy="12" r="2.5"></circle><path d="M12 5v2"></path><path d="M19 12h-2"></path><path d="M12 19v-2"></path><path d="M5 12h2"></path></svg>
      </div>
      <div class="dtd-copy">
        <h1>Detail Target Kinerja</h1>
        <p>Audit & Monitoring Pencapaian Pegawai</p>
      </div>
    </div>
    <div class="dtd-actions">
      <form class="dtd-search" method="get" action="index.php">
        <input type="hidden" name="route" value="target-detail">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
        <input type="text" name="q" value="<?php echo e($targetDetailSearch ?? ''); ?>" placeholder="Cari pegawai...">
      </form>
      <a class="dtd-add" href="index.php?route=target-detail/create">
        <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
        <span>Tambah Detail</span>
      </a>
    </div>
  </section>

  <section class="dtd-card">
    <div class="dtd-table-wrap">
      <table class="dtd-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama Pegawai</th>
            <th>Nomor Target</th>
            <th>Judul</th>
            <th>Target Pribadi</th>
            <th>Penjualan</th>
            <th>Sisa</th>
            <th>Sisa Target %</th>
            <th>Capai %</th>
            <th>Nilai</th>
            <th>Mulai</th>
            <th>Selesai</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($targetDetailRows)): ?>
            <?php foreach ($targetDetailRows as $index => $row): ?>
              <?php $capaiWidth = max(0, min(100, (float)($row['achieved_percent'] ?? 0))); ?>
              <tr>
                <td class="dtd-no"><?php echo e((string)($index + 1)); ?>.</td>
                <td>
                  <div class="dtd-namebox">
                    <div class="dtd-avatar"><?php echo e($row['employee_initial'] ?? 'P'); ?></div>
                    <div class="dtd-name"><?php echo e($row['employee_name'] ?? '-'); ?></div>
                  </div>
                </td>
                <td><span class="dtd-pill"><?php echo e($row['target_number'] ?? '-'); ?></span></td>
                <td><?php echo e($row['target_title'] ?? '—'); ?></td>
                <td class="dtd-money"><?php echo e($row['personal_target_label'] ?? 'Rp 0'); ?></td>
                <td class="dtd-money green"><?php echo e($row['sales_amount_label'] ?? 'Rp 0'); ?></td>
                <td class="dtd-money red"><?php echo e($row['remaining_amount_label'] ?? 'Rp 0'); ?></td>
                <td class="dtd-percent red"><?php echo e($row['remaining_percent_label'] ?? '0,00%'); ?></td>
                <td>
                  <div class="dtd-progress">
                    <div class="dtd-progress-bar"><span style="width:<?php echo e(number_format($capaiWidth,2,'.','')); ?>%"></span></div>
                    <div class="dtd-progress-text"><?php echo e($row['achieved_percent_label'] ?? '0,00%'); ?></div>
                  </div>
                </td>
                <td><span class="dtd-grade"><?php echo e($row['grade_value'] ?? 'P'); ?></span></td>
                <td><?php echo e($row['start_date_label'] ?? '-'); ?></td>
                <td><?php echo e($row['end_date_label'] ?? '-'); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="12" class="dtd-empty"><strong>Belum ada detail target.</strong>Tambahkan detail target pertama untuk mulai monitoring pegawai.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
