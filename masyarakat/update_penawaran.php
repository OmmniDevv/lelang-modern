<?php
ob_start();
include '../koneksi.php';
$id_history      = $_POST['id_history'];
$penawaran_harga = $_POST['penawaran_harga'];
mysqli_query($koneksi, "UPDATE history_lelang SET penawaran_harga='$penawaran_harga' WHERE id_history='$id_history'");
ob_end_clean();
header("Location: penawaran.php?info=update");
exit;
