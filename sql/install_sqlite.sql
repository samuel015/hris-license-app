CREATE TABLE roles (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_role TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  deskripsi TEXT NULL,
  status TEXT NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  foto_karyawan TEXT NULL,
  foto_face_recognition TEXT NULL,
  email TEXT NULL,
  telepon TEXT NULL,
  username TEXT NULL,
  password TEXT NULL,
  tgl_lahir TEXT NULL,
  gender TEXT NULL,
  tgl_join TEXT NULL,
  alamat TEXT NULL,
  izin_cuti INTEGER DEFAULT 0,
  izin_lainnya INTEGER DEFAULT 0,
  izin_telat INTEGER DEFAULT 0,
  izin_pulang_cepat INTEGER DEFAULT 0,
  is_admin TEXT DEFAULT 'user',
  role_id INTEGER NULL,
  masa_berlaku TEXT NULL,
  status_pajak_id INTEGER NULL,
  jabatan_id INTEGER NULL,
  lokasi_id INTEGER NULL,
  ktp TEXT NULL,
  kartu_keluarga TEXT NULL,
  bpjs_kesehatan TEXT NULL,
  bpjs_ketenagakerjaan TEXT NULL,
  npwp TEXT NULL,
  sim TEXT NULL,
  no_pkwt TEXT NULL,
  no_kontrak TEXT NULL,
  tanggal_mulai_pkwt TEXT NULL,
  tanggal_berakhir_pkwt TEXT NULL,
  rekening TEXT NULL,
  nama_rekening TEXT NULL,
  gaji_pokok INTEGER NULL,
  tunjangan_makan INTEGER NULL,
  tunjangan_transport INTEGER NULL,
  tunjangan_bpjs_kesehatan INTEGER NULL,
  tunjangan_bpjs_ketenagakerjaan INTEGER NULL,
  lembur INTEGER NULL,
  kehadiran INTEGER NULL,
  thr INTEGER NULL,
  bonus_pribadi INTEGER NULL,
  bonus_team INTEGER NULL,
  bonus_jackpot INTEGER NULL,
  izin INTEGER NULL,
  terlambat INTEGER NULL,
  mangkir INTEGER NULL,
  saldo_kasbon INTEGER NULL,
  potongan_bpjs_kesehatan INTEGER NULL,
  potongan_bpjs_ketenagakerjaan INTEGER NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE settings (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NULL,
  logo TEXT NULL,
  alamat TEXT NULL,
  phone TEXT NULL,
  whatsapp TEXT NULL,
  api_url TEXT NULL,
  api_whatsapp TEXT NULL,
  email TEXT NULL,
  nama_kantor TEXT NULL,
  lat_kantor TEXT NULL,
  long_kantor TEXT NULL,
  radius_kantor TEXT NULL,
  keterangan_kantor TEXT NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE lokasis (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_lokasi TEXT NOT NULL,
  tipe_lokasi TEXT NULL,
  lat_kantor TEXT NULL,
  long_kantor TEXT NULL,
  radius TEXT NULL,
  keterangan TEXT NULL,
  status TEXT NULL,
  created_by INTEGER NULL,
  approved_by INTEGER NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE jabatans (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_jabatan TEXT NOT NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE shifts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_shift TEXT NOT NULL,
  jam_masuk TEXT NOT NULL,
  jam_keluar TEXT NOT NULL,
  jam_mulai_istirahat TEXT NULL,
  jam_selesai_istirahat TEXT NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE mapping_shifts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  shift_id INTEGER NULL,
  tanggal TEXT NOT NULL,
  jam_absen TEXT NULL,
  telat TEXT NULL,
  lat_absen TEXT NULL,
  long_absen TEXT NULL,
  jarak_masuk TEXT NULL,
  foto_jam_absen TEXT NULL,
  keterangan_masuk TEXT NULL,
  jam_pulang TEXT NULL,
  pulang_cepat TEXT NULL,
  lat_pulang TEXT NULL,
  long_pulang TEXT NULL,
  jarak_pulang TEXT NULL,
  foto_jam_pulang TEXT NULL,
  keterangan_pulang TEXT NULL,
  status_absen TEXT NULL,
  lock_location TEXT NULL,
  jam_masuk_pengajuan TEXT NULL,
  jam_pulang_pengajuan TEXT NULL,
  deskripsi TEXT NULL,
  status_pengajuan TEXT NULL,
  file_pengajuan TEXT NULL,
  komentar TEXT NULL,
  approved_by INTEGER NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE payrolls (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  tanggal_mulai TEXT NOT NULL,
  tanggal_akhir TEXT NOT NULL,
  bulan TEXT NOT NULL,
  tahun TEXT NOT NULL,
  persentase_kehadiran TEXT NOT NULL,
  no_gaji TEXT NOT NULL,
  gaji_pokok INTEGER NOT NULL,
  total_reimbursement INTEGER NOT NULL,
  jumlah_tunjangan_transport INTEGER NOT NULL,
  uang_tunjangan_transport INTEGER NOT NULL,
  total_tunjangan_transport INTEGER NOT NULL,
  jumlah_tunjangan_makan INTEGER NOT NULL,
  uang_tunjangan_makan INTEGER NOT NULL,
  total_tunjangan_makan INTEGER NOT NULL,
  total_tunjangan_bpjs_kesehatan INTEGER NOT NULL,
  total_tunjangan_bpjs_ketenagakerjaan INTEGER NOT NULL,
  total_potongan_bpjs_kesehatan INTEGER NOT NULL,
  total_potongan_bpjs_ketenagakerjaan INTEGER NOT NULL,
  jumlah_mangkir INTEGER NOT NULL,
  uang_mangkir INTEGER NOT NULL,
  total_mangkir INTEGER NOT NULL,
  jumlah_lembur INTEGER NOT NULL,
  uang_lembur INTEGER NOT NULL,
  total_lembur INTEGER NOT NULL,
  jumlah_izin INTEGER NOT NULL,
  uang_izin INTEGER NOT NULL,
  total_izin INTEGER NOT NULL,
  bonus_pribadi INTEGER NOT NULL,
  bonus_team INTEGER NOT NULL,
  bonus_jackpot INTEGER NOT NULL,
  jumlah_terlambat INTEGER NOT NULL,
  uang_terlambat INTEGER NOT NULL,
  total_terlambat INTEGER NOT NULL,
  jumlah_kehadiran INTEGER NOT NULL,
  uang_kehadiran INTEGER NOT NULL,
  total_kehadiran INTEGER NOT NULL,
  saldo_kasbon INTEGER NOT NULL,
  bayar_kasbon INTEGER NOT NULL,
  jumlah_thr INTEGER NOT NULL,
  uang_thr INTEGER NOT NULL,
  total_thr INTEGER NOT NULL,
  loss INTEGER NOT NULL,
  total_penjumlahan INTEGER NOT NULL,
  total_pengurangan INTEGER NOT NULL,
  grand_total INTEGER NOT NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE module_entries (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  module_slug TEXT NOT NULL,
  judul TEXT NOT NULL,
  kategori TEXT NULL,
  status TEXT NULL,
  tanggal TEXT NULL,
  keterangan TEXT NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

CREATE TABLE inventories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  kode_barang TEXT NULL,
  nama_barang TEXT NULL,
  stok REAL NULL,
  uom TEXT NULL,
  `desc` TEXT NULL,
  lokasi_id INTEGER NULL,
  jabatan_id INTEGER NULL,
  created_at TEXT NULL,
  updated_at TEXT NULL
);

INSERT INTO roles (nama_role, slug, deskripsi, status, created_at, updated_at) VALUES
('Admin', 'admin', 'Role administrator sistem', 'aktif', datetime('now'), datetime('now')),
('HR', 'hr', 'Role human resource', 'aktif', datetime('now'), datetime('now')),
('Perawat', 'perawat', 'Role perawat', 'aktif', datetime('now'), datetime('now')),
('Dokter', 'dokter', 'Role dokter', 'aktif', datetime('now'), datetime('now')),
('Security', 'security', 'Role security', 'aktif', datetime('now'), datetime('now'));

INSERT INTO users (name, email, telepon, username, password, is_admin, role_id, gaji_pokok, tunjangan_makan, tunjangan_transport, created_at, updated_at)
VALUES ('Administrator', 'admin@example.com', '08123456789', 'admin', '$2y$12$Ra1tBPikalcbnzo.D3mLzu6MmKRhhkHYIcYeTMyg1gUyleajWNGTK', 'superadmin', 1, 5000000, 500000, 500000, datetime('now'), datetime('now'));

INSERT INTO users (name, email, telepon, username, password, is_admin, role_id, lokasi_id, gaji_pokok, tunjangan_makan, tunjangan_transport, created_at, updated_at) VALUES
('HR', 'hr@local.test', '0800000000', 'hr', '$2y$12$qmDQeRSZfZnznePDku8VyO9461CmOEFzPMingsaPk7Zr/fvot51d2', 'user', 2, 1, 4500000, 350000, 350000, datetime('now'), datetime('now')),
('Dokter Umum Demo', 'dokter@example.com', '082222222222', 'dokter1', '$2y$12$4n3u5L283J16qPV1CIe.zu.5GvaWeXnH9FhhJ54Pd62rMdC/sK0he', 'user', 4, 1, 7000000, 500000, 500000, datetime('now'), datetime('now')),
('Perawat IGD Demo', 'perawat@example.com', '083333333333', 'perawat1', '$2y$12$4n3u5L283J16qPV1CIe.zu.5GvaWeXnH9FhhJ54Pd62rMdC/sK0he', 'user', 3, 1, 4000000, 300000, 300000, datetime('now'), datetime('now')),
('Security RS Demo', 'security@example.com', '084444444444', 'security1', '$2y$12$4n3u5L283J16qPV1CIe.zu.5GvaWeXnH9FhhJ54Pd62rMdC/sK0he', 'user', 5, 1, 3500000, 250000, 250000, datetime('now'), datetime('now'));

INSERT INTO settings (name, alamat, phone, whatsapp, email, nama_kantor, lat_kantor, long_kantor, radius_kantor, keterangan_kantor, created_at, updated_at)
VALUES ('RS Demo Sehat Sentosa', 'Jl. Contoh No. 123, Jakarta', '021000000', '6281234567890', 'admin@rsdemo.test', 'Lobby Utama RS Demo', '-6.200000', '106.816666', '120', 'Titik absensi utama di lobby depan rumah sakit', datetime('now'), datetime('now'));

INSERT INTO lokasis (nama_lokasi, tipe_lokasi, lat_kantor, long_kantor, radius, keterangan, status, created_at, updated_at)
VALUES ('Lobby Utama RS Demo', 'Area Absensi Utama', '-6.200000', '106.816666', '120', 'Titik absen utama pegawai rumah sakit', 'aktif', datetime('now'), datetime('now'));

INSERT INTO jabatans (nama_jabatan, created_at, updated_at) VALUES
('Admin', datetime('now'), datetime('now')),
('HR', datetime('now'), datetime('now')),
('Perawat', datetime('now'), datetime('now')),
('Dokter', datetime('now'), datetime('now')),
('Security', datetime('now'), datetime('now'));

INSERT INTO shifts (nama_shift, jam_masuk, jam_keluar, jam_mulai_istirahat, jam_selesai_istirahat, created_at, updated_at) VALUES
('Shift Pagi', '07:00', '14:00', '12:00', '12:30', datetime('now'), datetime('now')),
('Shift Sore', '14:00', '21:00', '18:00', '18:30', datetime('now'), datetime('now')),
('Shift Malam', '21:00', '07:00', '01:00', '01:30', datetime('now'), datetime('now'));

INSERT INTO inventories (kode_barang, nama_barang, stok, uom, `desc`, lokasi_id, created_at, updated_at)
VALUES ('INV-20260312-0001', 'Handheld Operasional', 5, 'pcs', 'Perangkat operasional untuk security / unit lapangan rumah sakit', 1, datetime('now'), datetime('now'));

INSERT INTO module_entries (module_slug, judul, kategori, status, tanggal, keterangan, created_at, updated_at) VALUES
('notifications', 'Pengumuman Hari Libur', 'Hari Libur', 'aktif', date('now'), 'Rumah sakit mengikuti kalender hari libur nasional. Unit IGD dan rawat inap tetap mengikuti roster operasional.', datetime('now'), datetime('now')),
('notifications', 'Peraturan Baru Absensi', 'Peraturan', 'aktif', date('now'), 'Mulai sekarang absen in dan absen out wajib memakai selfie kamera langsung serta GPS rumah sakit.', datetime('now'), datetime('now')),

('divisions', 'SDM', 'unit nonmedis', 'aktif', date('now'), 'Unit SDM rumah sakit.', datetime('now'), datetime('now')),
('documents', 'CV Karyawan Baru', 'Dokumen', 'review', date('now'), 'Siap dilengkapi bersama lamaran dan kontrak.', datetime('now'), datetime('now')),
('role-admin', 'Halaman Role Admin', 'role', 'aktif', date('now'), 'Halaman otomatis untuk role Admin', datetime('now'), datetime('now')),
('role-hr', 'Halaman Role HR', 'role', 'aktif', date('now'), 'Halaman otomatis untuk role HR', datetime('now'), datetime('now')),
('role-perawat', 'Halaman Role Perawat', 'role', 'aktif', date('now'), 'Halaman otomatis untuk role Perawat', datetime('now'), datetime('now')),
('role-dokter', 'Halaman Role Dokter', 'role', 'aktif', date('now'), 'Halaman otomatis untuk role Dokter', datetime('now'), datetime('now')),
('role-security', 'Halaman Role Security', 'role', 'aktif', date('now'), 'Halaman otomatis untuk role Security', datetime('now'), datetime('now'));


INSERT INTO settings (name, alamat, phone, whatsapp, email, nama_kantor, lat_kantor, long_kantor, radius_kantor, keterangan_kantor, created_at, updated_at)
SELECT 'RS Demo Sehat Sentosa', 'Jl. Contoh No. 123, Jakarta', '021000000', '6281234567890', 'admin@rsdemo.test', 'Lobby Utama RS Demo', '-6.200000', '106.816666', '120', 'Titik absensi utama di lobby depan rumah sakit.', datetime('now'), datetime('now')
WHERE NOT EXISTS (SELECT 1 FROM settings);

INSERT INTO module_entries (module_slug, judul, kategori, status, tanggal, keterangan, created_at, updated_at) VALUES
('notifications', 'Hari Libur Nasional', 'hari libur', 'aktif', date('now'), 'Seluruh pegawai mengikuti jadwal libur nasional yang berlaku. Unit IGD dan rawat inap tetap mengikuti roster.', datetime('now'), datetime('now')),
('notifications', 'Peraturan Seragam & APD', 'peraturan', 'aktif', date('now'), 'Dokter, perawat, dan security wajib mengikuti aturan seragam serta APD sesuai area kerja masing-masing.', datetime('now'), datetime('now')),
('notifications', 'Briefing Pagi Rumah Sakit', 'operasional', 'aktif', date('now'), 'Briefing operasional dilakukan setiap pagi oleh kepala unit atau penanggung jawab shift.', datetime('now'), datetime('now')),
('divisions', 'IGD', 'unit medis', 'aktif', date('now'), 'Unit Instalasi Gawat Darurat.', datetime('now'), datetime('now')),
('divisions', 'ICU', 'unit medis', 'aktif', date('now'), 'Unit Intensive Care Unit.', datetime('now'), datetime('now')),
('divisions', 'Rawat Jalan', 'unit medis', 'aktif', date('now'), 'Unit poliklinik dan rawat jalan.', datetime('now'), datetime('now')),
('divisions', 'Farmasi', 'unit penunjang', 'aktif', date('now'), 'Unit farmasi dan obat.', datetime('now'), datetime('now')),
('divisions', 'SDM', 'unit nonmedis', 'aktif', date('now'), 'Unit human resources rumah sakit.', datetime('now'), datetime('now'));

INSERT INTO lokasis (nama_lokasi, tipe_lokasi, lat_kantor, long_kantor, radius, keterangan, status, created_at, updated_at) VALUES
('IGD', 'IGD', '-6.200100', '106.816700', '80', 'Unit Instalasi Gawat Darurat', 'aktif', datetime('now'), datetime('now')),
('ICU', 'ICU', '-6.200220', '106.816820', '80', 'Unit perawatan intensif', 'aktif', datetime('now'), datetime('now')),
('Rawat Inap Lt 2', 'Rawat Inap', '-6.200320', '106.816930', '80', 'Area rawat inap lantai 2', 'aktif', datetime('now'), datetime('now')),
('Farmasi', 'Farmasi', '-6.200420', '106.817020', '80', 'Gudang obat dan farmasi', 'aktif', datetime('now'), datetime('now')),
('Pos Security Utama', 'Pos Security', '-6.199950', '106.816500', '80', 'Pos keamanan gerbang utama', 'aktif', datetime('now'), datetime('now'));
