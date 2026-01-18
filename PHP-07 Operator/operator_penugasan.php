<?php

echo "<h1>Operator Penugasan (Assignment)</h1>";
echo "<p>Operator ini digunakan untuk memberikan nilai ke sebuah variabel.</p>";

$a = 10;
echo "Nilai awal \$a = $a <br>";
echo "<hr>";

$a += 5;
echo "Setelah \$a += 5, nilai \$a menjadi $a <br>";

$a -= 3;
echo "Setelah \$a -= 3, nilai \$a menjadi $a <br>";

$a *= 2;
echo "Setelah \$a *= 2, nilai \$a menjadi $a <br>";

$a /= 4;
echo "Setelah \$a /= 4, nilai \$a menjadi $a <br>";

$a %= 2;
echo "Setelah \$a %= 2, nilai \$a menjadi $a <br>";

$kalimat = "Halo";
$kalimat .= ", Dunia!";
echo "<hr>Contoh pada string: $kalimat <br>";

?>