<?php $isEdit = !empty($row['id']); ?>
<div class="page-header"><div class="page-heading"><div class="eyebrow-pill"><?php echo $isEdit ? 'Edit Shift' : 'Tambah Shift'; ?></div><h1><?php echo $isEdit ? 'Edit Shift' : 'Tambah Shift'; ?></h1><p>Form shift dibuat lebih rapi agar pengisian jam kerja lebih cepat.</p></div><div class="header-actions"><a class="btn btn-outline" href="index.php?route=shifts">Kembali</a></div></div>
<form method="post" action="index.php?route=shifts/save" class="form-shell">
    <input type="hidden" name="id" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="card form-section">
        <h3>Informasi Shift</h3><p>Isi nama shift dan rentang jam kerjanya.</p>
        <div class="form-grid">
            <div><label>Nama Shift</label><input type="text" name="nama_shift" value="<?php echo e($row['nama_shift'] ?? ''); ?>" placeholder="Contoh: Shift Pagi" required></div>
            <div><label>Jam Masuk</label><input type="time" name="jam_masuk" value="<?php echo e($row['jam_masuk'] ?? ''); ?>"></div>
            <div><label>Jam Keluar</label><input type="time" name="jam_keluar" value="<?php echo e($row['jam_keluar'] ?? ''); ?>"></div>
            <div><label>Mulai Istirahat</label><input type="time" name="jam_mulai_istirahat" value="<?php echo e($row['jam_mulai_istirahat'] ?? ''); ?>"></div>
            <div><label>Selesai Istirahat</label><input type="time" name="jam_selesai_istirahat" value="<?php echo e($row['jam_selesai_istirahat'] ?? ''); ?>"></div>
        </div>
    </div>
    <div class="actions"><button class="btn" type="submit"><?php echo $isEdit ? 'Simpan Perubahan' : 'Simpan Shift'; ?></button><a class="btn btn-outline" href="index.php?route=shifts">Batal</a></div>
</form>
