<?php

echo "<h1>Tipe Data NULL</h1>";

echo "<h2>1. Variabel dengan nilai NULL</h2>";
$variabel_null = NULL;
var_dump($variabel_null);
echo "<br>";

echo "<h2>2. Variabel yang belum diisi nilai</h2>";
@var_dump($kosong);
echo "<br>";

echo "<h2>3. Variabel yang di-unset</h2>";
$nama = "Budi";
echo "Nilai variabel \$nama sebelum di-unset: $nama <br>";
unset($nama);
echo "Setelah di-unset, ";
@var_dump($nama);

?>