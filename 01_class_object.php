<?php
// 01_class_object.php
// Contoh penggunaan class dan object pada sistem rental mobil.

class Mobil
{
    public $merk;
    public $tipe;
    public $tahun;
    public $hargaSewaPerHari;

    public function tampilkanInfo()
    {
        echo "Merk              : {$this->merk}" . PHP_EOL;
        echo "Tipe              : {$this->tipe}" . PHP_EOL;
        echo "Tahun             : {$this->tahun}" . PHP_EOL;
        echo "Harga sewa per hari: Rp " . number_format($this->hargaSewaPerHari, 0, ',', '.') . PHP_EOL;
    }

    public function hitungBiayaSewa($jumlahHari)
    {
        return $this->hargaSewaPerHari * $jumlahHari;
    }
}

// Membuat object dari class Mobil.
$mobil1 = new Mobil();
$mobil1->merk = "Toyota";
$mobil1->tipe = "Avanza";
$mobil1->tahun = 2022;
$mobil1->hargaSewaPerHari = 350000;

echo "=== DATA MOBIL RENTAL ===" . PHP_EOL;
$mobil1->tampilkanInfo();

$lamaSewa = 3;
$total = $mobil1->hitungBiayaSewa($lamaSewa);

echo "Lama sewa         : {$lamaSewa} hari" . PHP_EOL;
echo "Total biaya       : Rp " . number_format($total, 0, ',', '.') . PHP_EOL;
