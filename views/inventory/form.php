<?php $isEdit = !empty($row['id']); ?>
<style>
.inv-form-shell{max-width:520px;background:#fff;border:1px solid #edf1f7;border-radius:28px;box-shadow:0 20px 40px rgba(17,24,39,.08);overflow:hidden}
.inv-form-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:22px 24px;border-bottom:1px solid #eef2f8}
.inv-form-head h1{margin:0;font-size:19px;color:#1d2a43;font-weight:800}
.inv-form-head p{margin:4px 0 0;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#9aa8c0}
.inv-close{width:36px;height:36px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border:1px solid #ebeff5;color:#9aa8c0;background:#fff}
.inv-close svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:2}
.inv-form-body{padding:24px}
.inv-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px 18px}
.inv-grid .full{grid-column:1/-1}
.inv-label{display:block;margin:0 0 8px;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:#8293ad}
.inv-input,.inv-select,.inv-textarea{width:100%;border:1px solid #dde6f1;background:#f9fbff;border-radius:18px;padding:15px 18px;font-size:14px;color:#20314d;outline:none;box-sizing:border-box}
.inv-textarea{min-height:118px;resize:vertical}
.inv-actions{display:flex;justify-content:flex-end;gap:12px;padding-top:18px;margin-top:10px;border-top:1px solid #edf2f8}
.inv-btn-cancel,.inv-btn-save{height:42px;padding:0 22px;border-radius:16px;border:none;text-decoration:none;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}
.inv-btn-cancel{background:#eef2f6;color:#5d6f8b}
.inv-btn-save{background:#294bbc;color:#fff;box-shadow:0 14px 28px rgba(41,75,188,.22)}
@media(max-width:720px){.inv-form-shell{max-width:none}.inv-grid{grid-template-columns:1fr}.inv-grid .full{grid-column:auto}}
</style>
<div class="inv-form-shell">
  <div class="inv-form-head">
    <div>
      <h1><?php echo $isEdit ? 'Edit Barang' : 'Tambah Barang Baru'; ?></h1>
      <p>Input data inventory</p>
    </div>
    <a class="inv-close" href="<?php echo e(route_url('inventory')); ?>" aria-label="Tutup">
      <svg viewBox="0 0 24 24"><path d="m6 6 12 12"></path><path d="M18 6 6 18"></path></svg>
    </a>
  </div>

  <form method="post" action="<?php echo e(route_url('inventory/save')); ?>" class="inv-form-body">
    <input type="hidden" name="id" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="inv-grid">
      <div>
        <label class="inv-label">Kode Barang</label>
        <input class="inv-input" type="text" name="kode_barang" value="<?php echo e($row['kode_barang'] ?? ''); ?>" placeholder="Contoh: KB-001">
      </div>
      <div>
        <label class="inv-label">Stok</label>
        <input class="inv-input" type="number" step="0.01" name="stok" value="<?php echo e($row['stok'] ?? '1'); ?>" placeholder="Jumlah item">
      </div>
      <div class="full">
        <label class="inv-label">Nama Barang</label>
        <input class="inv-input" type="text" name="nama_barang" value="<?php echo e($row['nama_barang'] ?? ''); ?>" placeholder="Masukkan nama barang lengkap" required>
      </div>
      <div>
        <label class="inv-label">UOM (Satuan)</label>
        <input class="inv-input" type="text" name="uom" value="<?php echo e($row['uom'] ?? ''); ?>" placeholder="Contoh: Unit, Box, Pcs">
      </div>
      <div>
        <label class="inv-label">Lokasi</label>
        <select class="inv-select" name="lokasi_id">
          <option value="">-- Pilih Lokasi --</option>
          <?php foreach ($lokasis as $lokasi): ?>
            <option value="<?php echo e($lokasi['id']); ?>" <?php echo (isset($row['lokasi_id']) && (int) $row['lokasi_id'] === (int) $lokasi['id']) ? 'selected' : ''; ?>><?php echo e($lokasi['nama_lokasi']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="full">
        <label class="inv-label">Divisi / Jabatan</label>
        <select class="inv-select" name="jabatan_id">
          <option value="">-- Pilih Divisi --</option>
          <?php foreach ($jabatans as $jabatan): ?>
            <option value="<?php echo e($jabatan['id']); ?>" <?php echo (isset($row['jabatan_id']) && (int) $row['jabatan_id'] === (int) $jabatan['id']) ? 'selected' : ''; ?>><?php echo e($jabatan['nama_jabatan']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="full">
        <label class="inv-label">Description</label>
        <textarea class="inv-textarea" name="desc" placeholder="Tambahkan catatan atau deskripsi barang...
"><?php echo e($row['desc'] ?? ''); ?></textarea>
      </div>
    </div>
    <div class="inv-actions">
      <a class="inv-btn-cancel" href="<?php echo e(route_url('inventory')); ?>">Batal</a>
      <button class="inv-btn-save" type="submit"><?php echo $isEdit ? 'Simpan Perubahan' : 'Simpan Barang'; ?></button>
    </div>
  </form>
</div>
