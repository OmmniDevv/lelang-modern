<?php
ob_start();
include '../koneksi.php';
$id_barang        = (int)$_POST['id_barang'];
$nama_barang      = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
$tgl              = mysqli_real_escape_string($koneksi, $_POST['tgl']);
$harga_awal       = (int)$_POST['harga_awal'];
$deskripsi_barang = mysqli_real_escape_string($koneksi, $_POST['deskripsi_barang']);

mysqli_query($koneksi, "UPDATE tb_barang SET nama_barang='$nama_barang',tgl='$tgl',harga_awal='$harga_awal',deskripsi_barang='$deskripsi_barang' WHERE id_barang='$id_barang'");

$upload_dir = '../uploads/barang/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
$allowed_types = ['image/jpeg','image/jpg','image/png','image/webp','image/gif'];

for ($i = 1; $i <= 3; $i++) {
  $field = 'gambar_' . $i;
  if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
    // Cek hapus
    if (!empty($_POST['hapus_gambar_' . $i])) {
      $slot_res = mysqli_query($koneksi, "SELECT id_gambar, nama_file FROM tb_gambar_barang WHERE id_barang='$id_barang' AND urutan='$i'");
      if ($row = mysqli_fetch_assoc($slot_res)) {
        @unlink($upload_dir . $row['nama_file']);
        mysqli_query($koneksi, "DELETE FROM tb_gambar_barang WHERE id_gambar='{$row['id_gambar']}'");
      }
    }
    continue;
  }
  $file  = $_FILES[$field];
  $ftype = mime_content_type($file['tmp_name']);
  if (!in_array($ftype, $allowed_types)) continue;
  if ($file['size'] > 5 * 1024 * 1024) continue;
  $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $filename = 'barang_' . $id_barang . '_' . $i . '_' . time() . '.' . $ext;
  $slot_res = mysqli_query($koneksi, "SELECT id_gambar, nama_file FROM tb_gambar_barang WHERE id_barang='$id_barang' AND urutan='$i'");
  if (mysqli_num_rows($slot_res) > 0) {
    $old = mysqli_fetch_assoc($slot_res);
    @unlink($upload_dir . $old['nama_file']);
    if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
      $fn_esc = mysqli_real_escape_string($koneksi, $filename);
      mysqli_query($koneksi, "UPDATE tb_gambar_barang SET nama_file='$fn_esc' WHERE id_barang='$id_barang' AND urutan='$i'");
    }
  } else {
    if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
      $fn_esc = mysqli_real_escape_string($koneksi, $filename);
      mysqli_query($koneksi, "INSERT INTO tb_gambar_barang (id_barang, nama_file, urutan) VALUES ('$id_barang','$fn_esc','$i')");
    }
  }
}
ob_end_clean();
header("Location: barang.php?info=update");
exit;
