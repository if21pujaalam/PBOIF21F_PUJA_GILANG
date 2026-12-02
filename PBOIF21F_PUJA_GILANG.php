<?php

use PujaGilang\Models\ProdukElektronik;

require_once __DIR__ . '/src/Models/Produk.php';
require_once __DIR__ . '/src/Models/ProdukElektronik.php';

// Objek class turunan ProdukElektronik
$produk = new ProdukElektronik(
    'P001',
    'Laptop',
    10000000,
    5,
    'Lenovo',
    24
);

// Memanggil method untuk menampilkan hasil
$produk->tampilkanInformasi();

// Menghapus objek dan memanggil destructor
unset($produk);
