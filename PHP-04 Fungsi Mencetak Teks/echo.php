<?php
echo "<h1>Fungsi `echo`</h1>";

// 1. Mencetak string sederhana
echo "Halo, ini adalah string sederhana.";
echo "<br>"; // Menggunakan tag HTML untuk baris baru

// 2. Mencetak dengan menggabungkan variabel
$nama = "Andi";
echo "Selamat pagi, " . $nama . "!";
echo "<br>";

// 3. `echo` bisa mencetak beberapa parameter sekaligus
echo "Ini", " string", " yang", " dipisah", " koma.";
echo "<br>";

// 4. `echo` tidak memiliki nilai kembalian (return value)
 echo "tes"; // Ini akan menghasilkan parse error

?>
