<?php
// ============================================================
// simpan_barang.php - Simpan barang baru ke database
// Fix: PHP 8.4 compatible, auto-create tb_gambar_barang
// ============================================================
ob_start();
include '../koneksi.php';

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    header("Location: barang.php");
    exit;
}

// Validasi input wajib
if (empty($_POST['nama_barang']) || empty($_POST['tgl']) || empty($_POST['harga_awal'])) {
    ob_end_clean();
    header("Location: barang.php?info=gagal");
    exit;
}

$nama_barang      = mysqli_real_escape_string($koneksi, trim($_POST['nama_barang']));
$tgl              = mysqli_real_escape_string($koneksi, trim($_POST['tgl']));
$harga_awal       = (int)$_POST['harga_awal'];
$deskripsi_barang = mysqli_real_escape_string($koneksi, trim($_POST['deskripsi_barang'] ?? ''));

// Insert ke tb_barang
$insert = mysqli_query($koneksi,
    "INSERT INTO tb_barang (nama_barang, tgl, harga_awal, deskripsi_barang)
     VALUES ('$nama_barang','$tgl','$harga_awal','$deskripsi_barang')"
);

if (!$insert) {
    ob_end_clean();
    header("Location: barang.php?info=gagal");
    exit;
}

$id_barang = (int)mysqli_insert_id($koneksi);

// ---- Auto-create tb_gambar_barang jika belum ada ----
mysqli_query($koneksi, "
    CREATE TABLE IF NOT EXISTS `tb_gambar_barang` (
        `id_gambar` int(11) NOT NULL AUTO_INCREMENT,
        `id_barang`  int(11) NOT NULL,
        `nama_file`  varchar(255) NOT NULL,
        `urutan`     tinyint(1) NOT NULL DEFAULT 1,
        PRIMARY KEY (`id_gambar`),
        KEY `id_barang` (`id_barang`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// ---- Upload gambar (max 3) ----
$upload_dir    = '../uploads/barang/';
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];

if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

for ($i = 1; $i <= 3; $i++) {
    $field = 'gambar_' . $i;

    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        continue;
    }

    $file  = $_FILES[$field];
    $ftype = mime_content_type($file['tmp_name']);

    if (!in_array($ftype, $allowed_types, true)) continue;
    if ($file['size'] > 5 * 1024 * 1024) continue;

    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'barang_' . $id_barang . '_' . $i . '_' . time() . '.' . $ext;

    if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
        $fn_esc = mysqli_real_escape_string($koneksi, $filename);
        mysqli_query($koneksi,
            "INSERT INTO tb_gambar_barang (id_barang, nama_file, urutan)
             VALUES ('$id_barang','$fn_esc','$i')"
        );
    }
}

ob_end_clean();
header("Location: barang.php?info=simpan");
exit;
