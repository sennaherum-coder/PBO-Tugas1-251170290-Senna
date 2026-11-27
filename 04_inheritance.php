<?php
// 04_inheritance.php
// Inheritance: class MobilKeluarga mewarisi properti dan method dari class Mobil.

class Mobil
{
    protected $merk;
    protected $nama;
    protected $hargaSewaPerHari;

    public function __construct($merk, $nama, $hargaSewaPerHari)
    {
        $this->merk = $merk;
        $this->nama = $nama;
        $this->hargaSewaPerHari = $hargaSewaPerHari;
    }

    public function tampilkanInfo()
    {
        echo "Merk        : {$this->merk}" . PHP_EOL;
        echo "Nama mobil  : {$this->nama}" . PHP_EOL;
        echo "Harga/hari  : Rp " . number_format($this->hargaSewaPerHari, 0, ',', '.') . PHP_EOL;
    }

    public function hitungSewa($hari)
    {
        return $this->hargaSewaPerHari * $hari;
    }
}

class MobilKeluarga extends Mobil
{
    private $jumlahKursi;

    public function __construct($merk, $nama, $hargaSewaPerHari, $jumlahKursi)
    {
        parent::__construct($merk, $nama, $hargaSewaPerHari);
        $this->jumlahKursi = $jumlahKursi;
    }

    // Method override: menambahkan informasi jumlah kursi.
    public function tampilkanInfo()
    {
        parent::tampilkanInfo();
        echo "Jumlah kursi: {$this->jumlahKursi}" . PHP_EOL;
    }
}

$mobil = new MobilKeluarga("Mitsubishi", "Xpander", 450000, 7);
echo "=== MOBIL KELUARGA ===" . PHP_EOL;
$mobil->tampilkanInfo();

$hari = 4;
echo "Lama sewa   : {$hari} hari" . PHP_EOL;
echo "Total biaya : Rp " . number_format($mobil->hitungSewa($hari), 0, ',', '.') . PHP_EOL;
