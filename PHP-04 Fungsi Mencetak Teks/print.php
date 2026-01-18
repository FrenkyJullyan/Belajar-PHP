<?php

echo "<h1>Fungsi `print`</h1>";

print "Halo, ini adalah string sederhana dengan print.";
print "<br>";

$kota = "Jakarta";
print "Saya tinggal di kota " . $kota . ".";
print "<br>";

$nilai_kembalian = print "Teks ini dicetak dan `print` mengembalikan nilai 1.";
print "<br>";
print "Nilai kembalian dari print di atas adalah: " . $nilai_kembalian;

?>