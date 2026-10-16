<?php

class Produk
{
    // Property
    public string $kode;
    public string $nama;
    public int $harga;
    public int $stok;

    // Constant
    public const PAJAK = 0.11;

    public function persentasePajak(): float
    {
        return self::PAJAK * 100;
    }

    public function totalHargaSetelahPajak(): float
    {
        return $this->harga + ($this->harga * self::PAJAK);
    }
}

// Objek
$produk = new Produk();
$produk->kode = 'P001';
$produk->nama = 'Laptop';
$produk->harga = 10000000;
$produk->stok = 5;

// Hasil
echo 'Produk: ' . $produk->nama . PHP_EOL;
echo 'Harga: Rp' . number_format($produk->harga, 0, ',', '.') . PHP_EOL;
echo 'Stok: ' . $produk->stok . PHP_EOL;
echo 'Pajak: ' . number_format($produk->persentasePajak(), 0) . '%' . PHP_EOL;
echo PHP_EOL;
echo 'Total harga setelah pajak: Rp'
    . number_format($produk->totalHargaSetelahPajak(), 0, ',', '.')
    . PHP_EOL;
