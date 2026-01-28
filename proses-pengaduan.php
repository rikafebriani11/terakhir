<?php

$NIS = $_POST['NIS'];
$kategori = $_POST['kategori'];
$Lokasi = $_POST['Lokasi'];
$keterangan = $_POST['keterangan'];

echo "NIS = $NIS";
echo "<br>";
echo "KATEGORI = $kategori";
echo "<br>";
echo "LOKASI = $Lokasi";
echo "<br>";
echo "KETERANGAN = $keterangan";

$koneksi = mysqli_connect ( "localhost", "root", "", "ujikom-12rpl2-rikaa");
 mysqli_query ($koneksi, "INSERT INTO `input-aspirasi`(`id_pelaporan`, `nis`, `id_kategori`, `lokasi`, `keterangan`, `status`, `feedback`) VALUES (NUll,'$NIS','02','$Lokasi','$keterangan','proses', NULL)");