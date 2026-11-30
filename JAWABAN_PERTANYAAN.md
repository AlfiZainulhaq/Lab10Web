# Jawaban Pertanyaan Pemahaman — Praktikum 10

1. **Perbedaan class dan object dengan contoh:**
   - **Class** adalah cetak biru (*blueprint*) atau kerangka definisi yang berisi property (data) dan method (perilaku). Contoh: `class Mobil { ... }`.
   - **Object** adalah instansiasi nyata dari class yang dibuat menggunakan keyword `new`. Contoh: `$mobilA = new Mobil();`. Satu class dapat menghasilkan banyak object dengan nilai property berbeda.

2. **Fungsi constructor dan kapan `__construct()` dijalankan:**
   - Constructor berfungsi untuk melakukan inisialisasi awal pada property object atau menyiapkan resource (seperti koneksi database) saat object pertama kali dibuat. Method `__construct()` dijalankan secara otomatis tepat ketika perintah `new NamaClass()` dieksekusi.

3. **Perbedaan `public`, `private`, dan `protected`:**
   - `public`: Property atau method dapat diakses dari mana saja (dari dalam class, class turunan, maupun dari luar class).
   - `private`: Hanya dapat diakses dari dalam class yang mendeklarasikannya sendiri.
   - `protected`: Dapat diakses dari dalam class itu sendiri serta oleh class turunannya (*inheritance*), namun tidak bisa diakses dari luar.

4. **Fungsi `$this` di dalam method class:**
   - `$this` merupakan pseudo-variable yang merujuk pada instance object yang sedang aktif/memanggil method tersebut. Digunakan untuk mengakses property atau memanggil method lain di dalam class yang sama (contoh: `$this->warna`).

5. **Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**
   - Karena file class library (seperti `Form.php` dan `Database.php`) hanya berisi deklarasi class, property, dan method (cetak biru). Tidak ada kode eksekusi instansiasi (`new`) maupun perintah output (`echo`) di luar class sehingga file tersebut dirancang untuk di-*include* dan digunakan kembali oleh file aplikasi lain.

6. **Alur penggunaan class Form dari membuat object hingga menampilkan form:**
   - Muat file class menggunakan `require_once 'class/Form.php';` -> Buat object dengan `$form = new Form($action, $submit);` -> Daftarkan setiap input field melalui `$form->addField(...)` ke dalam array `$fields` -> Panggil `$form->displayForm();` untuk me-render tag `<form>` beserta seluruh elemen HTML input-nya.

7. **Tanggung jawab class Database:**
   - Mengelola siklus hidup koneksi ke server MySQL/MariaDB serta menyediakan method terenkapsulasi untuk menjalankan operasi CRUD (Create, Read, Update, Delete) menggunakan *prepared statement*.

8. **Mengapa konfigurasi koneksi dipisahkan dari class Database?**
   - Untuk meningkatkan keamanan dan fleksibilitas pemeliharaan (*maintainability*). Jika kredensial database berubah (misalnya pindah dari server lokal ke server produksi), cukup mengubah file `config.php` tanpa perlu menyentuh kode logika pada `Database.php`. File `config.php` juga dapat dikecualikan dari repository Git (`.gitignore`).

9. **Perbedaan module dan template:**
   - **Module** berisi logika bisnis dan tampilan spesifik untuk setiap fitur/halaman (misalnya CRUD artikel atau kategori).
   - **Template** berisi komponen kerangka antarmuka (UI) yang digunakan secara berulang di seluruh halaman, seperti `header.php`, `sidebar.php`, dan `footer.php`.

10. **Fungsi `index.php` sebagai front controller:**
    - Menjadi satu-satunya pintu masuk (*single entry point*) untuk semua request HTTP. `index.php` bertugas memuat class library, memulai session, membaca segmen URL, mencocokkan route dengan whitelist, lalu menyusun tampilan akhir dengan menggabungkan template dan file modul yang sesuai.

11. **Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
    - Melalui modul Apache `mod_rewrite`. Aturan `RewriteCond` memeriksa apakah URL yang diminta bukan file fisik (`!-f`) dan bukan direktori fisik (`!-d`). Jika bukan keduanya, `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` mengalihkan seluruh path URL sebagai `PATH_INFO` ke `index.php` secara transparan di sisi server.

12. **Mengapa router perlu whitelist route?**
    - Untuk mencegah celah keamanan *Local File Inclusion* (LFI) atau *Directory Traversal*. Jika path file dibentuk langsung dari input URL tanpa validasi daftar rute yang diizinkan, penyerang dapat memanipulasi URL untuk mengeksekusi file sensitif di server.

13. **Risiko SQL injection dan bagaimana prepared statement membantu menguranginya:**
    - **SQL Injection** terjadi ketika input pengguna digabungkan langsung ke dalam string query SQL, sehingga karakter khusus (seperti tanda kutip `'`) dapat memanipulasi struktur perintah SQL asli (misalnya menghapus tabel atau melewati autentikasi).
    - **Prepared Statement** memisahkan kerangka perintah SQL (`prepare`) dari nilai datanya (`bind_param`). Parameter input diperlakukan murni sebagai data literal, bukan kode SQL yang dapat dieksekusi.

14. **Alur request browser hingga konten modul ditampilkan:**
    1. Browser mengirimkan HTTP request (misal: `/lab10_php_oop/artikel/tambah`).
    2. Apache web server membaca `.htaccess` dan meneruskan request ke `index.php/artikel/tambah`.
    3. `index.php` memuat class library (`Database.php`, `Form.php`), memecah segmen URL menjadi module `artikel` dan page `tambah`.
    4. Router memvalidasi route `artikel/tambah` pada array whitelist `$routes`.
    5. File `module/artikel/tambah.php` dijalankan untuk memproses form dan query database.
    6. Hasil modul dibungkus dengan `template/header.php`, `template/sidebar.php`, dan `template/footer.php`, lalu dikirim kembali sebagai response HTML ke browser.
