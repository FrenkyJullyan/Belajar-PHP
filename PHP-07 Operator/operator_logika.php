<?php

echo "<h1>Operator Logika</h1>";
echo "<p>Operator ini digunakan untuk mengkombinasikan beberapa kondisi (ekspresi boolean).</p>";

$punya_sim = true;
$umur_cukup = 17;

echo "Punya SIM? " . ($punya_sim ? 'Ya' : 'Tidak') . "<br>";
echo "Umur Cukup (>= 17)? " . ($umur_cukup >= 17 ? 'Ya' : 'Tidak') . "<br>";
echo "<hr>";

$boleh_mengemudi = $punya_sim && ($umur_cukup >= 17);
echo "Boleh mengemudi? (AND) -> ";
var_dump($boleh_mengemudi);
echo "<br>";

$dapat_diskon = ($umur_cukup < 15) || ($umur_cukup > 60);
echo "Dapat diskon lansia/anak-anak? (OR) -> ";
var_dump($dapat_diskon);
echo "<br>";

$sedang_hujan = false;
$bawa_payung = !$sedang_hujan;
echo "Sedang tidak hujan? (NOT) -> ";
var_dump(!$sedang_hujan);
echo "<br>";

?>