<?php
ob_start();
include '../koneksi.php';
$id_barang       = $_POST['id_barang'];
$id_user         = $_POST['id_user'];
$id_lelang       = $_POST['id_lelang'];
$penawaran_harga = $_POST['penawaran_harga'];
mysqli_query($koneksi, "INSERT INTO history_lelang (id_lelang, id_barang, id_user, penawaran_harga) VALUES ('$id_lelang','$id_barang','$id_user','$penawaran_harga')");
ob_end_clean();
header("Location: penawaran.php?info=simpan");
exit;
