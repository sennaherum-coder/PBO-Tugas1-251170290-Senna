<?php
// 03_encapsulation_constant.php

class RentalMobil
{
    public const NAMA_RENTAL = "Senna Rental Mobil";
    public const BIAYA_ADMIN = 25000;

    private $namaPenyewa;
    private $hargaSewaPerHari;
    private $jumlahHari;

    public function __construct($namaPenyewa, $hargaSewaPerHari, $jumlahHari)
    {
        $this->setNamaPenyewa($namaPenyewa);
        $this->setHargaSewaPerHari($hargaSewaPerHari);
        $this->setJumlahHari($jumlahHari);
    }

    public function setNamaPenyewa($nama)
    {
        $this->namaPenyewa = trim($nama);
    }

    public function getNamaPenyewa()
    {
        return $this->namaPenyewa;
    }

    public function setHargaSewaPerHari($harga)
    {
        if ($harga <= 0) {
            throw new InvalidArgumentException("Harga sewa harus lebih dari 0.");
        }
        $this->hargaSewaPerHari = $harga;
    }

    public function setJumlahHari($hari)
    {
        if ($hari <= 0) {
            throw new InvalidArgumentException("Jumlah hari harus lebih dari 0.");
        }
        $this->jumlahHari = $hari;
    }

    public function hitungTotal()
    {
        return ($this->hargaSewaPerHari * $this->jumlahHari) + self::BIAYA_ADMIN;
    }

    public function tampilkanRingkasan()
    {
        echo "=== " . self::NAMA_RENTAL . " ===" . PHP_EOL;
        echo "Nama penyewa : " . $this->getNamaPenyewa() . PHP_EOL;
        echo "Harga/hari   : Rp " . number_format($this->hargaSewaPerHari, 0, ',', '.') . PHP_EOL;
        echo "Lama sewa    : {$this->jumlahHari} hari" . PHP_EOL;
        echo "Biaya admin  : Rp " . number_format(self::BIAYA_ADMIN, 0, ',', '.') . PHP_EOL;
        echo "Total bayar  : Rp " . number_format($this->hitungTotal(), 0, ',', '.') . PHP_EOL;
    }
}

try {
    $transaksi = new RentalMobil("Budi", 400000, 2);
    $transaksi->tampilkanRingkasan();
} catch (InvalidArgumentException $error) {
    echo "Kesalahan: " . $error->getMessage() . PHP_EOL;
}
