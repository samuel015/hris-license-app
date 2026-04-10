-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql211.infinityfree.com
-- Waktu pembuatan: 15 Mar 2026 pada 21.39
-- Versi server: 11.4.10-MariaDB
-- Versi PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41308823_absensi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `activity_type` varchar(50) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `checkpoint_id` bigint(20) UNSIGNED DEFAULT NULL,
  `patrol_code` varchar(100) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam` varchar(20) DEFAULT NULL,
  `visit_started_at` datetime DEFAULT NULL,
  `visit_finished_at` datetime DEFAULT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `temuan` text DEFAULT NULL,
  `tindak_lanjut` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_divisi` varchar(100) DEFAULT NULL,
  `nama_divisi` varchar(150) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `divisions`
--

INSERT INTO `divisions` (`id`, `kode_divisi`, `nama_divisi`, `keterangan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'HRD', 'Human Resources', 'Pengelolaan SDM', 'aktif', '2026-03-13 16:22:12', '2026-03-13 16:22:12'),
(2, 'OPS', 'Operasional', 'Operasional lapangan dan kantor', 'aktif', '2026-03-13 16:22:12', '2026-03-13 16:22:12'),
(3, 'FIN', 'Finance', 'Keuangan dan akuntansi', 'aktif', '2026-03-13 16:22:12', '2026-03-13 16:22:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `document_files`
--

CREATE TABLE `document_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `employee_code` varchar(50) DEFAULT NULL,
  `department` varchar(120) DEFAULT NULL,
  `position` varchar(120) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `default_shift_id` int(11) DEFAULT NULL,
  `base_salary` bigint(20) NOT NULL DEFAULT 0,
  `allowance_fixed` bigint(20) NOT NULL DEFAULT 0,
  `deduction_fixed` bigint(20) NOT NULL DEFAULT 0,
  `overtime_rate` bigint(20) NOT NULL DEFAULT 0,
  `bank_name` varchar(120) DEFAULT NULL,
  `bank_account` varchar(120) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventories`
--

CREATE TABLE `inventories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(255) DEFAULT NULL,
  `barcode_value` varchar(255) DEFAULT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `stok` decimal(12,2) DEFAULT NULL,
  `uom` varchar(50) DEFAULT NULL,
  `desc` text DEFAULT NULL,
  `lokasi_id` bigint(20) DEFAULT NULL,
  `jabatan_id` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `inventories`
--

INSERT INTO `inventories` (`id`, `kode_barang`, `barcode_value`, `nama_barang`, `stok`, `uom`, `desc`, `lokasi_id`, `jabatan_id`, `created_at`, `updated_at`) VALUES
(1, 'INV-20260312-0001', NULL, 'Laptop Operasional', '5.00', 'pcs', 'Asset operasional kantor', 1, NULL, '2026-03-12 19:29:06', '2026-03-12 19:29:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventory_mutations`
--

CREATE TABLE `inventory_mutations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inventory_id` bigint(20) UNSIGNED NOT NULL,
  `mode` varchar(20) NOT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatans`
--

CREATE TABLE `jabatans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_jabatan` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jabatans`
--

INSERT INTO `jabatans` (`id`, `nama_jabatan`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(2, 'HR', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(3, 'Perawat', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(4, 'Dokter', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(5, 'Security', '2026-03-12 19:29:06', '2026-03-12 19:29:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasis`
--

CREATE TABLE `lokasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_lokasi` varchar(255) NOT NULL,
  `tipe_lokasi` varchar(100) DEFAULT NULL,
  `lat_kantor` varchar(255) DEFAULT NULL,
  `long_kantor` varchar(255) DEFAULT NULL,
  `radius` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `approved_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lokasis`
--

INSERT INTO `lokasis` (`id`, `nama_lokasi`, `tipe_lokasi`, `lat_kantor`, `long_kantor`, `radius`, `keterangan`, `status`, `created_by`, `approved_by`, `created_at`, `updated_at`) VALUES
(1, 'Kantor Pusat', NULL, '-6.200000', '106.816666', '100', NULL, 'aktif', NULL, NULL, '2026-03-12 19:29:06', '2026-03-12 19:29:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mapping_shifts`
--

CREATE TABLE `mapping_shifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `shift_id` bigint(20) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `jam_absen` varchar(20) DEFAULT NULL,
  `telat` varchar(20) DEFAULT NULL,
  `lat_absen` varchar(255) DEFAULT NULL,
  `long_absen` varchar(255) DEFAULT NULL,
  `jarak_masuk` varchar(255) DEFAULT NULL,
  `foto_jam_absen` varchar(255) DEFAULT NULL,
  `keterangan_masuk` varchar(255) DEFAULT NULL,
  `jam_pulang` varchar(20) DEFAULT NULL,
  `pulang_cepat` varchar(20) DEFAULT NULL,
  `lat_pulang` varchar(255) DEFAULT NULL,
  `long_pulang` varchar(255) DEFAULT NULL,
  `jarak_pulang` varchar(255) DEFAULT NULL,
  `foto_jam_pulang` varchar(255) DEFAULT NULL,
  `keterangan_pulang` varchar(255) DEFAULT NULL,
  `status_absen` varchar(50) DEFAULT NULL,
  `lock_location` varchar(255) DEFAULT NULL,
  `jam_masuk_pengajuan` varchar(20) DEFAULT NULL,
  `jam_pulang_pengajuan` varchar(20) DEFAULT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `status_pengajuan` varchar(50) DEFAULT NULL,
  `file_pengajuan` varchar(255) DEFAULT NULL,
  `komentar` varchar(255) DEFAULT NULL,
  `approved_by` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `module_entries`
--

CREATE TABLE `module_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_slug` varchar(100) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `module_entries`
--

INSERT INTO `module_entries` (`id`, `module_slug`, `judul`, `kategori`, `status`, `tanggal`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'notifications', 'Pengumuman Hari Libur', 'Hari Libur', 'aktif', '2026-03-12', 'Kantor mengikuti kalender hari libur nasional dan cuti bersama yang diumumkan resmi oleh admin / HR.', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(2, 'notifications', 'Peraturan Baru Absensi', 'Peraturan', 'aktif', '2026-03-12', 'Mulai sekarang absen in dan absen out wajib memakai selfie kamera langsung serta GPS kantor.', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(3, 'divisions', 'Human Resources', 'Master', 'aktif', '2026-03-12', 'Divisi HR utama.', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(4, 'documents', 'CV Karyawan Baru', 'Dokumen', 'review', '2026-03-12', 'Siap dilengkapi bersama lamaran dan kontrak.', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(5, 'role-admin', 'Halaman Role Admin', 'role', 'aktif', '2026-03-12', 'Halaman otomatis untuk role Admin', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(6, 'role-hrd', 'Halaman Role HR', 'role', 'aktif', '2026-03-12', 'Halaman otomatis untuk role HR', '2026-03-12 19:29:06', '2026-03-13 16:33:18'),
(7, 'role-perawat', 'Halaman Role Perawat', 'role', 'aktif', '2026-03-12', 'Halaman otomatis untuk role Perawat', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(8, 'role-dokter', 'Halaman Role Dokter', 'role', 'aktif', '2026-03-12', 'Halaman otomatis untuk role Dokter', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(9, 'role-security', 'Halaman Role Security', 'role', 'aktif', '2026-03-12', 'Halaman otomatis untuk role Security', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(10, 'role-hr', 'Halaman Role HR', 'role', 'aktif', '2026-03-13', 'Halaman otomatis untuk role HR', '2026-03-13 16:33:18', '2026-03-13 16:33:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `patrol_checkpoints`
--

CREATE TABLE `patrol_checkpoints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_titik` varchar(100) NOT NULL,
  `nama_titik` varchar(150) NOT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `patrol_checkpoints`
--

INSERT INTO `patrol_checkpoints` (`id`, `kode_titik`, `nama_titik`, `lokasi`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'PT-001', 'Gerbang Utama', 'Area depan / akses masuk utama', 'Titik pemeriksaan kendaraan dan tamu', 'aktif', '2026-03-13 16:22:12', '2026-03-13 16:22:12'),
(2, 'PT-002', 'Lobby & Resepsionis', 'Area lobby depan', 'Kontrol tamu dan keamanan front office', 'aktif', '2026-03-13 16:22:12', '2026-03-13 16:22:12'),
(3, 'PT-003', 'Gudang', 'Area gudang dan loading', 'Pengecekan stok, pintu, dan segel', 'aktif', '2026-03-13 16:22:12', '2026-03-13 16:22:12'),
(4, 'PT-004', 'Parkiran', 'Area parkir kendaraan', 'Monitoring kendaraan dan keamanan lingkungan', 'aktif', '2026-03-13 16:22:12', '2026-03-13 16:22:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payrolls`
--

CREATE TABLE `payrolls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_akhir` date NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `tahun` varchar(20) NOT NULL,
  `persentase_kehadiran` varchar(50) NOT NULL,
  `no_gaji` varchar(100) NOT NULL,
  `gaji_pokok` bigint(20) NOT NULL,
  `total_reimbursement` bigint(20) NOT NULL,
  `jumlah_tunjangan_transport` bigint(20) NOT NULL,
  `uang_tunjangan_transport` bigint(20) NOT NULL,
  `total_tunjangan_transport` bigint(20) NOT NULL,
  `jumlah_tunjangan_makan` bigint(20) NOT NULL,
  `uang_tunjangan_makan` bigint(20) NOT NULL,
  `total_tunjangan_makan` bigint(20) NOT NULL,
  `total_tunjangan_bpjs_kesehatan` bigint(20) NOT NULL,
  `total_tunjangan_bpjs_ketenagakerjaan` bigint(20) NOT NULL,
  `total_potongan_bpjs_kesehatan` bigint(20) NOT NULL,
  `total_potongan_bpjs_ketenagakerjaan` bigint(20) NOT NULL,
  `jumlah_mangkir` bigint(20) NOT NULL,
  `uang_mangkir` bigint(20) NOT NULL,
  `total_mangkir` bigint(20) NOT NULL,
  `jumlah_lembur` bigint(20) NOT NULL,
  `uang_lembur` bigint(20) NOT NULL,
  `total_lembur` bigint(20) NOT NULL,
  `jumlah_izin` bigint(20) NOT NULL,
  `uang_izin` bigint(20) NOT NULL,
  `total_izin` bigint(20) NOT NULL,
  `bonus_pribadi` bigint(20) NOT NULL,
  `bonus_team` bigint(20) NOT NULL,
  `bonus_jackpot` bigint(20) NOT NULL,
  `jumlah_terlambat` bigint(20) NOT NULL,
  `uang_terlambat` bigint(20) NOT NULL,
  `total_terlambat` bigint(20) NOT NULL,
  `jumlah_kehadiran` bigint(20) NOT NULL,
  `uang_kehadiran` bigint(20) NOT NULL,
  `total_kehadiran` bigint(20) NOT NULL,
  `saldo_kasbon` bigint(20) NOT NULL,
  `bayar_kasbon` bigint(20) NOT NULL,
  `jumlah_thr` bigint(20) NOT NULL,
  `uang_thr` bigint(20) NOT NULL,
  `total_thr` bigint(20) NOT NULL,
  `loss` bigint(20) NOT NULL,
  `total_penjumlahan` bigint(20) NOT NULL,
  `total_pengurangan` bigint(20) NOT NULL,
  `grand_total` bigint(20) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_role` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `nama_role`, `slug`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'Role administrator sistem', 'aktif', '2026-03-12 19:29:05', '2026-03-12 19:29:05'),
(2, 'HRD', 'hrd', 'Role human resource', 'aktif', '2026-03-12 19:29:05', '2026-03-13 16:33:18'),
(3, 'Perawat', 'perawat', 'Role perawat', 'aktif', '2026-03-12 19:29:05', '2026-03-12 19:29:05'),
(4, 'Dokter', 'dokter', 'Role dokter', 'aktif', '2026-03-12 19:29:05', '2026-03-12 19:29:05'),
(5, 'Security', 'security', 'Role security', 'aktif', '2026-03-12 19:29:05', '2026-03-12 19:29:05'),
(6, 'HR', 'hr', 'Role human resource', 'aktif', '2026-03-13 16:33:18', '2026-03-13 16:33:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `api_url` varchar(255) DEFAULT NULL,
  `api_whatsapp` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nama_kantor` varchar(255) DEFAULT NULL,
  `lat_kantor` varchar(255) DEFAULT NULL,
  `long_kantor` varchar(255) DEFAULT NULL,
  `radius_kantor` varchar(255) DEFAULT NULL,
  `keterangan_kantor` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `name`, `logo`, `alamat`, `phone`, `whatsapp`, `api_url`, `api_whatsapp`, `email`, `nama_kantor`, `lat_kantor`, `long_kantor`, `radius_kantor`, `keterangan_kantor`, `created_at`, `updated_at`) VALUES
(1, 'Absen Native PHP', NULL, 'Jl. Contoh No. 1', '021000000', '628123456789', NULL, NULL, 'admin@example.com', 'Kantor Pusat', '-6.200000', '106.816666', '100', 'Titik GPS kantor utama', '2026-03-12 19:29:06', '2026-03-12 19:29:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `shifts`
--

CREATE TABLE `shifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_shift` varchar(255) NOT NULL,
  `jam_masuk` varchar(20) NOT NULL,
  `jam_keluar` varchar(20) NOT NULL,
  `jam_mulai_istirahat` varchar(20) DEFAULT NULL,
  `jam_selesai_istirahat` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `shifts`
--

INSERT INTO `shifts` (`id`, `nama_shift`, `jam_masuk`, `jam_keluar`, `jam_mulai_istirahat`, `jam_selesai_istirahat`, `created_at`, `updated_at`) VALUES
(1, 'Shift Pagi', '08:00', '17:00', '12:00', '13:00', '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(2, 'Shift Siang', '13:00', '21:00', '17:00', '18:00', '2026-03-12 19:29:06', '2026-03-12 19:29:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `foto_karyawan` varchar(255) DEFAULT NULL,
  `foto_face_recognition` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telepon` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `tgl_lahir` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `tgl_join` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `izin_cuti` bigint(20) DEFAULT 0,
  `izin_lainnya` bigint(20) DEFAULT 0,
  `izin_telat` bigint(20) DEFAULT 0,
  `izin_pulang_cepat` bigint(20) DEFAULT 0,
  `is_admin` varchar(50) DEFAULT 'user',
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `division_id` bigint(20) UNSIGNED DEFAULT NULL,
  `masa_berlaku` date DEFAULT NULL,
  `status_pajak_id` bigint(20) DEFAULT NULL,
  `jabatan_id` bigint(20) DEFAULT NULL,
  `lokasi_id` bigint(20) DEFAULT NULL,
  `ktp` varchar(255) DEFAULT NULL,
  `kartu_keluarga` varchar(255) DEFAULT NULL,
  `bpjs_kesehatan` varchar(255) DEFAULT NULL,
  `bpjs_ketenagakerjaan` varchar(255) DEFAULT NULL,
  `npwp` varchar(255) DEFAULT NULL,
  `sim` varchar(255) DEFAULT NULL,
  `no_pkwt` varchar(255) DEFAULT NULL,
  `is_pkwt` tinyint(1) DEFAULT 0,
  `cv_file` varchar(255) DEFAULT NULL,
  `lamaran_file` varchar(255) DEFAULT NULL,
  `no_kontrak` varchar(255) DEFAULT NULL,
  `tanggal_mulai_pkwt` date DEFAULT NULL,
  `tanggal_berakhir_pkwt` date DEFAULT NULL,
  `rekening` varchar(255) DEFAULT NULL,
  `nama_rekening` varchar(255) DEFAULT NULL,
  `gaji_pokok` bigint(20) DEFAULT NULL,
  `tunjangan_makan` bigint(20) DEFAULT NULL,
  `tunjangan_transport` bigint(20) DEFAULT NULL,
  `tunjangan_bpjs_kesehatan` bigint(20) DEFAULT NULL,
  `tunjangan_bpjs_ketenagakerjaan` bigint(20) DEFAULT NULL,
  `lembur` bigint(20) DEFAULT NULL,
  `kehadiran` bigint(20) DEFAULT NULL,
  `thr` bigint(20) DEFAULT NULL,
  `bonus_pribadi` bigint(20) DEFAULT NULL,
  `bonus_team` bigint(20) DEFAULT NULL,
  `bonus_jackpot` bigint(20) DEFAULT NULL,
  `izin` bigint(20) DEFAULT NULL,
  `terlambat` bigint(20) DEFAULT NULL,
  `mangkir` bigint(20) DEFAULT NULL,
  `saldo_kasbon` bigint(20) DEFAULT NULL,
  `potongan_bpjs_kesehatan` bigint(20) DEFAULT NULL,
  `potongan_bpjs_ketenagakerjaan` bigint(20) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `foto_karyawan`, `foto_face_recognition`, `email`, `telepon`, `username`, `password`, `tgl_lahir`, `gender`, `tgl_join`, `alamat`, `izin_cuti`, `izin_lainnya`, `izin_telat`, `izin_pulang_cepat`, `is_admin`, `role_id`, `division_id`, `masa_berlaku`, `status_pajak_id`, `jabatan_id`, `lokasi_id`, `ktp`, `kartu_keluarga`, `bpjs_kesehatan`, `bpjs_ketenagakerjaan`, `npwp`, `sim`, `no_pkwt`, `is_pkwt`, `cv_file`, `lamaran_file`, `no_kontrak`, `tanggal_mulai_pkwt`, `tanggal_berakhir_pkwt`, `rekening`, `nama_rekening`, `gaji_pokok`, `tunjangan_makan`, `tunjangan_transport`, `tunjangan_bpjs_kesehatan`, `tunjangan_bpjs_ketenagakerjaan`, `lembur`, `kehadiran`, `thr`, `bonus_pribadi`, `bonus_team`, `bonus_jackpot`, `izin`, `terlambat`, `mangkir`, `saldo_kasbon`, `potongan_bpjs_kesehatan`, `potongan_bpjs_ketenagakerjaan`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', NULL, NULL, 'admin@example.com', '08123456789', 'admin', '$2y$12$Ra1tBPikalcbnzo.D3mLzu6MmKRhhkHYIcYeTMyg1gUyleajWNGTK', NULL, NULL, NULL, NULL, 0, 0, 0, 0, 'superadmin', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5000000, 500000, 500000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 19:29:05', '2026-03-12 19:29:05'),
(2, 'HR', NULL, NULL, 'hr@local.test', '0800000000', 'hr', '$2y$12$qmDQeRSZfZnznePDku8VyO9461CmOEFzPMingsaPk7Zr/fvot51d2', NULL, NULL, NULL, NULL, 0, 0, 0, 0, 'user', 2, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4500000, 350000, 350000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 19:29:05', '2026-03-12 19:29:05'),
(3, 'Dokter Demo', NULL, NULL, 'dokter@example.com', '082222222222', 'dokter1', '$2y$12$4n3u5L283J16qPV1CIe.zu.5GvaWeXnH9FhhJ54Pd62rMdC/sK0he', NULL, NULL, NULL, NULL, 0, 0, 0, 0, 'user', 4, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7000000, 500000, 500000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(4, 'Perawat Demo', NULL, NULL, 'perawat@example.com', '083333333333', 'perawat1', '$2y$12$4n3u5L283J16qPV1CIe.zu.5GvaWeXnH9FhhJ54Pd62rMdC/sK0he', NULL, NULL, NULL, NULL, 0, 0, 0, 0, 'user', 3, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4000000, 300000, 300000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(5, 'Security Demo', NULL, NULL, 'security@example.com', '084444444444', 'security1', '$2y$12$4n3u5L283J16qPV1CIe.zu.5GvaWeXnH9FhhJ54Pd62rMdC/sK0he', NULL, NULL, NULL, NULL, 0, 0, 0, 0, 'user', 5, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3500000, 250000, 250000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-12 19:29:06', '2026-03-12 19:29:06'),
(6, 'Samuel parluhutan pangaribuan', NULL, NULL, 'pangaribuans111@gmail.com', '082256726860', 'Samuel', '$2y$10$yYW3jXWhQjsusvce2rJ1a.eXYfwwR4PQJ65WDYBLdtUd2g2rH0hR.', NULL, NULL, NULL, 'Jl batu badar no 34', 0, 0, 0, 0, 'user', 3, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 19:11:38', '2026-03-13 19:11:38'),
(7, 'lidia', NULL, NULL, 'l@gmail.com', '0846314925', 'lilid', '$2y$10$5qTLxfe/Y6d01a.IirdYfOIMeKPetnS.zPjY4CnioszYwdzlBkypW', NULL, NULL, NULL, 'jl kembar', 0, 0, 0, 0, 'user', 3, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1000000, 100000, 100000, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-13 20:03:16', '2026-03-13 20:03:16');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_activity_logs_type` (`activity_type`),
  ADD KEY `idx_activity_logs_user` (`user_id`),
  ADD KEY `idx_activity_logs_tanggal` (`tanggal`);

--
-- Indeks untuk tabel `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_divisions_name` (`nama_divisi`);

--
-- Indeks untuk tabel `document_files`
--
ALTER TABLE `document_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_document_files_user` (`user_id`),
  ADD KEY `idx_document_files_category` (`category`);

--
-- Indeks untuk tabel `inventories`
--
ALTER TABLE `inventories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `inventory_mutations`
--
ALTER TABLE `inventory_mutations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_inventory_mutations_inventory` (`inventory_id`);

--
-- Indeks untuk tabel `jabatans`
--
ALTER TABLE `jabatans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lokasis`
--
ALTER TABLE `lokasis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mapping_shifts`
--
ALTER TABLE `mapping_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mapping_user` (`user_id`),
  ADD KEY `idx_mapping_shift` (`shift_id`),
  ADD KEY `idx_mapping_tanggal` (`tanggal`);

--
-- Indeks untuk tabel `module_entries`
--
ALTER TABLE `module_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_module_entries_slug` (`module_slug`);

--
-- Indeks untuk tabel `patrol_checkpoints`
--
ALTER TABLE `patrol_checkpoints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_patrol_checkpoints_code` (`kode_titik`),
  ADD KEY `idx_patrol_checkpoints_name` (`nama_titik`);

--
-- Indeks untuk tabel `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_roles_slug` (`slug`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_users_role_id` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `document_files`
--
ALTER TABLE `document_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `inventories`
--
ALTER TABLE `inventories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `inventory_mutations`
--
ALTER TABLE `inventory_mutations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jabatans`
--
ALTER TABLE `jabatans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `lokasis`
--
ALTER TABLE `lokasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `mapping_shifts`
--
ALTER TABLE `mapping_shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `module_entries`
--
ALTER TABLE `module_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `patrol_checkpoints`
--
ALTER TABLE `patrol_checkpoints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
