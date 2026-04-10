<?php
$isEdit = !empty($row['id']);
$currentRoleId = isset($row['role_id']) ? (int) $row['role_id'] : 0;
$currentLocationId = isset($row['lokasi_id']) ? (int) $row['lokasi_id'] : 0;
$currentJabatanId = isset($row['jabatan_id']) ? (int) $row['jabatan_id'] : 0;
$currentDivisionId = isset($row['division_id']) ? (int) $row['division_id'] : 0;
$currentTaxStatus = isset($row['status_pajak_id']) ? (int) $row['status_pajak_id'] : 0;
$currentDashboard = strtolower((string) ($row['is_admin'] ?? 'user'));
if (!in_array($currentDashboard, ['user', 'admin', 'superadmin'], true)) {
    $currentDashboard = 'user';
}
$photo = trim((string) ($row['foto_karyawan'] ?? ''));
$facePhoto = trim((string) ($row['foto_face_recognition'] ?? ''));
$faceRegisteredAt = trim((string) ($row['face_registered_at'] ?? ''));
$avatarLetter = strtoupper(substr(trim((string) ($row['name'] ?? 'P')), 0, 1));
$pageTitle = $isEdit ? 'Edit Pegawai' : 'Tambah Pegawai';
$pageSubtitle = $isEdit ? 'Perbarui data lengkap pegawai' : 'Isi data lengkap pegawai baru';
$managers = $managers ?? [];
$yearNow = date('Y');
$defaultPkwt = 'PKWT-' . $yearNow . '-0001';
$defaultContract = 'KONTRAK-' . $yearNow . '-0001';
$quotaDefaults = [
    'izin_cuti' => isset($row['izin_cuti']) ? (int) $row['izin_cuti'] : 12,
    'izin_lainnya' => isset($row['izin_lainnya']) ? (int) $row['izin_lainnya'] : 3,
    'izin_telat' => isset($row['izin_telat']) ? (int) $row['izin_telat'] : 3,
    'izin_pulang_cepat' => isset($row['izin_pulang_cepat']) ? (int) $row['izin_pulang_cepat'] : 3,
];
$moneyFields = [
    'gaji_pokok' => (int) ($row['gaji_pokok'] ?? 0),
    'tunjangan_makan' => (int) ($row['tunjangan_makan'] ?? 0),
    'tunjangan_transport' => (int) ($row['tunjangan_transport'] ?? 0),
    'tunjangan_bpjs_kesehatan' => (int) ($row['tunjangan_bpjs_kesehatan'] ?? 0),
    'tunjangan_bpjs_ketenagakerjaan' => (int) ($row['tunjangan_bpjs_ketenagakerjaan'] ?? 0),
    'lembur' => (int) ($row['lembur'] ?? 0),
    'kehadiran' => (int) ($row['kehadiran'] ?? 0),
    'thr' => (int) ($row['thr'] ?? 0),
    'bonus_pribadi' => (int) ($row['bonus_pribadi'] ?? 0),
    'bonus_team' => (int) ($row['bonus_team'] ?? 0),
    'bonus_jackpot' => (int) ($row['bonus_jackpot'] ?? 0),
    'izin' => (int) ($row['izin'] ?? 0),
    'terlambat' => (int) ($row['terlambat'] ?? 0),
    'mangkir' => (int) ($row['mangkir'] ?? 0),
    'saldo_kasbon' => (int) ($row['saldo_kasbon'] ?? 0),
    'potongan_bpjs_kesehatan' => (int) ($row['potongan_bpjs_kesehatan'] ?? 0),
    'potongan_bpjs_ketenagakerjaan' => (int) ($row['potongan_bpjs_ketenagakerjaan'] ?? 0),
];
$steps = [
    ['label' => 'Data Pribadi', 'icon' => 'profile'],
    ['label' => 'Kontrak & Rekening', 'icon' => 'contract'],
    ['label' => 'Cuti & Izin', 'icon' => 'leave'],
    ['label' => 'Penjumlahan Gaji', 'icon' => 'report'],
    ['label' => 'Pengurangan Gaji', 'icon' => 'division'],
];
?>
<div class="employee-create-shell">
    <form method="post" action="index.php?route=employees/save" enctype="multipart/form-data" class="employee-create-page" data-employee-create-form>
        <input type="hidden" name="id" value="<?php echo e($row['id'] ?? ''); ?>">
        <input type="hidden" name="existing_foto_karyawan" value="<?php echo e($row['foto_karyawan'] ?? ''); ?>">
        <input type="hidden" name="existing_foto_face_recognition" value="<?php echo e($row['foto_face_recognition'] ?? ''); ?>">
        <input type="hidden" name="existing_face_registered_at" value="<?php echo e($row['face_registered_at'] ?? ''); ?>">
        <input type="hidden" name="division_id" value="<?php echo e($currentDivisionId); ?>">

        <div class="employee-create-header">
            <div class="employee-create-heading">
                <a class="employee-create-back" href="index.php?route=employees" aria-label="Kembali ke daftar pegawai">
                    <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
                </a>
                <div>
                    <h1><?php echo e($pageTitle); ?></h1>
                    <p><?php echo e($pageSubtitle); ?></p>
                </div>
            </div>
            <div class="employee-create-actions">
                <a class="employee-create-btn light" href="index.php?route=employees">
                    <svg viewBox="0 0 24 24"><path d="m15 9-6 6"></path><path d="m9 9 6 6"></path></svg>
                    <span>Batal</span>
                </a>
                <button class="employee-create-btn primary" type="submit">
                    <svg viewBox="0 0 24 24"><path d="M4 7a2 2 0 0 1 2-2h9l5 5v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"></path><path d="M8 5v5h8"></path><path d="M9 15h6"></path></svg>
                    <span><?php echo $isEdit ? 'Simpan Perubahan' : 'Simpan Pegawai'; ?></span>
                </button>
            </div>
        </div>

        <div class="employee-create-tabs" role="tablist" aria-label="Langkah tambah pegawai">
            <?php foreach ($steps as $index => $step): ?>
                <button
                    type="button"
                    class="employee-create-tab<?php echo $index === 0 ? ' active' : ''; ?>"
                    data-employee-step-tab="<?php echo e((string) $index); ?>"
                    role="tab"
                    aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                >
                    <span class="employee-create-tab-icon"><?php echo nav_icon($step['icon']); ?></span>
                    <span><?php echo e($step['label']); ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="employee-create-panels">
            <section class="employee-create-panel" data-employee-step-panel="0">
                <div class="employee-create-card employee-create-card-photo">
                    <div class="employee-section-head">
                        <span class="employee-section-icon purple">
                            <svg viewBox="0 0 24 24"><path d="M8 7h2l1.2-2h1.6L14 7h2a3 3 0 0 1 3 3v5a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3v-5a3 3 0 0 1 3-3Z"></path><circle cx="12" cy="12.5" r="3"></circle></svg>
                        </span>
                        <div>
                            <h2>Foto Pegawai</h2>
                        </div>
                    </div>
                    <div class="employee-photo-grid create">
                        <label class="employee-upload-box create" for="foto_karyawan">
                            <input id="foto_karyawan" type="file" name="foto_karyawan" accept="image/png,image/jpeg,image/webp" hidden>
                            <div class="employee-upload-preview" data-photo-preview <?php echo $photo !== '' ? 'style="background-image:url(\'' . e($photo) . '\')"' : ''; ?>>
                                <span class="employee-upload-letter"><?php echo e($avatarLetter ?: 'P'); ?></span>
                            </div>
                            <div class="employee-upload-placeholder" data-upload-placeholder <?php echo $photo !== '' ? 'hidden' : ''; ?>>
                                <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="14" rx="3"></rect><circle cx="9" cy="10" r="1.5"></circle><path d="m20 15-4.2-4.2a2 2 0 0 0-2.8 0L7 17"></path></svg>
                                <strong>Upload</strong>
                            </div>
                        </label>
                        <div class="employee-upload-copy create">
                            <h3>Upload foto pegawai</h3>
                            <p>Format JPG atau PNG, maks. 2MB</p>
                            <p>Ukuran disarankan: 400×400px</p>
                        </div>
                    </div>
                </div>

                <div class="employee-create-card employee-create-card-photo" style="margin-top:18px;">
                    <div class="employee-section-head">
                        <span class="employee-section-icon soft"><?php echo nav_icon('attendance'); ?></span>
                        <div>
                            <h2>Verifikasi Wajah Pegawai</h2>
                            <p class="text-muted" style="margin:6px 0 0;">Referensi ini dipakai HR untuk absensi wajah dan validasi identitas.</p>
                        </div>
                    </div>
                    <div class="employee-photo-grid create">
                        <label class="employee-upload-box create" for="face_photo">
                            <input id="face_photo" type="file" name="face_photo" accept="image/png,image/jpeg,image/webp" hidden>
                            <div class="employee-upload-preview" data-face-preview <?php echo $facePhoto !== '' ? 'style="background-image:url(\'' . e($facePhoto) . '\')"' : ''; ?>>
                                <span class="employee-upload-letter"><?php echo e($avatarLetter ?: 'P'); ?></span>
                            </div>
                            <div class="employee-upload-placeholder" data-face-placeholder <?php echo $facePhoto !== '' ? 'hidden' : ''; ?>>
                                <svg viewBox="0 0 24 24"><path d="M15 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"></path><path d="M4 20a8 8 0 1 1 16 0"></path></svg>
                                <strong>Upload Wajah</strong>
                            </div>
                        </label>
                        <div class="employee-upload-copy create">
                            <h3>Referensi wajah</h3>
                            <p>Format JPG, PNG, atau WEBP. Gunakan selfie depan yang jelas.</p>
                            <p>Status: <strong><?php echo $facePhoto !== '' ? 'Sudah terverifikasi' : 'Belum ada referensi wajah'; ?></strong></p>
                            <?php if ($faceRegisteredAt !== ''): ?>
                                <p>Tersimpan pada <?php echo e(date('d M Y H:i', strtotime($faceRegisteredAt))); ?></p>
                            <?php else: ?>
                                <p>Belum pernah disimpan dari form pegawai.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>


                <div class="employee-create-card">
                    <div class="employee-section-head">
                        <span class="employee-section-icon soft"><?php echo nav_icon('profile'); ?></span>
                        <div>
                            <h2>Data Pribadi</h2>
                        </div>
                    </div>
                    <div class="employee-field-grid create two-col">
                        <div class="employee-field">
                            <label>NAMA PEGAWAI *</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('profile'); ?><input type="text" name="name" value="<?php echo e($row['name'] ?? ''); ?>" placeholder="Nama lengkap" required></div>
                        </div>
                        <div class="employee-field">
                            <label>EMAIL</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('document'); ?><input type="email" name="email" value="<?php echo e($row['email'] ?? ''); ?>" placeholder="email@perusahaan.com"></div>
                        </div>
                        <div class="employee-field">
                            <label>NOMOR HANDPHONE</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('attendance'); ?><input type="text" name="telepon" value="<?php echo e($row['telepon'] ?? ''); ?>" placeholder="08-xxxxxxxxxx"></div>
                        </div>
                        <div class="employee-field">
                            <label>KONTAK DARURAT - NAMA</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('profile'); ?><input type="text" name="kontak_darurat_nama" value="<?php echo e($row['kontak_darurat_nama'] ?? ''); ?>" placeholder="Nama kontak darurat"></div>
                        </div>
                        <div class="employee-field">
                            <label>KONTAK DARURAT - NO TLP</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('attendance'); ?><input type="text" name="kontak_darurat_telepon" value="<?php echo e($row['kontak_darurat_telepon'] ?? ''); ?>" placeholder="08-xxxxxxxxxx"></div>
                        </div>
                        <div class="employee-field">
                            <label>KONTAK DARURAT - HUBUNGAN</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('profile'); ?>
                                <select name="kontak_darurat_hubungan">
                                    <option value="">Pilih hubungan</option>
                                    <?php foreach (['Istri', 'Suami', 'Anak', 'Saudara'] as $hubungan): ?>
                                        <option value="<?php echo e($hubungan); ?>" <?php echo (($row['kontak_darurat_hubungan'] ?? '') === $hubungan) ? 'selected' : ''; ?>><?php echo e($hubungan); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="employee-field">
                            <label>USERNAME *</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('profile'); ?><input type="text" name="username" value="<?php echo e($row['username'] ?? ''); ?>" placeholder="Username login" required></div>
                        </div>
                        <div class="employee-field">
                            <label>PASSWORD <?php echo $isEdit ? '' : '*'; ?></label>
                            <div class="employee-input-shell create"><?php echo nav_icon('role'); ?><input type="password" name="password" placeholder="Kata sandi" <?php echo $isEdit ? '' : 'required'; ?>></div>
                        </div>
                        <div class="employee-field">
                            <label>LOKASI KANTOR</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('location'); ?>
                                <select name="lokasi_id">
                                    <option value="">Pilih lokasi</option>
                                    <?php foreach (($locations ?? []) as $location): ?>
                                        <option value="<?php echo e($location['id']); ?>" <?php echo $currentLocationId === (int) $location['id'] ? 'selected' : ''; ?>><?php echo e($location['nama_lokasi']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="employee-field">
                            <label>TANGGAL LAHIR</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('leave'); ?><input type="date" name="tgl_lahir" value="<?php echo e($row['tgl_lahir'] ?? ''); ?>"></div>
                        </div>
                        <div class="employee-field">
                            <label>TANGGAL MASUK</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('leave'); ?><input type="date" id="pegawai_tgl_join" name="tgl_join" value="<?php echo e($row['tgl_join'] ?? ''); ?>"></div>
                        </div>
                        <div class="employee-field">
                            <label>MASA KERJA</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('shift'); ?><input type="text" id="pegawai_masa_kerja" placeholder="Otomatis dihitung" readonly></div>
                        </div>
                        <div class="employee-field">
                            <label>ROLE *</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('role'); ?>
                                <select name="role_id" required>
                                    <option value="">Pilih role</option>
                                    <?php foreach (($roles ?? []) as $role): ?>
                                        <option value="<?php echo e($role['id']); ?>" <?php echo $currentRoleId === (int) $role['id'] ? 'selected' : ''; ?>><?php echo e($role['nama_role']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="employee-field">
                            <label>MANAGER</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('employees'); ?>
                                <select name="manager_id">
                                    <option value="">Pilih manager</option>
                                    <?php foreach (($managers ?? []) as $manager): ?>
                                        <option value="<?php echo e($manager['id']); ?>" <?php echo ((int) ($row['manager_id'] ?? 0) === (int) $manager['id']) ? 'selected' : ''; ?>><?php echo e($manager['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="employee-field">
                            <label>GENDER</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('profile'); ?>
                                <select name="gender">
                                    <option value="">Pilih gender</option>
                                    <option value="Laki-laki" <?php echo (($row['gender'] ?? '') === 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="Perempuan" <?php echo (($row['gender'] ?? '') === 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="employee-field">
                            <label>DASHBOARD</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('dashboard'); ?>
                                <select name="dashboard_access">
                                    <option value="user" <?php echo $currentDashboard === 'user' ? 'selected' : ''; ?>>User</option>
                                    <option value="admin" <?php echo in_array($currentDashboard, ['admin', 'superadmin'], true) ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="employee-field">
                            <label>STATUS PAJAK</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('document'); ?>
                                <select name="status_pajak_id">
                                    <option value="">Pilih status</option>
                                    <?php foreach (($taxOptions ?? []) as $taxId => $taxLabel): ?>
                                        <option value="<?php echo e($taxId); ?>" <?php echo $currentTaxStatus === (int) $taxId ? 'selected' : ''; ?>><?php echo e($taxLabel); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="employee-field">
                            <label>DIVISI / JABATAN</label>
                            <div class="employee-input-shell create is-select"><?php echo nav_icon('contract'); ?>
                                <select name="jabatan_id">
                                    <option value="">Pilih jabatan</option>
                                    <?php foreach (($jabatans ?? []) as $jabatan): ?>
                                        <option value="<?php echo e($jabatan['id']); ?>" <?php echo $currentJabatanId === (int) $jabatan['id'] ? 'selected' : ''; ?>><?php echo e($jabatan['nama_jabatan']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="employee-create-card">
                    <div class="employee-section-head">
                        <span class="employee-section-icon green"><?php echo nav_icon('location'); ?></span>
                        <div>
                            <h2>Alamat</h2>
                        </div>
                    </div>
                    <div class="employee-address-field create">
                        <label>ALAMAT LENGKAP</label>
                        <textarea name="alamat" placeholder="Masukkan alamat lengkap"><?php echo e($row['alamat'] ?? ''); ?></textarea>
                    </div>
                </div>
            </section>

            <section class="employee-create-panel" data-employee-step-panel="1" hidden>
                <div class="employee-create-card">
                    <div class="employee-section-head">
                        <span class="employee-section-icon red"><?php echo nav_icon('contract'); ?></span>
                        <div>
                            <h2>Informasi Kontrak</h2>
                        </div>
                    </div>
                    <div class="employee-field-grid create two-col">
                        <div class="employee-field">
                            <label>NOMOR PKWT</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('division'); ?><input type="text" name="no_pkwt" value="<?php echo e($row['no_pkwt'] ?? ''); ?>" placeholder="<?php echo e($defaultPkwt); ?>"></div>
                        </div>
                        <div class="employee-field">
                            <label>NOMOR KONTRAK</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('division'); ?><input type="text" name="no_kontrak" value="<?php echo e($row['no_kontrak'] ?? ''); ?>" placeholder="<?php echo e($defaultContract); ?>"></div>
                        </div>
                        <div class="employee-field">
                            <label>TANGGAL MULAI PKWT</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('leave'); ?><input type="date" name="tanggal_mulai_pkwt" value="<?php echo e($row['tanggal_mulai_pkwt'] ?? ''); ?>"></div>
                        </div>
                        <div class="employee-field">
                            <label>TANGGAL BERAKHIR PKWT</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('leave'); ?><input type="date" name="tanggal_berakhir_pkwt" value="<?php echo e($row['tanggal_berakhir_pkwt'] ?? ''); ?>"></div>
                        </div>
                    </div>
                </div>

                <div class="employee-create-card">
                    <div class="employee-section-head">
                        <span class="employee-section-icon blue"><?php echo nav_icon('finance'); ?></span>
                        <div>
                            <h2>Informasi Rekening</h2>
                        </div>
                    </div>
                    <div class="employee-field-grid create two-col">
                        <div class="employee-field">
                            <label>NOMOR REKENING</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('document'); ?><input type="text" name="rekening" value="<?php echo e($row['rekening'] ?? ''); ?>" placeholder="Nomor rekening bank"></div>
                        </div>
                        <div class="employee-field">
                            <label>NAMA PEMILIK REKENING</label>
                            <div class="employee-input-shell create"><?php echo nav_icon('profile'); ?><input type="text" name="nama_rekening" value="<?php echo e($row['nama_rekening'] ?? ''); ?>" placeholder="Sesuai buku tabungan"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="employee-create-panel" data-employee-step-panel="2" hidden>
                <div class="employee-create-card">
                    <div class="employee-section-head">
                        <span class="employee-section-icon teal"><?php echo nav_icon('leave'); ?></span>
                        <div>
                            <h2>Cuti & Izin</h2>
                        </div>
                    </div>
                    <div class="employee-quota-grid">
                        <div class="employee-quota-card quota-blue">
                            <span class="employee-quota-label">CUTI</span>
                            <div class="employee-quota-value-row">
                                <input type="number" min="0" name="izin_cuti" value="<?php echo e((string) $quotaDefaults['izin_cuti']); ?>">
                                <span>hari/tahun</span>
                            </div>
                        </div>
                        <div class="employee-quota-card quota-green">
                            <span class="employee-quota-label">IZIN MASUK</span>
                            <div class="employee-quota-value-row">
                                <input type="number" min="0" name="izin_lainnya" value="<?php echo e((string) $quotaDefaults['izin_lainnya']); ?>">
                                <span>hari/bulan</span>
                            </div>
                        </div>
                        <div class="employee-quota-card quota-orange">
                            <span class="employee-quota-label">IZIN TELAT</span>
                            <div class="employee-quota-value-row">
                                <input type="number" min="0" name="izin_telat" value="<?php echo e((string) $quotaDefaults['izin_telat']); ?>">
                                <span>hari/bulan</span>
                            </div>
                        </div>
                        <div class="employee-quota-card quota-pink">
                            <span class="employee-quota-label">PULANG CEPAT</span>
                            <div class="employee-quota-value-row">
                                <input type="number" min="0" name="izin_pulang_cepat" value="<?php echo e((string) $quotaDefaults['izin_pulang_cepat']); ?>">
                                <span>hari/bulan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="employee-create-panel" data-employee-step-panel="3" hidden>
                <div class="employee-create-card">
                    <div class="employee-section-head">
                        <span class="employee-section-icon green-soft"><?php echo nav_icon('report'); ?></span>
                        <div>
                            <h2>Penjumlahan Gaji</h2>
                        </div>
                    </div>
                    <div class="employee-money-grid">
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>Gaji Pokok</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="gaji_pokok" value="<?php echo e((string) $moneyFields['gaji_pokok']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>Tunjangan Makan</label><span>/ Hari</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="tunjangan_makan" value="<?php echo e((string) $moneyFields['tunjangan_makan']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>Tunjangan Transport</label><span>/ Hari</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="tunjangan_transport" value="<?php echo e((string) $moneyFields['tunjangan_transport']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>BPJS Kesehatan</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="tunjangan_bpjs_kesehatan" value="<?php echo e((string) $moneyFields['tunjangan_bpjs_kesehatan']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>BPJS Ketenagakerjaan</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="tunjangan_bpjs_ketenagakerjaan" value="<?php echo e((string) $moneyFields['tunjangan_bpjs_ketenagakerjaan']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>Lembur</label><span>/ Jam</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="lembur" value="<?php echo e((string) $moneyFields['lembur']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>100% Kehadiran</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="kehadiran" value="<?php echo e((string) $moneyFields['kehadiran']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>THR</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="thr" value="<?php echo e((string) $moneyFields['thr']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>Bonus Pribadi</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="bonus_pribadi" value="<?php echo e((string) $moneyFields['bonus_pribadi']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>Bonus Team</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="bonus_team" value="<?php echo e((string) $moneyFields['bonus_team']); ?>"></div>
                        </div>
                        <div class="employee-money-card">
                            <div class="employee-money-head"><label>Bonus Jackpot</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="bonus_jackpot" value="<?php echo e((string) $moneyFields['bonus_jackpot']); ?>"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="employee-create-panel" data-employee-step-panel="4" hidden>
                <div class="employee-create-card">
                    <div class="employee-section-head">
                        <span class="employee-section-icon pink-soft"><?php echo nav_icon('division'); ?></span>
                        <div>
                            <h2>Pengurangan Gaji</h2>
                        </div>
                    </div>
                    <div class="employee-money-grid compact">
                        <div class="employee-money-card danger">
                            <div class="employee-money-head"><label>Kasbon Obat</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="izin" value="<?php echo e((string) $moneyFields['izin']); ?>"></div>
                        </div>
                        <div class="employee-money-card danger">
                            <div class="employee-money-head"><label>Terlambat</label><span>1x = 10.000, max 5x / bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="terlambat" value="<?php echo e((string) $moneyFields['terlambat']); ?>"></div>
                        </div>
                        <div class="employee-money-card danger">
                            <div class="employee-money-head"><label>Mangkir</label><span>/ Hari</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="mangkir" value="<?php echo e((string) $moneyFields['mangkir']); ?>"></div>
                        </div>
                        <div class="employee-money-card danger">
                            <div class="employee-money-head"><label>Saldo Kasbon</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="saldo_kasbon" value="<?php echo e((string) $moneyFields['saldo_kasbon']); ?>"></div>
                        </div>
                        <div class="employee-money-card danger">
                            <div class="employee-money-head"><label>Potongan BPJS Kesehatan</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="potongan_bpjs_kesehatan" value="<?php echo e((string) $moneyFields['potongan_bpjs_kesehatan']); ?>"></div>
                        </div>
                        <div class="employee-money-card danger">
                            <div class="employee-money-head"><label>Potongan BPJS Ketenagakerjaan</label><span>/ Bulan</span></div>
                            <div class="employee-money-input"><span>Rp</span><input type="number" min="0" name="potongan_bpjs_ketenagakerjaan" value="<?php echo e((string) $moneyFields['potongan_bpjs_ketenagakerjaan']); ?>"></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>


        <div class="employee-create-footer">
            <button class="employee-create-nav light" type="button" data-employee-step-prev>
                <svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"></path></svg>
                <span>Sebelumnya</span>
            </button>
            <div class="employee-create-progress" aria-hidden="true">
                <?php foreach ($steps as $index => $step): ?>
                    <span class="<?php echo $index === 0 ? 'active' : ''; ?>" data-employee-step-dot="<?php echo e((string) $index); ?>"></span>
                <?php endforeach; ?>
            </div>
            <button class="employee-create-nav" type="button" data-employee-step-next>
                <span>Selanjutnya</span>
                <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"></path></svg>
            </button>
            <button class="employee-create-btn primary footer-save" type="submit">
                <svg viewBox="0 0 24 24"><path d="M4 7a2 2 0 0 1 2-2h9l5 5v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"></path><path d="M8 5v5h8"></path><path d="M9 15h6"></path></svg>
                <span><?php echo $isEdit ? 'Simpan Perubahan' : 'Simpan Pegawai'; ?></span>
            </button>
        </div>
    </form>
</div>

<script>
(function () {
    var form = document.querySelector('[data-employee-create-form]');
    if (!form) return;

    var tabs = Array.prototype.slice.call(form.querySelectorAll('[data-employee-step-tab]'));
    var panels = Array.prototype.slice.call(form.querySelectorAll('[data-employee-step-panel]'));
    var dots = Array.prototype.slice.call(form.querySelectorAll('[data-employee-step-dot]'));
    var prevBtn = form.querySelector('[data-employee-step-prev]');
    var nextBtn = form.querySelector('[data-employee-step-next]');
    var currentStep = 0;

    function renderStep(stepIndex, shouldScroll) {
        currentStep = Math.max(0, Math.min(stepIndex, panels.length - 1));
        tabs.forEach(function (tab, index) {
            var active = index === currentStep;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.setAttribute('tabindex', active ? '0' : '-1');
        });
        panels.forEach(function (panel, index) {
            var active = index === currentStep;
            panel.hidden = !active;
            panel.classList.toggle('is-active', active);
            panel.setAttribute('aria-hidden', active ? 'false' : 'true');
            if (!active) {
                panel.style.display = 'none';
            } else {
                panel.style.display = '';
            }
        });
        dots.forEach(function (dot, index) {
            dot.classList.toggle('active', index === currentStep);
        });
        if (prevBtn) prevBtn.disabled = currentStep === 0;
        if (nextBtn) nextBtn.disabled = currentStep === panels.length - 1;
        if (shouldScroll) {
            var tabNav = form.querySelector('.employee-create-tabs');
            if (tabNav) {
                tabNav.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    }

    tabs.forEach(function (tab, index) {
        tab.addEventListener('click', function () {
            renderStep(index, false);
        });
        tab.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                renderStep(index, false);
            }
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            renderStep(currentStep - 1, true);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            renderStep(currentStep + 1, true);
        });
    }

    var tglJoin = document.getElementById('pegawai_tgl_join');
    var masaKerja = document.getElementById('pegawai_masa_kerja');
    function hitungMasaKerja() {
        if (!tglJoin || !masaKerja) return;
        if (!tglJoin.value) {
            masaKerja.value = '';
            return;
        }
        var start = new Date(tglJoin.value + 'T00:00:00');
        var now = new Date();
        if (isNaN(start.getTime()) || start > now) {
            masaKerja.value = '0 bulan';
            return;
        }
        var months = (now.getFullYear() - start.getFullYear()) * 12 + (now.getMonth() - start.getMonth());
        if (now.getDate() < start.getDate()) months -= 1;
        months = Math.max(0, months);
        var years = Math.floor(months / 12);
        var rest = months % 12;
        var parts = [];
        if (years > 0) parts.push(years + ' tahun');
        parts.push(rest + ' bulan');
        masaKerja.value = parts.join(' ');
    }
    if (tglJoin) {
        tglJoin.addEventListener('change', hitungMasaKerja);
        hitungMasaKerja();
    }

    var photoInput = document.getElementById('foto_karyawan');
    var preview = form.querySelector('[data-photo-preview]');
    var placeholder = form.querySelector('[data-upload-placeholder]');
    if (photoInput && preview) {
        photoInput.addEventListener('change', function () {
            var file = photoInput.files && photoInput.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (event) {
                preview.style.backgroundImage = 'url(' + event.target.result + ')';
                preview.classList.add('has-image');
                if (placeholder) placeholder.hidden = true;
            };
            reader.readAsDataURL(file);
        });
        if (preview.getAttribute('style')) preview.classList.add('has-image');
    }

    var faceInput = document.getElementById('face_photo');
    var facePreview = form.querySelector('[data-face-preview]');
    var facePlaceholder = form.querySelector('[data-face-placeholder]');
    if (faceInput && facePreview) {
        faceInput.addEventListener('change', function () {
            var file = faceInput.files && faceInput.files[0];
            if (!file) return;
            var reader = new FileReader();
            reader.onload = function (event) {
                facePreview.style.backgroundImage = 'url(' + event.target.result + ')';
                facePreview.classList.add('has-image');
                if (facePlaceholder) facePlaceholder.hidden = true;
            };
            reader.readAsDataURL(file);
        });
        if (facePreview.getAttribute('style')) facePreview.classList.add('has-image');
    }

    renderStep(0, false);
})();
</script>
