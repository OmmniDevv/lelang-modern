<?php
ob_start();
include '../koneksi.php';
$id_history = $_GET['id_history'];
mysqli_query($koneksi, "DELETE FROM history_lelang WHERE id_history='$id_history'");
ob_end_clean();
header("Location: penawaran.php?info=hapus");
exit;
