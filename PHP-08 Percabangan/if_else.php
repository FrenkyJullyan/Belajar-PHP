<?php

echo "<h1>Percabangan `if-else`</h1>";
echo "<p>Blok `if` dieksekusi jika kondisi `true`, jika tidak, maka blok `else` yang akan dieksekusi.</p>";

$umur = 16;
echo "Umur Anda: $umur tahun <br>";

if ($umur >= 17) {
    echo "Anda sudah boleh membuat SIM.";
} else {
    echo "Maaf, Anda belum cukup umur untuk membuat SIM.";
}

echo "<hr>";

$password = "12345";
echo "Password yang dimasukkan: '$password' <br>";

if ($password == "rahasia123") {
    echo "Login berhasil!";
} else {
    echo "Login gagal, password salah!";
}

?>