<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal. Pastikan MySQL aktif dan database 'latihan_oop' sudah dibuat.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // --- Method untuk Tabel Users (Latihan 3 & Bagian 6) ---
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- Method untuk Tabel Artikel (Tugas Integrasi Utama & Pengayaan C) ---
    public function getAllArtikel()
    {
        $sql = "SELECT a.*, k.nama_kategori 
                FROM artikel a 
                LEFT JOIN kategori k ON a.kategori_id = k.id 
                ORDER BY a.id DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori_id, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sisss", $judul, $kategori_id, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori_id, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("sisssi", $judul, $kategori_id, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- Method untuk Tabel Kategori (Latihan Pengayaan D) ---
    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id ASC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertKategori($nama_kategori, $keterangan)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama_kategori, $keterangan);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama_kategori, $keterangan)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama_kategori, $keterangan, $id);
        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
