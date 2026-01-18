<?php

echo "<h1>Tipe Data String</h1>";

$nama = 'Andi';
echo 'Halo, nama saya $nama';
echo "<br>";

$nama = "Budi";
echo "Halo, nama saya $nama";
echo "<br>";

$kata1 = "Selamat";
$kata2 = "Pagi";
$salam = $kata1 . " " . $kata2 . "!";
echo $salam;
echo "<br>";

$paragraf = <<<TEKS
Ini adalah contoh string yang sangat panjang,
dibuat menggunakan sintaks heredoc.
Kita bisa menulis beberapa baris teks di sini,
dan variabel seperti $nama juga akan terbaca.
TEKS;

echo $paragraf;

?>