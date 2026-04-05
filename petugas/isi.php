<?php
include "../koneksi.php";
$tb_lelang = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_petugas ON tb_lelang.id_petugas=tb_petugas.id_petugas WHERE tb_lelang.status='dibuka'");
?>
<div style="overflow-x:auto">
<table class="table-m">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama Barang</th>
      <th>Penawar Tertinggi</th>
      <th>Penawaran Tertinggi</th>
      <th>Harga Awal</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1;
    if (mysqli_num_rows($tb_lelang) == 0): ?>
      <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--ink-m)">Tidak ada lelang aktif saat ini.</td></tr>
    <?php else:
      while ($d = mysqli_fetch_array($tb_lelang)):
        include "../koneksi.php";
        $hq = mysqli_fetch_array(mysqli_query($koneksi, "SELECT MAX(penawaran_harga) as ph FROM history_lelang WHERE id_lelang='{$d['id_lelang']}'"));
        $d_ht = $hq['ph'];
        $pemenang = null;
        if ($d_ht) {
          $pw = mysqli_fetch_array(mysqli_query($koneksi, "SELECT tb_masyarakat.nama_lengkap FROM history_lelang JOIN tb_masyarakat ON history_lelang.id_user=tb_masyarakat.id_user WHERE penawaran_harga='$d_ht' AND history_lelang.id_lelang='{$d['id_lelang']}' LIMIT 1"));
          $pemenang = $pw['nama_lengkap'] ?? null;
        }
    ?>
      <tr>
        <td style="color:var(--ink-l)"><?= $no++ ?></td>
        <td><strong><?= htmlspecialchars($d['nama_barang']) ?></strong></td>
        <td><?= $pemenang ? htmlspecialchars($pemenang) : '<span style="color:var(--ink-l);font-size:.8rem">Belum ada penawaran</span>' ?></td>
        <td style="font-weight:700;color:var(--success)"><?= $d_ht ? 'Rp ' . number_format($d_ht) : '<span style="color:var(--ink-l)">—</span>' ?></td>
        <td style="color:var(--ink-m)">Rp <?= number_format($d['harga_awal']) ?></td>
      </tr>
    <?php endwhile; endif; ?>
  </tbody>
</table>
</div>
