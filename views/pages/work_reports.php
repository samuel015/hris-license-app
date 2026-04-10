<?php
$rows = $workReportRows ?? [];
$search = (string) ($workReportSearch ?? '');
$baseUrl = route_url('work-reports');
?>
<style>
.work-reports-page{display:grid;gap:18px;max-width:1280px;padding:8px 6px 0}
.work-reports-page h1{margin:0;font-size:17px;font-weight:800;letter-spacing:-.02em;color:#18263f}
.work-reports-shell{background:#fff;border:1px solid #e9eef5;border-radius:24px;box-shadow:0 12px 24px rgba(18,32,72,.05);overflow:hidden}
.work-reports-filter{display:flex;align-items:center;gap:10px;padding:20px;border-bottom:1px solid #eef2f8}
.work-reports-search-wrap{position:relative;flex:1 1 auto}
.work-reports-search-wrap svg{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:#9aabc1;stroke-width:2;fill:none}
.work-reports-search{width:100%;height:40px;border:1px solid #d9e2ee;border-radius:14px;background:#fbfcff;font-size:13px;color:#24354d;padding:0 14px 0 38px}
.work-reports-button{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:14px;border:1px solid #d7e0eb;background:#f8fbff;color:#52637e;box-shadow:0 6px 14px rgba(20,36,72,.06);cursor:pointer}
.work-reports-table-wrap{overflow-x:auto;padding-bottom:4px}
.work-reports-table{width:100%;min-width:1180px;border-collapse:separate;border-spacing:0}
.work-reports-table th{padding:14px 18px;border-bottom:1px solid #e8edf5;background:#f0f4fa;font-size:10px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;color:#7f90aa;text-align:left;white-space:nowrap}
.work-reports-table td{padding:16px 18px;border-bottom:1px solid #eef2f8;font-size:13px;color:#24354d;vertical-align:top;line-height:1.45}
.work-reports-table tbody tr:last-child td{border-bottom:none}
.work-reports-no{width:54px;color:#5f7090;font-weight:700}
.work-reports-name{min-width:160px;max-width:160px;font-weight:800;color:#1f2e49}
.work-reports-date{min-width:150px;color:#4d5f7b;font-weight:700}
.work-reports-col{min-width:190px;max-width:190px;color:#4d5e78}
.work-reports-empty{padding:44px 18px;text-align:center;color:#7d8da7}
.work-reports-empty strong{display:block;margin-bottom:6px;color:#18263f;font-size:16px}
@media (max-width:900px){.work-reports-page{padding:0}.work-reports-filter{padding:16px}.work-reports-search{height:38px}.work-reports-button{width:38px;height:38px}}
</style>

<div class="work-reports-page">
    <h1>Laporan Kerja</h1>

    <div class="work-reports-shell">
        <form class="work-reports-filter" method="get" action="<?php echo e($baseUrl); ?>">
            <input type="hidden" name="route" value="work-reports">
            <div class="work-reports-search-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input class="work-reports-search" type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari laporan...">
            </div>
            <button class="work-reports-button" type="submit" aria-label="Cari">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
            </button>
        </form>

        <div class="work-reports-table-wrap">
            <table class="work-reports-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pegawai</th>
                        <th>Tanggal</th>
                        <th>Informasi Umum</th>
                        <th>Pekerjaan Yang Dilaksanakan</th>
                        <th>Pekerjaan Belum Selesai</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($rows): ?>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td class="work-reports-no"><?php echo e((string) ($index + 1)); ?>.</td>
                                <td class="work-reports-name"><?php echo e($row['employee_name'] ?? '-'); ?></td>
                                <td class="work-reports-date"><?php echo e($row['report_date_label'] ?? '-'); ?></td>
                                <td class="work-reports-col"><?php echo e($row['general_information_preview'] ?? '-'); ?></td>
                                <td class="work-reports-col"><?php echo e($row['completed_work_preview'] ?? '-'); ?></td>
                                <td class="work-reports-col"><?php echo e($row['unfinished_work_preview'] ?? '-'); ?></td>
                                <td class="work-reports-col"><?php echo e($row['notes_preview'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="work-reports-empty"><strong>Belum ada laporan kerja.</strong>Data laporan kerja akan muncul di sini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
