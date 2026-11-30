CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan_oop;

-- Tabel users (Latihan 3 & Integrasi Form-Database)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel kategori (Latihan Pengayaan D)
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    keterangan TEXT NULL
);

-- Tabel artikel (Tugas Integrasi Utama & Latihan Pengayaan B, C)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori_id INT NULL,
    status ENUM('Draft', 'Publish') DEFAULT 'Draft',
    tag VARCHAR(150) NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_artikel_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Data awal kategori
INSERT INTO kategori (nama_kategori, keterangan) VALUES
('Teknologi', 'Artikel seputar pemrograman, web, dan teknologi informasi'),
('Pendidikan', 'Artikel akademik dan pembelajaran mahasiswa'),
('Berita', 'Informasi terkini dan pengumuman');

-- Data awal artikel
INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Pengenalan PHP OOP', 1, 'Publish', 'PHP, OOP, Web', 'Object-Oriented Programming pada PHP membantu menyusun kode lebih modular, rapi, dan mudah dipelihara.'),
('Membangun Framework Modular', 1, 'Publish', 'Routing, MVC, PHP', 'Front controller menggunakan index.php dan .htaccess memudahkan pengelolaan URL yang bersih dan terstruktur.');

-- Data awal users
INSERT INTO users (nama, email) VALUES
('Budi Santoso', 'budi@example.com'),
('Siti Aminah', 'siti@example.com');
