<?php
$rows = $performanceRows ?? [];
$search = trim((string) ($performanceSearch ?? ''));
$baseUrl = route_url('performance');
?>
<style>
.performance-page{display:grid;gap:18px;max-width:1280px;padding:8px 6px 0}
.performance-page h1{margin:0;font-size:17px;font-weight:800;letter-spacing:-.02em;color:#18263f}
.performance-shell{background:#fff;border:1px solid #e8edf5;border-radius:24px;box-shadow:0 12px 24px rgba(18,32,72,.05);overflow:hidden}
.performance-filters{display:flex;align-items:center;gap:12px;padding:24px 20px 18px;border-bottom:1px solid #edf2f8}
.performance-search-wrap{position:relative;flex:1 1 auto;max-width:392px}
.performance-search-wrap svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:#9babc0;stroke-width:2;fill:none}
.performance-search{width:100%;height:40px;padding:0 14px 0 38px;border:1px solid #d8e0eb;border-radius:14px;background:#fbfcff;font-size:13px;color:#24354d}
.performance-search::placeholder{color:#96a5ba}
.performance-search-button{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border:none;border-radius:14px;background:#fff;box-shadow:0 10px 18px rgba(18,32,72,.08);cursor:pointer}
.performance-search-button svg{width:18px;height:18px;stroke:#576b89;stroke-width:2;fill:none}
.performance-table-wrap{overflow-x:auto;padding-bottom:6px}
.performance-table{width:100%;min-width:840px;border-collapse:separate;border-spacing:0}
.performance-table th{padding:14px 18px;border-bottom:1px solid #eef2f8;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;color:#8ea0b7;text-align:left;white-space:nowrap}
.performance-table td{padding:14px 18px;border-bottom:1px solid #eef2f8;font-size:13px;color:#20304a;vertical-align:middle}
.performance-table tbody tr:last-child td{border-bottom:none}
.performance-index{width:50px;color:#71819c;font-weight:700}
.performance-name{min-width:210px;font-weight:800;color:#1b2942;line-height:1.35}
.performance-score-cell{min-width:140px}
.performance-badge{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:18px;padding:0 8px;border-radius:999px;font-size:10px;font-weight:800;letter-spacing:.02em}
.performance-badge.positive{background:#e7f8ed;color:#14a86c}
.performance-badge.warning{background:#fff1de;color:#f29b19}
.performance-badge.negative{background:#ffe7ec;color:#ff4c67}
.performance-status-cell{min-width:170px}
.performance-status{display:inline-flex;align-items:center;justify-content:center;min-width:88px;height:22px;padding:0 10px;border-radius:6px;font-size:10px;font-weight:800;letter-spacing:.03em;text-transform:uppercase}
.performance-status.success{background:#18be79;color:#fff}
.performance-status.danger{background:#ff3737;color:#fff}
.performance-empty{padding:44px 18px;text-align:center;color:#7e8ea8}
.performance-empty strong{display:block;margin-bottom:6px;font-size:16px;color:#1a2942}
@media (max-width:900px){.performance-page{padding:0}.performance-filters{padding:16px;gap:10px}.performance-search-wrap{max-width:none;flex:1 1 auto}}
</style>

<div class="performance-page">
    <h1>Kinerja Pegawai</h1>

    <div class="performance-shell">
        <form class="performance-filters" method="get" action="<?php echo e($baseUrl); ?>">
            <input type="hidden" name="route" value="performance">
            <div class="performance-search-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input class="performance-search" type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari nama pegawai…">
            </div>
            <button class="performance-search-button" type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
            </button>
        </form>

        <div class="performance-table-wrap">
            <table class="performance-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pegawai</th>
                        <th>Skor Kinerja</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rows)): ?>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td class="performance-index"><?php echo e((string) ($index + 1)); ?>.</td>
                                <td class="performance-name"><?php echo e($row['employee_name'] ?? '-'); ?></td>
                                <td class="performance-score-cell"><span class="performance-badge <?php echo e($row['score_class'] ?? 'positive'); ?>"><?php echo e($row['score_label'] ?? '0'); ?></span></td>
                                <td class="performance-status-cell">
                                    <?php if (!empty($row['performance_status'])): ?>
                                        <span class="performance-status <?php echo e($row['status_class'] ?? 'success'); ?>"><?php echo e($row['performance_status']); ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="performance-empty"><strong>Belum ada data kinerja pegawai.</strong>Data kinerja pegawai akan muncul di sini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
