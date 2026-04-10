<?php
$employees = $employees ?? [];
$leaveTypes = $leaveTypes ?? [];
$selectedUserId = (int) ($selectedUserId ?? 0);
$lockEmployee = !empty($lockEmployee);
?>
<div class="leave-form-clean-page">
  <div class="leave-form-topbar">
    <a class="leave-back-link" href="index.php?route=leave">
      <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
    </a>
    <div>
      <h1>Formulir Cuti</h1>
      <p>Ajukan cuti dan izin untuk pegawai</p>
    </div>
  </div>

  <div class="leave-form-card-clean">
    <form method="post" action="index.php?route=leave/save" enctype="multipart/form-data">
      <div class="leave-form-grid-clean">
        <div class="leave-form-field">
          <label>Nama Pegawai</label>
          <div class="leave-form-shell">
            <?php if ($lockEmployee && !empty($employees[0])): ?>
              <input type="hidden" name="user_id" value="<?php echo e($employees[0]['id']); ?>">
              <input type="text" value="<?php echo e($employees[0]['name']); ?>" readonly>
            <?php else: ?>
            <select name="user_id" required>
              <option value="">Pilih Pegawai</option>
              <?php foreach ($employees as $employee): ?>
              <option value="<?php echo e($employee['id']); ?>" data-manager-name="<?php echo e($employee['manager_name'] ?? '-'); ?>" <?php echo $selectedUserId === (int) $employee['id'] ? 'selected' : ''; ?>><?php echo e($employee['name']); ?></option>
              <?php endforeach; ?>
            </select>
            <?php endif; ?>
          </div>
        </div>
        <div class="leave-form-field">
          <label>Manager Tujuan</label>
          <div class="leave-form-shell"><input type="text" value="Pilih pegawai terlebih dahulu" data-manager-display readonly></div>
        </div>
        <div class="leave-form-field">
          <label>Nama Cuti</label>
          <div class="leave-form-shell">
            <select name="leave_type" required>
              <option value="">Pilih Cuti</option>
              <?php foreach ($leaveTypes as $type): ?>
              <option value="<?php echo e($type); ?>"><?php echo e($type); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="leave-form-field">
          <label>Tanggal Mulai</label>
          <div class="leave-form-shell"><input type="date" name="start_date" required></div>
        </div>
        <div class="leave-form-field">
          <label>Tanggal Akhir</label>
          <div class="leave-form-shell"><input type="date" name="end_date" required></div>
        </div>

        <div class="leave-form-field full">
          <label>Unggah Foto</label>
          <label class="leave-upload-panel">
            <div class="leave-upload-icon"><?php echo nav_icon('documents'); ?></div>
            <div>
              <strong>Tidak ada file yang dipilih</strong>
              <span>Upload foto dokumen (Max. 5MB)</span>
            </div>
            <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" hidden>
          </label>
        </div>

        <div class="leave-form-field full">
          <label>Alasan Cuti</label>
          <div class="leave-form-shell textarea"><textarea name="reason" placeholder="Tulis alasan pengajuan cuti disini..."></textarea></div>
        </div>
      </div>
      <div class="leave-form-actions">
        <a class="leave-cancel-btn" href="index.php?route=leave">Batal</a>
        <button type="submit" class="leave-save-btn">
          <?php echo nav_icon('contract'); ?>
          Simpan Pengajuan
        </button>
      </div>
    </form>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var input = document.querySelector('.leave-upload-panel input[type=file]');
  var strong = document.querySelector('.leave-upload-panel strong');
  var employeeSelect = document.querySelector('select[name=user_id]');
  var managerDisplay = document.querySelector('[data-manager-display]');
  if (input && strong) {
    input.addEventListener('change', function(){
      strong.textContent = input.files && input.files[0] ? input.files[0].name : 'Tidak ada file yang dipilih';
    });
  }
  function syncManager(){
    if (!employeeSelect || !managerDisplay) return;
    var option = employeeSelect.options[employeeSelect.selectedIndex];
    managerDisplay.value = option ? (option.getAttribute('data-manager-name') || '-') : '-';
  }
  if (employeeSelect) { employeeSelect.addEventListener('change', syncManager); syncManager(); }
});
</script>
