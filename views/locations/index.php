<?php
$totalCount = count($rows);
$approvedCount = count(array_filter($rows, function ($row) {
    $status = strtolower((string) ($row['status'] ?? 'approved'));
    return in_array($status, ['approved', 'aktif', 'active'], true);
}));
$pendingCount = count(array_filter($rows, function ($row) {
    $status = strtolower((string) ($row['status'] ?? ''));
    return in_array($status, ['pending', 'menunggu', 'draft'], true);
}));
$searchLabel = $statusFilter === 'pending' ? 'pending locations' : 'locations';
?>
<div class="location-page-stack">
    <div class="page-header location-page-header">
        <div class="page-heading">
            <h1>Lokasi Kantor</h1>
            <p>Manage office locations, geofencing radius, and attendance QR codes.</p>
        </div>
        <div class="header-actions">
            <a class="btn btn-warning-soft" href="index.php?route=locations&amp;status_filter=pending">
                <span class="btn-dot-icon"><?php echo nav_icon('attendance'); ?></span>
                Pending Location
            </a>
            <a class="btn" href="index.php?route=locations/form">
                <span class="icon-plus"></span>
                Tambah
            </a>
        </div>
    </div>

    <div class="surface-card location-table-card">
        <div class="location-toolbar">
            <form class="search-inline location-search" method="get" action="index.php">
                <input type="hidden" name="route" value="locations">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
                <input type="text" name="search" data-live-search-input placeholder="Search location..." value="<?php echo e($search); ?>">
                <?php if ($statusFilter !== ''): ?>
                    <input type="hidden" name="status_filter" value="<?php echo e($statusFilter); ?>">
                <?php endif; ?>
            </form>
            <div class="location-toolbar-right">
                <?php if ($statusFilter !== ''): ?>
                    <a class="location-chip-link" href="index.php?route=locations">Clear filter</a>
                <?php endif; ?>
                <div class="search-result"><?php echo strtoupper('SHOWING ' . $totalCount . ' ' . $searchLabel); ?></div>
            </div>
        </div>

        <div class="table-shell location-table-shell">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lokasi</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Radius <br>(meter)</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>QR</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $idx => $row): ?>
                        <?php
                            $status = strtolower((string) ($row['status'] ?? 'approved'));
                            $isApproved = in_array($status, ['approved', 'aktif', 'active'], true);
                            $statusLabel = $isApproved ? 'APPROVED' : strtoupper((string) ($row['status'] ?: 'PENDING'));
                            $badgeClass = $isApproved ? 'success' : 'warning';
                            $nameParts = preg_split('/\s+/', trim((string) ($row['nama_lokasi'] ?? 'Lokasi')));
                            $displayName = count($nameParts) > 1 ? $nameParts[0] . '<br>' . implode(' ', array_slice($nameParts, 1)) : ($row['nama_lokasi'] ?? 'Lokasi');
                        ?>
                        <tr>
                            <td class="location-number-cell"><?php echo str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT); ?></td>
                            <td>
                                <div class="location-name-cell">
                                    <span class="location-name-icon"><?php echo nav_icon('location'); ?></span>
                                    <strong><?php echo $displayName; ?></strong>
                                </div>
                            </td>
                            <td><?php echo e($row['lat_kantor'] ?: '-'); ?></td>
                            <td><?php echo e($row['long_kantor'] ?: '-'); ?></td>
                            <td><?php echo e((int) ($row['radius'] ?: 0)); ?></td>
                            <td><?php echo e($row['keterangan'] ?: '-'); ?></td>
                            <td><span class="badge <?php echo $badgeClass; ?>"><?php echo e($statusLabel); ?></span></td>
                            <td>
                                <a class="location-qr-btn" href="index.php?route=locations/form&amp;id=<?php echo e($row['id']); ?>">
                                    <span><?php echo nav_icon('report'); ?></span>
                                    Qrcode
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$rows): ?>
                        <tr>
                            <td colspan="8" class="empty-state">
                                <div class="empty-icon"><?php echo nav_icon('location'); ?></div>
                                <strong>Lokasi belum tersedia</strong>
                                <span>Tambahkan lokasi kantor agar data attendance bisa dipakai.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
