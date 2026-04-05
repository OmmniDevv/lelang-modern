<?php
ob_start();
session_start();
include 'koneksi.php';

$nama_lengkap = $_POST['nama_lengkap'];
$username     = $_POST['username'];
$password     = md5($_POST['password']);
$telp         = $_POST['telp'];

// Validasi nomor telepon - jangan echo, simpan ke session sebagai pesan error
if (!preg_match('/^(?:\+62|08)[1-9][0-9]{7,11}$/', $telp)) {
    ob_end_clean();
    header("Location: daftar_masyarakat.php?info=telp_invalid");
    exit;
}

// Cek username sudah dipakai
$cek = mysqli_query($koneksi, "SELECT id_user FROM tb_masyarakat WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    ob_end_clean();
    header("Location: daftar_masyarakat.php?info=username_exists");
    exit;
}

// Insert dengan nama kolom (AUTO_INCREMENT tidak diisi)
$sql = "INSERT INTO tb_masyarakat (nama_lengkap, username, password, telp)
        VALUES ('$nama_lengkap', '$username', '$password', '$telp')";
mysqli_query($koneksi, $sql);

ob_end_clean();
header("Location: login_masyarakat.php?info=daftar");
exit;
