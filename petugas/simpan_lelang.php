<?php
ob_start();
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    header("Location: aktivasi.php");
    exit;
}

$id_barang  = (int)($_POST['id_barang']  ?? 0);
$id_petugas = (int)($_POST['id_petugas'] ?? 0);
$tgl_lelang = date('Y-m-d');

if ($id_barang <= 0 || $id_petugas <= 0) {
    ob_end_clean();
    header("Location: aktivasi.php?info=gagal");
    exit;
}

mysqli_query($koneksi,
    "INSERT INTO tb_lelang (id_barang, tgl_lelang, harga_akhir, id_user, id_petugas, status)
     VALUES ('$id_barang','$tgl_lelang','0','0','$id_petugas','dibuka')"
);

ob_end_clean();
header("Location: aktivasi.php?info=simpan");
exit;