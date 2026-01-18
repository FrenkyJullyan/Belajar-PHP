<?php

echo "<h1>Tipe Data Boolean</h1>";

$apakah_sudah_makan = true;
$apakah_sedang_tidur = false;

echo "Apakah sudah makan? ";
var_dump($apakah_sudah_makan);
echo "<br>";

echo "Apakah sedang tidur? ";
var_dump($apakah_sedang_tidur);
echo "<br>";

echo "<h2>Contoh dalam Percabangan</h2>";
if ($apakah_sudah_makan) {
    echo "Bagus, jangan lupa jaga kesehatan!";
} else {
    echo "Ayo segera makan!";
}

?>