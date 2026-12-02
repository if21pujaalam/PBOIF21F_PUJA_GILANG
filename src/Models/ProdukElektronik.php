<?php

namespace PujaGilang\Models;

use InvalidArgumentException;

// ProdukElektronik mewarisi seluruh property dan method dari Produk
class ProdukElektronik extends Produk
{
    private string $merek;
    private int $garansiBulan;

    public function __construct(
        string $kode,
        string $nama,
        int $harga,
        int $stok,
        string $merek,
        int $garansiBulan
    ) {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->setMerek($merek);
        $this->setGaransiBulan($garansiBulan);
    }

    public function getMerek(): string
    {
        return $this->merek;
    }

    public function setMerek(string $merek): void
    {
        $merek = trim($merek);

        if ($merek === '') {
            throw new InvalidArgumentException('Merek produk tidak boleh kosong.');
        }

        $this->merek = $merek;
    }

    public function getGaransiBulan(): int
    {
        return $this->garansiBulan;
    }

    public function setGaransiBulan(int $garansiBulan): void
    {
        if ($garansiBulan < 0) {
            throw new InvalidArgumentException('Masa garansi tidak boleh negatif.');
        }

        $this->garansiBulan = $garansiBulan;
    }

    // Method parent dioverride untuk menampilkan data khusus produk elektronik
    public function tampilkanInformasi(): void
    {
        parent::tampilkanInformasi();
        echo 'Merek: ' . $this->getMerek() . PHP_EOL;
        echo 'Garansi: ' . $this->getGaransiBulan() . ' bulan' . PHP_EOL;
    }
}
