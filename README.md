# HRIS Premium - Protected Source Build

Build ini sudah ditambah sistem lisensi bertanda tangan digital agar aman dipublikasikan di GitHub sebagai source-available repository.

## Yang sudah ditambahkan
- aktivasi lisensi wajib sebelum aplikasi operasional;
- verifikasi lisensi dengan **public key**;
- private signing key disimpan terpisah dan di-ignore oleh Git;
- domain/host lock;
- request code lock per instalasi;
- file `LICENSE.md` dan checklist publish ke GitHub.

## Alur pakai yang disarankan
1. Clone / extract project.
2. Generate key pair sekali dengan `php tools/generate_license_keys.php`.
3. Simpan private key di luar GitHub.
4. Buat lisensi client dengan `php tools/sign_license.php ...`.
5. Buka aplikasi, masuk ke halaman aktivasi, lalu upload/tempel lisensinya.
6. Setelah lisensi valid, baru user bisa login dan memakai aplikasi.

## Login default (setelah lisensi aktif)
- Admin
  - Username: `admin`
  - Password: `admin_123`
- HR
  - Username: `hr`
  - Password: `hr_123`

## File penting
- `LICENSE.md`
- `README_LICENSE_PROTECTION.md`
- `GITHUB_PUBLISH_CHECKLIST.md`
- `tools/generate_license_keys.php`
- `tools/sign_license.php`

## Catatan penting
Karena ini masih aplikasi PHP dengan source code terbuka, proteksi ini membuat aplikasi **tidak mudah** dipakai tanpa izin, tetapi tidak bisa menjamin 100% anti-bypass. Untuk proteksi lebih kuat, kombinasikan dengan ionCube/SourceGuardian atau server lisensi online.
