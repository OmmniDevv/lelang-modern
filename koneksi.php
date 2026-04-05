<?php
// Aktifkan error reporting untuk memudahkan debugging (nonaktifkan di produksi)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
error_reporting(0);

$koneksi = mysqli_connect("localhost", "root", "", "db_lelang");
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
