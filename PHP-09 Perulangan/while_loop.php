<?php

echo "<h1>Perulangan `while`</h1>";
echo "<p>Digunakan untuk melakukan perulangan selama kondisi bernilai `true`. Kondisi dicek di awal.</p>";

echo "<h2>Angka 1 sampai 5:</h2>";
$i = 1;
while ($i <= 5) {
    echo "Nomor $i <br>";
    $i++;
}

echo "<hr>";

echo "<h2>Contoh kondisi awal false:</h2>";
$j = 10;
while ($j < 5) {
    echo "Perulangan ini tidak akan pernah tampil.";
}
echo "Selesai. Tidak ada output dari perulangan di atas.";

?>