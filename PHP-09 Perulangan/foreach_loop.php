<?php

echo "<h1>Perulangan `foreach`</h1>";
echo "<p>Perulangan ini khusus digunakan untuk memproses setiap elemen dalam sebuah array.</p>";

echo "<h2>1. Foreach pada Indexed Array</h2>";
$warna = ["Merah", "Kuning", "Hijau", "Biru"];

echo "Daftar Warna: <br>";
foreach ($warna as $w) {
    echo "- $w <br>";
}

echo "<hr>";


echo "<h2>2. Foreach pada Associative Array</h2>";
$data_buku = [
    "judul" => "Belajar PHP dari Dasar",
    "penulis" => "Petanikode",
    "tahun" => 2023
];

echo "Detail Buku: <br>";
foreach ($data_buku as $kunci => $nilai) {
    echo ucfirst($kunci) . ": " . $nilai . "<br>";
}

?>