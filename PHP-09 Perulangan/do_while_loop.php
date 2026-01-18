<?php

echo "<h1>Perulangan `do-while`</h1>";
echo "<p>Mirip seperti `while`, tapi blok kode dijalankan minimal satu kali sebelum kondisi dicek.</p>";

echo "<h2>Angka 1 sampai 5:</h2>";
$i = 1;
do {
    echo "Nomor $i <br>";
    $i++;
} while ($i <= 5);

echo "<hr>";

echo "<h2>Contoh kondisi awal false:</h2>";
$j = 10;
do {
    echo "Perulangan `do-while` ini dijalankan satu kali. Nilai j adalah $j.<br>";
    $j++;
} while ($j < 5);

echo "Selesai.";

?>