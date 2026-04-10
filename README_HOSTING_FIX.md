# HRIS Hosting Fix

Paket ini merapikan aplikasi agar memakai satu front controller dari root dan mencegah redirect loop pada hosting biasa.

## Perubahan utama
- Root `index.php` menjadi pintu masuk utama.
- `public/index.php` hanya me-load pintu masuk utama, bukan redirect lagi.
- `.htaccess` root mengarahkan route ke `index.php` dan aset ke folder `public/`.
- `setup.php` sekarang mendeteksi URL tanpa `/public`.
- Session cookie hanya memakai `secure=true` saat request benar-benar HTTPS.

## Cara pakai di hosting
1. Upload seluruh isi proyek ke document root domain.
2. Buka domain Anda.
3. Jika konfigurasi database belum lengkap, isi `setup.php`.
4. Import `sql/install_mysql.sql` ke database hosting.
5. Login ke aplikasi.

## Catatan
- Untuk hosting shared seperti InfinityFree, isi `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` sesuai panel hosting.
- Jangan gunakan `localhost` atau `127.0.0.1` kecuali provider Anda memang memberi nilai itu.
