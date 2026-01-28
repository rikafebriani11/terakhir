<?php

$koneksi = mysqli_connect ( "localhost", "root", "", "ujikom-12rpl2-rikaa");
 mysqli_query ($koneksi, "INSERT INTO `input-aspirasi`(`id_pelaporan`, `nis`, `id_kategori`, `lokasi`, `keterangan`, `status`, `feedback`) VALUES (NUll,'1123','2','13 Rpl 3','ccc','proses', NULL)");

//  mysqli_query ($koneksi,"DELETE FROM `input-aspirasi` WHERE 1");
?>