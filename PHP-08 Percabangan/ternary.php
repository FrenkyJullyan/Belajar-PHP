<?php

echo "<h1>Operator Ternary</h1>";
echo "<p>Bentuk singkat dari percabangan `if-else`.</p>";

$umur = 20;
$status = ($umur >= 17) ? "Dewasa" : "Anak-anak";

echo "Umur: $umur tahun <br>";
echo "Status: $status <br>";

echo "<hr>";

$gender = "Pria";
$sapaan = ($gender == "Pria") ? "Bapak" : "Ibu";

echo "Gender: $gender <br>";
echo "Sapaan: Halo, $sapaan. <br>";

?>