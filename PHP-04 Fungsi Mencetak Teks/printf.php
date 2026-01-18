<?php

echo "<h1>Fungsi `printf`</h1>";
echo "<p>`printf` digunakan untuk mencetak string yang terformat.</p>";

$nama_barang = "Buku";
$jumlah = 5;
$harga_satuan = 25000;
$total_harga = $jumlah * $harga_satuan;

printf("Nama barang: %s <br>", $nama_barang);

printf("Jumlah: %d buah<br>", $jumlah);

printf("Harga satuan: Rp %.2f <br>", $harga_satuan);

printf("Anda membeli %d %s dengan total harga Rp %.2f", $jumlah, $nama_barang, $total_harga);

?>