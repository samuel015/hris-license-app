<?php
$row = $row ?? [];
$employees = $employees ?? [];
?>
<div class="kontrak-form-page">
    <div class="surface-card">
        <div class="surface-header">
            <div class="surface-title">
                <h3><?php echo !empty($row['id']) ? 'Edit Kontrak' : 'Tambah Kontrak'; ?></h3>
                <p>Isi data kontrak pegawai dengan ringkas dan jelas.</p>
            </div>
        </div>
        <div class="surface-body">
            <form class="form-shell" method="post" action="index.php?route=contracts/save">
                <input type="hidden" name="id" value="<?php echo e($row['id'] ?? ''); ?>">
                <div class="form-grid">
                    <div class="field-group">
                        <label>Pilih Pegawai</label>
                        <select name="user_id">
                            <option value="">Pilih pegawai</option>
                            <?php foreach ($employees as $employee): ?>
                            <option value="<?php echo e($employee['id']); ?>" <?php echo (string) ($row['user_id'] ?? '') === (string) $employee['id'] ? 'selected' : ''; ?>><?php echo e($employee['name']); ?><?php echo !empty($employee['jabatan_name']) ? ' - ' . e($employee['jabatan_name']) : ''; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Jenis Kontrak</label>
                        <input type="text" name="jenis_kontrak" value="<?php echo e($row['jenis_kontrak'] ?? ''); ?>" placeholder="PKWT / PKWTT" required>
                    </div>
                    <div class="field-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="<?php echo e($row['tanggal_mulai'] ?? ''); ?>">
                    </div>
                    <div class="field-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" value="<?php echo e($row['tanggal_selesai'] ?? ''); ?>">
                    </div>
                    <div class="field-group">
                        <label>Status</label>
                        <select name="status">
                            <?php $currentStatus = strtolower((string) ($row['status'] ?? 'aktif')); ?>
                            <?php foreach (['aktif', 'akan berakhir', 'habis'] as $status): ?>
                            <option value="<?php echo e($status); ?>" <?php echo $currentStatus === $status ? 'selected' : ''; ?>><?php echo e(ucfirst($status)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Jabatan</label>
                        <input type="text" name="employee_job" value="<?php echo e($row['employee_job'] ?? ''); ?>" placeholder="Dokter / Content Creator">
                    </div>
                    <div class="field-group" style="grid-column:1 / -1;">
                        <label>Keterangan</label>
                        <textarea name="keterangan" placeholder="Catatan tambahan"><?php echo e($row['keterangan'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="actions" style="margin-top:18px;">
                    <button class="btn" type="submit">Simpan Kontrak</button>
                    <a class="btn btn-outline" href="index.php?route=contracts">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
