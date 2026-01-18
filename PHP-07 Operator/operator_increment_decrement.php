<?php

echo "<h1>Operator Increment & Decrement</h1>";
echo "<p>Operator ini digunakan untuk menaikkan atau menurunkan nilai variabel sebanyak satu.</p>";

$angka = 5;
echo "Nilai awal \$angka = $angka <br>";
echo "<hr>";

echo "<h2>Pre-increment (++\$angka)</h2>";
echo "<p>Nilai variabel dinaikkan dulu, baru kemudian ditampilkan/diproses.</p>";
$angka_pre_inc = ++$angka;
echo "Hasil dari ++\$angka: $angka_pre_inc <br>";
echo "Nilai \$angka sekarang: $angka <br>";
echo "<hr>";

$angka = 5;

echo "<h2>Post-increment (\$angka++)</h2>";
echo "<p>Nilai variabel ditampilkan/diproses dulu, baru kemudian dinaikkan.</p>";
$angka_post_inc = $angka++;
echo "Hasil dari \$angka++: $angka_post_inc <br>";
echo "Nilai \$angka sekarang: $angka <br>";
echo "<hr>";

$angka = 5;

echo "<h2>Pre-decrement (--\$angka)</h2>";
echo "<p>Nilai variabel diturunkan dulu, baru kemudian ditampilkan/diproses.</p>";
$angka_pre_dec = --$angka;
echo "Hasil dari --\$angka: $angka_pre_dec <br>";
echo "Nilai \$angka sekarang: $angka <br>";
echo "<hr>";

$angka = 5;

echo "<h2>Post-decrement (\$angka--)</h2>";
echo "<p>Nilai variabel ditampilkan/diproses dulu, baru kemudian diturunkan.</p>";
$angka_post_dec = $angka--;
echo "Hasil dari \$angka--: $angka_post_dec <br>";
echo "Nilai \$angka sekarang: $angka <br>";
echo "<hr>";

?>