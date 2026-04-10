<?php
$rows = $performanceReportRows ?? [];
$meta = $performanceReportMeta ?? ['total' => 0, 'page' => 1, 'pages' => 1, 'from' => 0, 'to' => 0];
$filters = $performanceReportFilters ?? ['start_date' => '', 'end_date' => '', 'q' => ''];
$baseUrl = route_url('performance-reports');
$currentPage = (int) ($meta['page'] ?? 1);
$totalPages = max(1, (int) ($meta['pages'] ?? 1));
$startDate = (string) ($filters['start_date'] ?? '');
$endDate = (string) ($filters['end_date'] ?? '');
$q = (string) ($filters['q'] ?? '');
$buildPageUrl = function ($page) use ($baseUrl, $startDate, $endDate, $q) {
    $query = ['route' => 'performance-reports'];
    if ($startDate !== '') {
        $query['start_date'] = $startDate;
    }
    if ($endDate !== '') {
        $query['end_date'] = $endDate;
    }
    if ($q !== '') {
        $query['q'] = $q;
    }
    if ((int) $page > 1) {
        $query['page'] = (int) $page;
    }
    return 'index.php?' . http_build_query($query);
};
$pagesToShow = [];
for ($i = 1; $i <= $totalPages; $i++) {
    if ($i <= 2 || $i > $totalPages - 2 || abs($i - $currentPage) <= 1) {
        $pagesToShow[] = $i;
    }
}
$pagesToShow = array_values(array_unique($pagesToShow));
?>
<style>
.performance-reports-page{display:grid;gap:18px;max-width:1280px;padding:8px 6px 0}
.performance-reports-page h1{margin:0;font-size:17px;font-weight:800;letter-spacing:-.02em;color:#18263f}
.performance-reports-shell{background:#fff;border:1px solid #e9eef5;border-radius:24px;box-shadow:0 12px 24px rgba(18,32,72,.05);overflow:hidden}
.performance-reports-filters{display:flex;align-items:center;gap:12px;padding:20px 20px 16px;border-bottom:1px solid #eef2f8}
.performance-reports-date,.performance-reports-search{height:38px;border:1px solid #d9e2ee;border-radius:14px;background:#fbfcff;font-size:13px;color:#24354d}
.performance-reports-date{width:144px;padding:0 14px}
.performance-reports-search-wrap{position:relative;flex:1 1 auto;max-width:302px}
.performance-reports-search-wrap svg{position:absolute;left:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;stroke:#9aabc1;stroke-width:2;fill:none}
.performance-reports-search{width:100%;padding:0 14px 0 36px}
.performance-reports-table-wrap{overflow-x:auto;padding-bottom:4px}
.performance-reports-table{width:100%;min-width:1020px;border-collapse:separate;border-spacing:0}
.performance-reports-table th{padding:14px 16px;border-bottom:1px solid #eef2f8;font-size:10px;font-weight:800;letter-spacing:.15em;text-transform:uppercase;color:#91a1b8;text-align:left;white-space:nowrap}
.performance-reports-table td{padding:14px 16px;border-bottom:1px solid #eef2f8;font-size:13px;color:#20304a;vertical-align:top}
.performance-reports-table tbody tr:last-child td{border-bottom:none}
.performance-reports-index{width:50px;color:#6f7f99;font-weight:700}
.performance-reports-name{min-width:190px;max-width:190px;font-weight:800;line-height:1.35;color:#18263f}
.performance-reports-date-cell{min-width:92px;color:#4f607b;font-weight:700}
.performance-reports-type{min-width:210px;max-width:210px;color:#354862;font-weight:700;line-height:1.35}
.performance-reports-score{min-width:120px}
.performance-reports-running{min-width:160px;color:#4b5b75;font-weight:700}
.performance-reports-badge{display:inline-flex;align-items:center;justify-content:center;min-width:32px;height:18px;padding:0 8px;border-radius:999px;font-size:10px;font-weight:800;letter-spacing:.02em}
.performance-reports-badge.positive{background:#e7f8ed;color:#14a86c}.performance-reports-badge.negative{background:#ffe8ed;color:#ff4c67}
.performance-reports-footer{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:16px 20px 18px;border-top:1px solid #eef2f8;color:#72829d;font-size:12px}
.performance-reports-pager{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.performance-reports-page-link,.performance-reports-page-dot{display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:24px;border-radius:8px;font-size:12px;font-weight:700;color:#7384a0;text-decoration:none}
.performance-reports-page-link.active{background:#5a48f5;color:#fff;box-shadow:0 10px 18px rgba(90,72,245,.18)}
.performance-reports-page-link.arrow{font-size:16px;min-width:20px}
.performance-reports-empty{padding:42px 20px;text-align:center;color:#8090a8}
.performance-reports-empty strong{display:block;margin-bottom:6px;font-size:16px;color:#18263f}
@media (max-width:900px){.performance-reports-page{padding:0}.performance-reports-filters{padding:16px;flex-wrap:wrap}.performance-reports-search-wrap{max-width:none;min-width:220px;flex:1 1 220px}.performance-reports-date{width:calc(50% - 6px)}.performance-reports-footer{padding:14px 16px;flex-direction:column;align-items:flex-start}}
</style>

<div class="performance-reports-page">
    <h1>Laporan Kinerja</h1>

    <div class="performance-reports-shell">
        <form class="performance-reports-filters" method="get" action="<?php echo e($baseUrl); ?>">
            <input type="hidden" name="route" value="performance-reports">
            <input class="performance-reports-date" type="text" name="start_date" value="<?php echo e($startDate); ?>" placeholder="Tanggal Mulai" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'">
            <input class="performance-reports-date" type="text" name="end_date" value="<?php echo e($endDate); ?>" placeholder="Tanggal Akhir" onfocus="this.type='date'" onblur="if(!this.value)this.type='text'">
            <div class="performance-reports-search-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input class="performance-reports-search" type="text" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama pegawai atau jenis kinerja...">
            </div>
        </form>

        <div class="performance-reports-table-wrap">
            <table class="performance-reports-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pegawai</th>
                        <th>Tanggal</th>
                        <th>Jenis Kinerja</th>
                        <th>Bobot Penilaian</th>
                        <th>Penilaian Berjalan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($rows): ?>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td class="performance-reports-index"><?php echo e((string) ($meta['from'] + $index)); ?>.</td>
                                <td class="performance-reports-name"><?php echo nl2br(e($row['employee_name'] ?? '-')); ?></td>
                                <td class="performance-reports-date-cell"><?php echo e($row['report_date_label'] ?? '-'); ?></td>
                                <td class="performance-reports-type"><?php echo e($row['performance_type'] ?? '-'); ?></td>
                                <td class="performance-reports-score"><span class="performance-reports-badge <?php echo e($row['weight_class'] ?? 'positive'); ?>"><?php echo e($row['weight_label'] ?? '0'); ?></span></td>
                                <td class="performance-reports-running"><?php echo e($row['running_score_label'] ?? '0'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="performance-reports-empty"><strong>Belum ada laporan kinerja.</strong>Data laporan kinerja akan muncul di sini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="performance-reports-footer">
            <div>Menampilkan <?php echo e((string) ($meta['from'] ?? 0)); ?> hingga <?php echo e((string) ($meta['to'] ?? 0)); ?> dari <?php echo e((string) ($meta['total'] ?? 0)); ?> data</div>
            <div class="performance-reports-pager">
                <?php if ($currentPage > 1): ?>
                    <a class="performance-reports-page-link arrow" href="<?php echo e($buildPageUrl($currentPage - 1)); ?>">‹</a>
                <?php endif; ?>
                <?php $lastShown = 0; foreach ($pagesToShow as $pageNumber): ?>
                    <?php if ($lastShown && $pageNumber > $lastShown + 1): ?>
                        <span class="performance-reports-page-dot">…</span>
                    <?php endif; ?>
                    <a class="performance-reports-page-link<?php echo $pageNumber === $currentPage ? ' active' : ''; ?>" href="<?php echo e($buildPageUrl($pageNumber)); ?>"><?php echo e((string) $pageNumber); ?></a>
                    <?php $lastShown = $pageNumber; ?>
                <?php endforeach; ?>
                <?php if ($currentPage < $totalPages): ?>
                    <a class="performance-reports-page-link arrow" href="<?php echo e($buildPageUrl($currentPage + 1)); ?>">›</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
