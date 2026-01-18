<?php

echo "<h1>Operator Aritmatika</h1>";

$a = 20;
$b = 5;

echo "Variabel awal:<br>";
echo "\$a = $a <br>";
echo "\$b = $b <br>";
echo "<hr>";

$hasil_tambah = $a + $b;
echo "Penjumlahan: $a + $b = $hasil_tambah <br>";

$hasil_kurang = $a - $b;
echo "Pengurangan: $a - $b = $hasil_kurang <br>";

$hasil_kali = $a * $b;
echo "Perkalian: $a * $b = $hasil_kali <br>";

$hasil_bagi = $a / $b;
echo "Pembagian: $a / $b = $hasil_bagi <br>";

$hasil_modulo = $a % 3;
echo "Sisa Bagi: $a % 3 = $hasil_modulo <br>";

$hasil_pangkat = $b ** 3;
echo "Pangkat: $b ** 3 = $hasil_pangkat <br>";

?>