<?php
$entries = $entries ?? [];
$employees = $employees ?? [];
$employeeId = (int) ($employeeId ?? 0);
$currentUser = $_SESSION['user'] ?? [];
$isSuperadminLeave = !empty($currentUser['is_admin']) && in_array($currentUser['is_admin'], ['admin', 'superadmin'], true);
$currentUserId = (int) ($currentUser['id'] ?? 0);
$startDate = $startDate ?? '';
$endDate = $endDate ?? '';
if (!function_exists('leave_range_label')) {
    function leave_range_label($start, $end)
    {
        if (!$start && !$end) return '-';
        if ($start && $end) return e($start) . ' - ' . e($end);
        return e($start ?: $end);
    }
}
?>
<div class="leave-page-clean">
  <div class="leave-page-header">
    <div>
      <h1>Data Cuti Karyawan</h1>
      <p>Review and manage employee leave requests and medical certificates.</p>
    </div>
    <a class="leave-add-btn" href="index.php?route=leave/form">
      <svg viewBox="0 0 24 24"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>
      <span>Tambah</span>
    </a>
  </div>

  <div class="leave-list-card">
    <form class="leave-filter-grid" method="get" action="index.php">
      <input type="hidden" name="route" value="leave">
      <div class="leave-field-block">
        <label>Pilih Pegawai</label>
        <div class="leave-shell">
          <select name="employee_id">
            <option value="0">Semua Pegawai</option>
            <?php foreach ($employees as $employee): ?>
            <option value="<?php echo e($employee['id']); ?>" <?php echo $employeeId === (int) $employee['id'] ? 'selected' : ''; ?>><?php echo e($employee['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="leave-field-block">
        <label>Tanggal Mulai</label>
        <div class="leave-shell">
          <input type="date" name="start_date" value="<?php echo e($startDate); ?>">
        </div>
      </div>
      <div class="leave-field-block">
        <label>Tanggal Akhir</label>
        <div class="leave-shell">
          <input type="date" name="end_date" value="<?php echo e($endDate); ?>">
        </div>
      </div>
      <div class="leave-submit-block">
        <button class="leave-submit-btn" type="submit">
          <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6"></circle><path d="m20 20-3.5-3.5"></path></svg>
          Cari Data
        </button>
      </div>
    </form>

    <div class="leave-table-wrap">
      <table class="leave-table-clean">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama Pegawai</th>
            <th>Lokasi ID</th>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th>Alasan</th>
            <th>Foto</th>
            <th>Manager</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($entries as $i => $row): ?>
          <tr>
            <td class="leave-number"><?php echo e(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></td>
            <td class="leave-name-cell"><?php echo e($row['employee_name'] ?? '-'); ?></td>
            <td><?php echo e((string) ($row['lokasi_id'] ?? '-')); ?></td>
            <td><?php echo e($row['leave_type'] ?? '-'); ?></td>
            <td><?php echo leave_range_label($row['start_date'] ?? '', $row['end_date'] ?? ''); ?></td>
            <td><?php echo e($row['reason'] ?: '-'); ?></td>
            <td>
              <div class="leave-photo-box">
                <?php if (!empty($row['photo_path'])): ?>
                  <img src="<?php echo e($row['photo_path']); ?>" alt="Cuti">
                <?php else: ?>
                  <img src="assets/profile-avatar.svg" alt="Cuti">
                <?php endif; ?>
              </div>
            </td>
            <td>
              <div style="display:grid;gap:4px">
                <strong><?php echo e($row['manager_name'] ?? '-'); ?></strong>
                <small style="color:#94a3b8">Mgr: <?php echo e(strtoupper((string) ($row['manager_status'] ?? 'pending'))); ?> · SA: <?php echo e(strtoupper((string) ($row['superadmin_status'] ?? 'pending'))); ?></small>
              </div>
            </td>
            <td><span class="leave-status approved"><?php echo e(strtoupper((string) ($row['status'] ?? 'pending'))); ?></span></td>
            <td>
              <div class="leave-action-row">
                <?php $canManagerApprove = $currentUserId > 0 && $currentUserId === (int) ($row['manager_id'] ?? 0) && strtolower((string) ($row['manager_status'] ?? 'pending')) === 'pending'; ?>
                <?php $canSuperApprove = $isSuperadminLeave && strtolower((string) ($row['superadmin_status'] ?? 'pending')) !== 'approved' && strtolower((string) ($row['status'] ?? '')) !== 'rejected'; ?>
                <?php if ($canManagerApprove || $canSuperApprove): ?>
                  <form method="post" action="index.php?route=leave/action" style="display:flex;gap:8px;flex-wrap:wrap">
                    <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                    <input type="text" name="note" placeholder="Catatan approval" style="height:38px;border:1px solid #dbe4f0;border-radius:12px;padding:0 12px">
                    <button type="submit" name="decision" value="approve" class="leave-approve-pill" style="border:none;cursor:pointer"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10"></path></svg> APPROVE</button>
                    <button type="submit" name="decision" value="reject" class="leave-delete-btn" title="Tolak" style="width:auto;padding:0 12px;border-radius:999px">Tolak</button>
                  </form>
                <?php else: ?>
                  <span class="leave-approve-pill"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10"></path></svg> <?php echo e(strtoupper((string) ($row['status'] ?? 'pending'))); ?></span>
                <?php endif; ?>
                <form method="post" action="index.php?route=leave/delete" onsubmit="return confirm('Hapus pengajuan cuti ini?');">
                  <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                  <button type="submit" class="leave-delete-btn" title="Hapus">
                    <svg viewBox="0 0 24 24"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (!$entries): ?>
          <tr><td colspan="10" class="leave-empty">Belum ada data cuti.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
