<?php
ob_start();
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$login = mysqli_query($koneksi, "SELECT * FROM tb_petugas WHERE username='$username' AND password='$password'");
$cek   = mysqli_num_rows($login);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($login);

    // BUG FIX: $id_petugas tidak pernah didefinisikan - ambil dari $data
    $_SESSION['id_petugas'] = $data['id_petugas'];
    $_SESSION['username']   = $username;
    $_SESSION['id_level']   = $data['id_level'];

    ob_end_clean();
    if ($data['id_level'] == "1") {
        header("Location: administrator/index.php");
    } else {
        header("Location: petugas/index.php");
    }
} else {
    ob_end_clean();
    header("Location: login.php?info=gagal");
}
exit;
