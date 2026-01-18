<?php

echo "<h1>Variabel di PHP</h1>";

$nama_depan = "Budi";
$nama_belakang = "Santoso";
$umur = 25;

echo "Nama saya adalah $nama_depan $nama_belakang.<br>";
echo "Umur saya $umur tahun.<br>";

echo "<p>Nilai variabel bisa diubah:</p>";
$umur = 26;
echo "Tahun depan, umur saya menjadi $umur tahun.<br>";

$nama_variabel = "alamat";
$$nama_variabel = "Jalan Merdeka No. 10";

echo "Saya tinggal di $alamat.";

?>