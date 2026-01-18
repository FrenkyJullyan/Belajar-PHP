<?php

echo "<h1>Percabangan `if`</h1>";
echo "<p>Blok `if` akan mengeksekusi kode di dalamnya jika kondisi bernilai `true`.</p>";

$nilai = 80;

echo "Nilai ujian saya: $nilai <br>";

if ($nilai >= 75) {
    echo "Selamat, Anda dinyatakan LULUS! <br>";
}

$belanja = 200000;

echo "<br>Total belanja: Rp $belanja <br>";
if ($belanja >= 150000) {
    echo "Selamat, Anda mendapatkan diskon! <br>";
}

?>