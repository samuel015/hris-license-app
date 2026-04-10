<?php $isEdit = !empty($row['id']); ?>
<style>
body[data-route="payroll/form"] .page-body{padding:20px 24px 32px!important}
.payf-shell{max-width:980px;margin:0 auto;display:grid;gap:18px}
.payf-head{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.payf-title-wrap{display:grid;gap:6px}
.payf-title-wrap h1{margin:0;font-size:30px;font-weight:900;color:#18233d}
.payf-title-wrap p{margin:0;color:#7d8ca5;font-size:14px}
.payf-back{height:40px;padding:0 18px;border-radius:14px;border:1px solid #dbe4ef;background:#fff;color:#425473;text-decoration:none;display:inline-flex;align-items:center;font-weight:800}
.payf-card{background:#fff;border:1px solid #e4ebf3;border-radius:28px;padding:24px 24px 26px;box-shadow:0 14px 36px rgba(15,23,42,.06)}
.payf-card h3{margin:0 0 6px;font-size:18px;color:#1d2742}
.payf-card p{margin:0 0 18px;color:#7f8da7;font-size:13px}
.payf-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px 18px}
.payf-field{display:grid;gap:8px}
.payf-field label{font-size:11px;font-weight:900;letter-spacing:.12em;text-transform:uppercase;color:#9cabbe}
.payf-field input,.payf-field select{height:46px;border-radius:16px;border:1px solid #dbe4ef;background:#f8fbff;padding:0 14px;font-size:14px;font-weight:700;color:#33435f;font-family:inherit;outline:none}
.payf-actions{display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap}
.payf-submit,.payf-cancel{height:46px;padding:0 22px;border-radius:16px;text-decoration:none;border:none;font-size:14px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}
.payf-submit{background:#3550d8;color:#fff;box-shadow:0 14px 28px rgba(53,80,216,.22)}
.payf-cancel{background:#fff;border:1px solid #dbe4ef;color:#4a5d7d}
@media (max-width:900px){.payf-grid{grid-template-columns:1fr 1fr}}
@media (max-width:700px){body[data-route="payroll/form"] .page-body{padding:14px!important}.payf-grid{grid-template-columns:1fr}.payf-card{padding:18px}}
</style>

<form method="post" action="index.php?route=payroll/save" class="payf-shell">
    <input type="hidden" name="id" value="<?php echo e($row['id'] ?? ''); ?>">
    <div class="payf-head">
        <div class="payf-title-wrap">
            <h1><?php echo $isEdit ? 'Edit Payroll' : 'Tambah Payroll'; ?></h1>
            <p>Atur periode payroll, komponen pembayaran, dan potongan utama dalam satu layar.</p>
        </div>
        <a class="payf-back" href="index.php?route=payroll">Kembali</a>
    </div>

    <div class="payf-card">
        <h3>Periode Payroll</h3>
        <p>Pilih pegawai dan tentukan periode penggajian yang akan diproses.</p>
        <div class="payf-grid">
            <div class="payf-field">
                <label>Pegawai</label>
                <select name="user_id">
                    <?php foreach ($users as $user): ?>
                        <option value="<?php echo e($user['id']); ?>" <?php echo (isset($row['user_id']) && (int) $row['user_id'] === (int) $user['id']) ? 'selected' : ''; ?>><?php echo e($user['name'] . ' - ' . ($user['nama_jabatan'] ?? '-')); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="payf-field">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="<?php echo e($row['tanggal_mulai'] ?? date('Y-m-01')); ?>">
            </div>
            <div class="payf-field">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="<?php echo e($row['tanggal_akhir'] ?? date('Y-m-t')); ?>">
            </div>
        </div>
    </div>

    <div class="payf-card">
        <h3>Komponen Perhitungan</h3>
        <p>Isi nominal komponen utama yang dipakai saat generate payroll.</p>
        <div class="payf-grid">
            <div class="payf-field"><label>Uang Kehadiran / Hari</label><input type="number" name="uang_kehadiran" value="<?php echo e($row['uang_kehadiran'] ?? '0'); ?>"></div>
            <div class="payf-field"><label>Potongan Terlambat (10.000 x max 5x / bulan)</label><input type="number" name="uang_terlambat" value="<?php echo e($row['uang_terlambat'] ?? '0'); ?>"></div>
            <div class="payf-field"><label>Kasbon Obat / Bulan</label><input type="number" name="uang_izin" value="<?php echo e($row['uang_izin'] ?? '0'); ?>"></div>
            <div class="payf-field"><label>Potongan Mangkir</label><input type="number" name="uang_mangkir" value="<?php echo e($row['uang_mangkir'] ?? '0'); ?>"></div>
            <div class="payf-field"><label>Bonus Pribadi</label><input type="number" name="bonus_pribadi" value="<?php echo e($row['bonus_pribadi'] ?? '0'); ?>"></div>
            <div class="payf-field"><label>Saldo Kasbon / Bulan</label><input type="number" name="bayar_kasbon" value="<?php echo e($row['bayar_kasbon'] ?? '0'); ?>"></div>
        </div>
    </div>

    <div class="payf-actions">
        <a class="payf-cancel" href="index.php?route=payroll">Batal</a>
        <button class="payf-submit" type="submit"><?php echo $isEdit ? 'Simpan Perubahan' : 'Simpan Payroll'; ?></button>
    </div>
</form>
