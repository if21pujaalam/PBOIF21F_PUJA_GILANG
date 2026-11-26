<?php

namespace PujaGilang\Models;

use InvalidArgumentException;

class Produk
{
    // Property private hanya dapat diakses melalui getter dan setter
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    // Constant
    public const PAJAK = 0.11;

    public function __construct(string $kode, string $nama, int $harga, int $stok)
    {
        $this->setKode($kode);
        $this->setNama($nama);
        $this->setHarga($harga);
        $this->setStok($stok);
    }

    public function __destruct()
    {
        echo PHP_EOL;
        echo 'Objek produk ' . $this->getNama() . ' telah dihapus.' . PHP_EOL;
    }

    public function getKode(): string
    {
        return $this->kode;
    }

    public function setKode(string $kode): void
    {
        $kode = trim($kode);

        if ($kode === '') {
            throw new InvalidArgumentException('Kode produk tidak boleh kosong.');
        }

        $this->kode = strtoupper($kode);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $nama = trim($nama);

        if ($nama === '') {
            throw new InvalidArgumentException('Nama produk tidak boleh kosong.');
        }

        $this->nama = $nama;
    }

    public function getHarga(): int
    {
        return $this->harga;
    }

    public function setHarga(int $harga): void
    {
        if ($harga < 0) {
            throw new InvalidArgumentException('Harga produk tidak boleh negatif.');
        }

        $this->harga = $harga;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function setStok(int $stok): void
    {
        if ($stok < 0) {
            throw new InvalidArgumentException('Stok produk tidak boleh negatif.');
        }

        $this->stok = $stok;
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
        echo 'Kode: ' . $this->getKode() . PHP_EOL;
        echo 'Produk: ' . $this->getNama() . PHP_EOL;
        echo 'Harga: ' . self::formatRupiah($this->getHarga()) . PHP_EOL;
        echo 'Stok: ' . $this->getStok() . PHP_EOL;
        echo 'Pajak: ' . number_format(self::PAJAK * 100, 0) . '%' . PHP_EOL;
        echo PHP_EOL;
        echo 'Total harga setelah pajak: '
            . self::formatRupiah(self::hitungTotalHarga($this->getHarga()))
            . PHP_EOL;
    }
}
