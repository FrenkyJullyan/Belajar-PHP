<?php

echo "<h1>Tipe Data Array</h1>";

echo "<h2>1. Indexed Array (Indeks numerik)</h2>";
$hewan = array("Kucing", "Anjing", "Burung");
$buah = ["Apel", "Jeruk", "Mangga"];

echo "Saya suka buah " . $buah[0] . ".<br>";
echo "Saya punya hewan peliharaan " . $hewan[1] . ".<br>";


echo "<h2>2. Associative Array (Indeks berupa string/key)</h2>";
$data_mahasiswa = [
    "nama" => "Budi Hartono",
    "npm" => "12345678",
    "jurusan" => "Teknik Informatika"
];

echo "Nama Mahasiswa: " . $data_mahasiswa["nama"] . "<br>";
echo "NPM: " . $data_mahasiswa["npm"] . "<br>";

echo "<h2>3. Multidimensional Array (Array di dalam array)</h2>";
$nilai = [
    "Budi" => ["matematika" => 90, "fisika" => 85],
    "Andi" => ["matematika" => 80, "fisika" => 92]
];

echo "Nilai matematika Budi: " . $nilai["Budi"]["matematika"] . "<br>";
echo "Nilai fisika Andi: " . $nilai["Andi"]["fisika"] . "<br>";

echo "<h3>Melihat struktur array dengan print_r</h3>";
echo "<pre>";
print_r($nilai);
echo "</pre>";

?>