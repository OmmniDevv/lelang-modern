<?php
ob_start();
include '../koneksi.php';
$nama_petugas = $_POST['nama_petugas'];
$username     = $_POST['username'];
$password     = $_POST['password'];
$id_level     = $_POST['id_level'];
mysqli_query($koneksi, "INSERT INTO tb_petugas (nama_petugas, username, password, id_level) VALUES ('$nama_petugas','$username','$password','$id_level')");
ob_end_clean();
header("Location: petugas.php?info=simpan");
exit;
