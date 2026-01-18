<?php

echo "<h1>Percabangan `switch`</h1>";
echo "<p>Alternatif dari `if-elseif-else` yang lebih cocok untuk memeriksa satu variabel terhadap banyak nilai.</p>";

$hari = "Selasa";
echo "Hari ini hari: $hari <br>";
echo "Aktivitas: ";

switch ($hari) {
    case "Senin":
        echo "Rapat mingguan.";
        break;
    case "Selasa":
    case "Rabu":
    case "Kamis":
        echo "Kerja di kantor.";
        break;
    case "Jumat":
        echo "Presentasi proyek.";
        break;
    case "Sabtu":
    case "Minggu":
        echo "Libur akhir pekan.";
        break;
    default:
        echo "Nama hari tidak valid.";
        break;
}

?>