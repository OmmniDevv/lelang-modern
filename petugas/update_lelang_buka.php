<?php
ob_start();
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    header("Location: aktivasi.php");
    exit;
}

$id_lelang   = (int)($_POST['id_lelang'] ?? 0);
$status      = 'dibuka';
$id_user     = 0;   // saat dibuka, pemenang belum ada
$harga_akhir = 0;   // saat dibuka, harga akhir belum ada

if ($id_lelang <= 0) {
    ob_end_clean();
    header("Location: aktivasi.php?info=gagal");
    exit;
}

mysqli_query($koneksi,
    "UPDATE tb_lelang
     SET status='$status', id_user='$id_user', harga_akhir='$harga_akhir'
     WHERE id_lelang='$id_lelang'"
);

ob_end_clean();
header("Location: aktivasi.php?info=update");
exit;