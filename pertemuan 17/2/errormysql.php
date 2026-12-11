<?php
$koneksi = mysqli_connect("localhost", "root", "");
mysqli_select_db($koneksi, "lat_dbase");

$query = "SELECT * FROM mahasiswa";
$hasil = mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));
echo "Koneksi dan query berhasil!";
?>