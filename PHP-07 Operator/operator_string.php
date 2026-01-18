<?php

echo "<h1>Operator String</h1>";

$nama_depan = "Siti";
$nama_belakang = "Aisyah";

$nama_lengkap = $nama_depan . " " . $nama_belakang;

echo "Nama Depan: $nama_depan <br>";
echo "Nama Belakang: $nama_belakang <br>";
echo "Nama Lengkap (setelah digabung): $nama_lengkap <br>";
echo "<hr>";

$kalimat = "Saya sedang belajar PHP";
echo "Kalimat awal: '$kalimat' <br>";

$kalimat .= " di Petanikode.";

echo "Kalimat setelah ditambah: '$kalimat' <br>";

?>