<?php
ob_start();
session_start();
include 'koneksi.php';

$username     = mysqli_real_escape_string($koneksi, $_POST['username']);
$password_raw = $_POST['password'];

// Ambil data user berdasarkan username saja dulu
$data = mysqli_query($koneksi, "SELECT * FROM tb_masyarakat WHERE username='$username'");
$row  = mysqli_fetch_assoc($data);

$login_ok = false;
if ($row) {
    $stored = $row['password'];
    // Cek apakah password tersimpan sebagai password_hash (bcrypt, dimulai dengan $2y$)
    if (strpos($stored, '$2y$') === 0) {
        // Password baru hasil lupa_password / daftar baru
        if (password_verify($password_raw, $stored)) {
            $login_ok = true;
        }
    } else {
        // Password lama format md5
        if ($stored === md5($password_raw)) {
            $login_ok = true;
        }
    }
}

if ($login_ok) {
    $_SESSION['id_user']  = $row['id_user'];
    $_SESSION['username'] = $username;
    $_SESSION['status']   = "login";
    setcookie('lelang', $username, time() + (86400 * 30), "/");
    ob_end_clean();
    header("Location: masyarakat/index.php");
} else {
    ob_end_clean();
    header("Location: login_masyarakat.php?info=gagal");
}
exit;
