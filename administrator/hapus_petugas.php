<?php
ob_start();
include '../koneksi.php';
$id_petugas = $_GET['id_petugas'];
mysqli_query($koneksi, "DELETE FROM tb_petugas WHERE id_petugas='$id_petugas'");
ob_end_clean();
header("Location: petugas.php?info=hapus");
exit;
