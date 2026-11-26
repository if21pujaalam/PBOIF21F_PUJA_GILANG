<?php

use PujaGilang\Models\Produk;

require_once __DIR__ . '/src/Models/Produk.php';

// Objek
$produk = new Produk('P001', 'Laptop', 10000000, 5);

// Memanggil method untuk menampilkan hasil
$produk->tampilkanInformasi();

// Menghapus objek dan memanggil destructor
unset($produk);
