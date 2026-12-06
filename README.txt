PRAKTIKUM SESSION DAN COOKIE - PHP
Materi: 8_Session_dan_Cookies_Pengembangan.pdf
Catatan: Latihan 1 sengaja tidak dibuat sesuai permintaan.

CARA MENJALANKAN
1. Install XAMPP dan Visual Studio Code.
2. Jalankan Apache dari XAMPP Control Panel.
3. Ekstrak folder Praktikum_Session_Cookie ke C:\xampp\htdocs\
4. Buka folder hasil ekstrak di VS Code.
5. Jalankan melalui browser, bukan tombol Run Code:
   http://localhost/Praktikum_Session_Cookie/
6. Buka link latihan dari halaman index.

DATABASE / RBAC
1. Buka http://localhost/phpmyadmin
2. Buat/import database dengan mengimpor file database.sql.
3. Akun demo:
   admin / admin123
   editor / editor123
   viewer / viewer123

PENTING
- Contoh memakai data demo lokal, bukan untuk website produksi.
- Pada localhost biasa, secure cookie dibuat false agar bisa diuji melalui HTTP.
  Pada website sebenarnya yang memakai HTTPS, ubah menjadi true.
- Jangan gunakan password demo ini untuk akun pribadi.
- Untuk latihan DevTools, ubah/hapus cookie hanya pada aplikasi localhost milik sendiri.
- File latihan dibuat terpisah agar setiap konsep mudah diuji.
