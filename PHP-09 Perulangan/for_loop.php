<?php
echo "<h1>Perulangan `for`</h1>";
echo "<p>Digunakan saat kita sudah tahu berapa kali perulangan akan dilakukan.</p>";

// Format: for (inisialisasi; kondisi; increment/decrement) { ... kode ... }

// Contoh 1: Menampilkan angka 1 sampai 10
echo "<h2>Angka 1 sampai 10:</h2>";
for ($i = 1; $i <= 10; $i++) {
    echo "Angka ke-$i <br>";
}

echo "<hr>";

// Contoh 2: Menampilkan angka menurun dari 5 ke 1
echo "<h2>Hitung mundur 5 sampai 1:</h2>";
for ($j = 5; $j >= 1; $j--) {
    echo "$j... <br>";
}
echo "Mulai! <br>";

echo "<hr>";

// Contoh 3: Menampilkan bilangan genap antara 1 sampai 20
echo "<h2>Bilangan genap 1-20:</h2>";
for ($k = 2; $k <= 20; $k += 2) {
    echo "$k ";
}

?>
