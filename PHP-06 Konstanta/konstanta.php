<?php

echo "<h1>Konstanta di PHP</h1>";
echo "<p>Konstanta adalah variabel yang nilainya tetap dan tidak bisa diubah setelah dideklarasikan.</p>";

echo "<h2>1. Menggunakan `define()`</h2>";
define('NAMA_DATABASE', 'db_belajar');
define('TAHUN_RILIS', 2023);

echo "Nama Database: " . NAMA_DATABASE . "<br>";
echo "Tahun Rilis: " . TAHUN_RILIS . "<br>";

echo "<h2>2. Menggunakan `const`</h2>";
const VERSI_APP = '1.0.5';
echo "Versi Aplikasi: " . VERSI_APP . "<br>";

if (true) {
    define('STATUS_OK', 200);
}
echo "Status OK: " . STATUS_OK;

?>