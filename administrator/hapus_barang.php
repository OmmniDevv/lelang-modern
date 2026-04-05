<?php
ob_start();
include '../koneksi.php';
$id_barang = $_GET['id_barang'];
mysqli_query($koneksi, "DELETE FROM tb_barang WHERE id_barang='$id_barang'");
ob_end_clean();
header("Location: barang.php?info=hapus");
exit;
