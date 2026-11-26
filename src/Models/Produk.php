<?php

namespace PujaGilang\Models;

class Produk
{
    // Property dengan access modifier private
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    // Constant
    public const PAJAK = 0.11;

    public function __construct(string $kode, string $nama, int $harga, int $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function __destruct()
    {
        echo PHP_EOL;
        echo 'Objek produk ' . $this->nama . ' telah dihapus.' . PHP_EOL;
    }

    public static function hitungPajak(int $harga): float
    {
        return $harga * self::PAJAK;
    }

    public static function hitungTotalHarga(int $harga): float
    {
        return $harga + self::hitungPajak($harga);
    }

    public static function formatRupiah(float $nilai): string
    {
        return 'Rp' . number_format($nilai, 0, ',', '.');
    }

    public function tampilkanInformasi(): void
    {
        echo 'Kode: ' . $this->kode . PHP_EOL;
        echo 'Produk: ' . $this->nama . PHP_EOL;
        echo 'Harga: ' . self::formatRupiah($this->harga) . PHP_EOL;
        echo 'Stok: ' . $this->stok . PHP_EOL;
        echo 'Pajak: ' . number_format(self::PAJAK * 100, 0) . '%' . PHP_EOL;
        echo PHP_EOL;
        echo 'Total harga setelah pajak: '
            . self::formatRupiah(self::hitungTotalHarga($this->harga))
            . PHP_EOL;
    }
}
