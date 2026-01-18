<?php

echo "<h1>Operator Perbandingan</h1>";
echo "<p>Operator ini digunakan untuk membandingkan dua nilai dan hasilnya adalah boolean (true atau false).</p>";

$x = 10;
$y = "10";
$z = 5;

echo "\$x = $x (integer)<br>";
echo "\$y = '$y' (string)<br>";
echo "\$z = $z (integer)<br>";
echo "<hr>";

echo " (\$x == \$y) -> ";
var_dump($x == $y);
echo "<br>";

echo " (\$x === \$y) -> ";
var_dump($x === $y);
echo "<br>";

echo " (\$x != \$z) -> ";
var_dump($x != $z);
echo "<br>";

echo " (\$x !== \$y) -> ";
var_dump($x !== $y);
echo "<br>";

echo " (\$x > \$z) -> ";
var_dump($x > $z);
echo "<br>";

echo " (\$x < \$z) -> ";
var_dump($x < $z);
echo "<br>";

echo " (\$x >= \$z) -> ";
var_dump($x >= $z);
echo "<br>";

echo " (\$x <= \$z) -> ";
var_dump($x <= $z);
echo "<br>";

?>