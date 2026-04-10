# Deploy InfinityFree (Clean)

1. Upload **isi ZIP ini ke dalam folder `htdocs`** di InfinityFree.
2. Extract ZIP **di dalam `htdocs`**, bukan di luar.
3. Buka `https://domain-anda/setup.php` jika domain mengarah langsung ke `htdocs`, atau `https://domain-anda/public/` setelah password tersimpan.
4. Di halaman `setup.php`, isi **password MySQL** Anda lalu klik **Simpan & Tes Koneksi**.
5. Import file `sql/install_mysql.sql` ke database `if0_41368372_absen` lewat phpMyAdmin.
6. Buka aplikasi dari `https://domain-anda/public/`.

Jika belum mengisi password database, aplikasi otomatis akan mengarahkan Anda ke `setup.php` agar tidak langsung error 500.
