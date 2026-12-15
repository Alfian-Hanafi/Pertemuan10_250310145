<?php
require_once "Buku.php";

echo "<pre>";

echo "1. Validasi judul benar  : ";
var_export(Buku::judulValid("OOP PHP"));

echo "\n2. Validasi judul kosong : ";
var_export(Buku::judulValid("   "));

$buku1 = new Buku("OOP PHP", "Andi");
$buku2 = new Buku("Basis Data", "Budi");

echo "\n3. Jumlah objek          : " . Buku::getJumlahDibuat();
echo "\n4. Akses static property : " . Buku::$jumlahDibuat;

$buku1->pinjam(); // hanya buku1 yang dipinjam

echo "\n5. State instance";
echo "\n   " . $buku1->info();
echo "\n   " . $buku2->info();

echo "</pre>";
