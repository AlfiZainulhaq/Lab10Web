<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, (float)$harga);
        $this->stok = max(0, (int)$stok);
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = (float)$hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += (int)$jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama Produk: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . " unit<br><hr>";
    }
}

$produk1 = new Produk("PRD-01", "Laptop Asus Vivobook", 8500000, 10);
$produk2 = new Produk("PRD-02", "Mouse Wireless Logitech", 250000, 25);

echo "<h3>Data Produk Awal</h3>";
$produk1->tampilkanInfo();
$produk2->tampilkanInfo();

$produk1->ubahHarga(8200000);
$produk1->tambahStok(5);

echo "<h3>Data Produk 1 Setelah Update Harga & Stok</h3>";
$produk1->tampilkanInfo();
?>
