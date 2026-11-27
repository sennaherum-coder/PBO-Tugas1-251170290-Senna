<?php
// 02_constructor_destructor.php

class Penyewaan
{
    private $namaPenyewa;
    private $namaMobil;
    private $jumlahHari;
    private $hargaPerHari;

    public function __construct($namaPenyewa, $namaMobil, $jumlahHari, $hargaPerHari)
    {
        $this->namaPenyewa = $namaPenyewa;
        $this->namaMobil = $namaMobil;
        $this->jumlahHari = $jumlahHari;
        $this->hargaPerHari = $hargaPerHari;

        echo "Data penyewaan berhasil dibuat." . PHP_EOL;
    }

    public function tampilkanTagihan()
    {
        $total = $this->jumlahHari * $this->hargaPerHari;

        echo PHP_EOL . "=== TAGIHAN RENTAL MOBIL ===" . PHP_EOL;
        echo "Nama penyewa : {$this->namaPenyewa}" . PHP_EOL;
        echo "Mobil        : {$this->namaMobil}" . PHP_EOL;
        echo "Lama sewa    : {$this->jumlahHari} hari" . PHP_EOL;
        echo "Harga/hari   : Rp " . number_format($this->hargaPerHari, 0, ',', '.') . PHP_EOL;
        echo "Total bayar  : Rp " . number_format($total, 0, ',', '.') . PHP_EOL;
    }

    public function __destruct()
    {
        echo PHP_EOL . "Data penyewaan untuk {$this->namaPenyewa} selesai digunakan." . PHP_EOL;
    }
}

$sewa1 = new Penyewaan("Senna", "Brio", 2, 350000);
$sewa1->tampilkanTagihan();
