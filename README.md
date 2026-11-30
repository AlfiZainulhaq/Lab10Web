# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

Repository ini berisi hasil pengerjaan **Praktikum 10 Pemrograman Web** yang mencakup konsep dasar Object-Oriented Programming (OOP) pada PHP, pembuatan Class Library (`Form` dan `Database`), integrasi CRUD dengan Prepared Statement, serta pembangunan kerangka aplikasi modular berbasis Front Controller dan URL Routing.

---

## Deskripsi Project
Project dibagi menjadi dua bagian utama:
1. **Folder `latihan/`**: Berisi implementasi latihan mandiri sesuai urutan modul (Class `Mobil`, Latihan 1 Class `Mahasiswa`, Latihan Pengayaan Class `Produk`, Latihan 2 Pengembangan `Form`, Latihan 3 `Database`, serta Integrasi Form & Database).
2. **Folder `lab10_php_oop/`**: Aplikasi web modular lengkap dengan fitur CRUD **Artikel**, **Kategori**, dan **Pengguna**, menggunakan template terpisah (`header`, `sidebar`, `footer`) serta sistem routing berbasis `.htaccess` dan `index.php`.

---

## Kebutuhan Perangkat
- PHP >= 8.0 (ekstensi `mysqli` aktif)
- Web Server Apache dengan modul `mod_rewrite` aktif (XAMPP / Laragon / LAMP Stack)
- MySQL / MariaDB
- Web Browser & Visual Studio Code

---

## Instalasi & Konfigurasi Database
1. Ekstrak file ZIP dan salin folder `lab10_php_oop` ke direktori docroot web server Anda (misalnya `C:/xampp/htdocs/lab10_php_oop` atau `/var/www/html/lab10_php_oop`).
2. Buka **phpMyAdmin** atau terminal MySQL, lalu import file `database.sql` yang tersedia di root folder ini untuk membuat database `latihan_oop` beserta tabel `users`, `kategori`, dan `artikel`.
3. Sesuaikan kredensial koneksi pada file `lab10_php_oop/config.php` jika diperlukan:
   ```php
   $config = [
       "host" => "localhost",
       "username" => "root",
       "password" => "",
       "db_name" => "latihan_oop"
   ];
   ```
4. Pastikan `mod_rewrite` pada Apache aktif dan konfigurasi `AllowOverride All` diizinkan agar file `.htaccess` berjalan normal.

---

## Struktur Direktori
```text
Lab10Web/
├── database.sql                        # Skema database & data awal
├── JAWABAN_PERTANYAAN.md               # Jawaban 14 pertanyaan pemahaman modul
├── README.md                           # Dokumentasi praktikum
├── latihan/                            # File latihan & pengayaan terpisah
│   ├── mobil.php                       # Praktik 2.2 Class Mobil
│   ├── latihan1_mahasiswa.php          # Latihan 1 Class Mahasiswa
│   ├── latihan_pengayaan_produk.php    # Latihan Pengayaan A Class Produk
│   ├── latihan2_form.php               # Latihan 2 Pengembangan Form Dinamis
│   ├── latihan3_database.php           # Latihan 3 Uji Koneksi & CRUD Database
│   └── latihan_integrasi_user.php      # Bagian 6 Integrasi Form & Database
└── lab10_php_oop/                      # Aplikasi Framework Modular Utama
    ├── .htaccess                       # Konfigurasi URL Rewrite Apache
    ├── config.php                      # Konfigurasi koneksi database
    ├── index.php                       # Front Controller & Whitelist Router
    ├── assets/
    │   └── style.css                   # Stylesheet tampilan aplikasi
    ├── class/
    │   ├── Database.php                # Class library MySQLi + Prepared Statement
    │   └── Form.php                    # Class library generator form dinamis
    ├── module/
    │   ├── artikel/                    # Modul CRUD Artikel (index, tambah, ubah)
    │   ├── kategori/                   # Modul CRUD Kategori (index, tambah, ubah)
    │   └── user/                       # Modul CRUD Pengguna (index, tambah)
    └── template/
        ├── header.php                  # Header layout & pemanggilan CSS
        ├── sidebar.php                 # Navigasi menu sidebar
        └── footer.php                  # Footer layout
```

---

## Daftar Route Aplikasi Modular
Akses melalui browser dengan base URL `http://localhost/lab10_php_oop/`:

| Route URL | File Tujuan | Keterangan |
| :--- | :--- | :--- |
| `/artikel/index` | `module/artikel/index.php` | Menampilkan daftar artikel & aksi hapus |
| `/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel baru (validasi server-side) |
| `/artikel/ubah?id={id}` | `module/artikel/ubah.php` | Form ubah data artikel berdasarkan ID |
| `/kategori/index` | `module/kategori/index.php` | Menampilkan daftar kategori artikel |
| `/kategori/tambah` | `module/kategori/tambah.php` | Form tambah kategori baru |
| `/kategori/ubah?id={id}` | `module/kategori/ubah.php` | Form ubah kategori berdasarkan ID |
| `/user/index` | `module/user/index.php` | Menampilkan daftar pengguna |
| `/user/tambah` | `module/user/tambah.php` | Form tambah pengguna baru |
| `/admin/rahasia` *(tidak terdaftar)* | *HTTP 404* | Menampilkan pesan error 404 dari router |

---

## Langkah Pengujian
1. **Uji Latihan Dasar**: Jalankan file di dalam folder `latihan/` melalui browser untuk memverifikasi konsep class, object independen, form dinamis, dan koneksi database.
2. **Uji Routing & 404**: Buka `http://localhost/lab10_php_oop/artikel/index` dan coba akses `http://localhost/lab10_php_oop/admin/rahasia` untuk memastikan halaman 404 muncul.
3. **Uji CRUD & Karakter Khusus**: Tambahkan artikel baru dengan judul/isi yang mengandung tanda kutip (`'`) atau tag HTML (`<script>`) untuk memastikan *prepared statement* dan `htmlspecialchars()` bekerja mencegah SQL Injection serta XSS.

---

## Kendala dan Solusi
- **Kendala 1: URL bersih tanpa `index.php` menghasilkan error 404 Not Found dari Apache.**
  - **Solusi:** Mengaktifkan modul `rewrite_module` pada konfigurasi `httpd.conf` Apache serta memastikan `RewriteBase /lab10_php_oop/` pada `.htaccess` sesuai dengan nama folder di dalam `htdocs`.
- **Kendala 2: Error *Cannot modify header information - headers already sent* saat melakukan `header("Location: ...")` setelah simpan/hapus data.**
  - **Solusi:** Menggunakan output buffering (`ob_start()` dan `ob_get_clean()`) pada `index.php` sebelum `template/header.php` di-include sehingga proses redirect dari dalam modul berjalan tanpa bentrok dengan output HTML.
