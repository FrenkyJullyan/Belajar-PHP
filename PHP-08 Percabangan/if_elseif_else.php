<?php

echo "<h1>Percabangan `if-elseif-else`</h1>";
echo "<p>Digunakan untuk memeriksa beberapa kondisi secara berurutan.</p>";

$nilai = 85;

echo "Nilai Anda: $nilai <br>";
echo "Grade: ";

if ($nilai >= 90) {
    echo "A (Sangat Baik)";
} elseif ($nilai >= 80) {
    echo "B (Baik)";
} elseif ($nilai >= 70) {
    echo "C (Cukup)";
} elseif ($nilai >= 60) {
    echo "D (Kurang)";
} else {
    echo "E (Gagal)";
}

echo "<hr>";

$warna_lampu = "kuning";
echo "Warna lampu lalu lintas: $warna_lampu <br>";

if ($warna_lampu == "merah") {
    echo "Harap berhenti!";
} elseif ($warna_lampu == "kuning") {
    echo "Harap berhati-hati!";
} elseif ($warna_lampu == "hijau") {
    echo "Silakan jalan!";
} else {
    echo "Warna lampu tidak dikenal.";
}

?>