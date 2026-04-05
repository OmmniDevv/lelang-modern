<?php
ob_start();
include '../koneksi.php';

// Validasi input wajib
if (empty($_POST['nama_barang']) || empty($_POST['tgl']) || empty($_POST['harga_awal'])) {
    ob_end_clean();
    header("Location: barang.php?info=gagal");
    exit;
}

$nama_barang      = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
$tgl              = mysqli_real_escape_string($koneksi, $_POST['tgl']);
$harga_awal       = (int)$_POST['harga_awal'];
$deskripsi_barang = mysqli_real_escape_string($koneksi, $_POST['deskripsi_barang']);

$insert = mysqli_query($koneksi, "INSERT INTO tb_barang (nama_barang, tgl, harga_awal, deskripsi_barang) VALUES ('$nama_barang','$tgl','$harga_awal','$deskripsi_barang')");

if (!$insert) {
    ob_end_clean();
    header("Location: barang.php?info=gagal");
    exit;
}

$id_barang = mysqli_insert_id($koneksi);

// Upload gambar max 3 (hanya jika tabel tb_gambar_barang ada)
$tbl_check = mysqli_query($koneksi, "SHOW TABLES LIKE 'tb_gambar_barang'");
if (mysqli_num_rows($tbl_check) > 0) {
    $upload_dir = '../uploads/barang/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
    $allowed_types = ['image/jpeg','image/jpg','image/png','image/webp','image/gif'];
    $urutan = 1;
    for ($i = 1; $i <= 3; $i++) {
        $field = 'gambar_' . $i;
        if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK && $urutan <= 3) {
            $file  = $_FILES[$field];
            $ftype = mime_content_type($file['tmp_name']);
            if (!in_array($ftype, $allowed_types)) continue;
            if ($file['size'] > 5 * 1024 * 1024) continue;
            $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $filename = 'barang_' . $id_barang . '_' . $urutan . '_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
                $fn_esc = mysqli_real_escape_string($koneksi, $filename);
                mysqli_query($koneksi, "INSERT INTO tb_gambar_barang (id_barang, nama_file, urutan) VALUES ('$id_barang','$fn_esc','$urutan')");
                $urutan++;
            }
        }
    }
}

ob_end_clean();
header("Location: barang.php?info=simpan");
exit;
