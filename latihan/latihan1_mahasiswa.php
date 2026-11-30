<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8') . "<br><hr>";
    }
}

$mhs1 = new Mahasiswa("312510001", "Ahmad Fauzi", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510002", "Rina Kartika", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510003", "Dedi Pratama", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

// Ubah prodi mhs2 untuk membuktikan object bersifat independen
$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<h3>Setelah Perubahan Program Studi Mahasiswa 2</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>
