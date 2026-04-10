# Setup InfinityFree

1. Upload semua isi ZIP ke folder `htdocs`.
2. Buka `https://domain-anda.infinityfreeapp.com/setup.php`.
3. Isi kredensial MySQL dari panel InfinityFree > MySQL Databases.
4. Simpan konfigurasi dan pastikan tes koneksi berhasil.
5. Import `sql/install_mysql.sql` lewat phpMyAdmin.
6. Buka `https://domain-anda.infinityfreeapp.com/public/`.

Catatan:
- InfinityFree tidak memakai `localhost` / `127.0.0.1` untuk MySQL.
- Pakai hostname yang diberikan panel, misalnya `sql211.infinityfree.com`.
- Username MySQL juga bukan `root`.
