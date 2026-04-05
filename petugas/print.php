<?php
session_start();
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan Lelang — Cetak</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'DM Sans',sans-serif;background:#fff;color:#1C1A15;padding:2.5rem;font-size:13px}
    .print-header{border-bottom:3px solid #B8860B;padding-bottom:1.5rem;margin-bottom:2rem;display:flex;justify-content:space-between;align-items:flex-start}
    .print-logo{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:700;color:#1C1A15}
    .print-logo span{color:#B8860B}
    .print-meta{text-align:right;font-size:.78rem;color:#7A7260}
    h2{font-family:'Playfair Display',serif;font-size:1.2rem;margin-bottom:1rem;color:#1C1A15}
    table{width:100%;border-collapse:collapse;margin-top:.75rem}
    thead tr{background:#FDF8EE;border-bottom:2px solid #B8860B}
    th{padding:.65rem .85rem;font-size:.72rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:#7A7260;text-align:left}
    td{padding:.65rem .85rem;border-bottom:1px solid rgba(184,134,11,.12);font-size:.85rem;color:#3A3527;vertical-align:top}
    .badge{display:inline-block;padding:.15rem .5rem;border-radius:100px;font-size:.68rem;font-weight:600}
    .badge-open{background:#EDFAF3;color:#1D6A47}
    .badge-closed{background:#FEF0EE;color:#C0392B}
    .print-footer{margin-top:2rem;padding-top:1rem;border-top:1px solid rgba(184,134,11,.2);font-size:.72rem;color:#B5AFA3;display:flex;justify-content:space-between}
    @media print{body{padding:1rem}@page{margin:1.5cm}}
  </style>
</head>
<body>
  <div class="print-header">
    <div>
      <div class="print-logo">Pelelangan<span>Daring</span></div>
      <div style="font-size:.78rem;color:#7A7260;margin-top:.3rem">Laporan Hasil Lelang Resmi</div>
    </div>
    <div class="print-meta">
      <div>Dicetak: <?= date('d F Y, H:i') ?></div>
      <div>Petugas: <?= htmlspecialchars($_SESSION['username'] ?? '-') ?></div>
    </div>
  </div>

  <h2>Rekap Hasil Lelang Daring</h2>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Barang</th>
        <th>Tgl Lelang</th>
        <th>Harga Awal</th>
        <th>Harga Akhir</th>
        <th>Pemenang</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $result = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_petugas ON tb_lelang.id_petugas=tb_petugas.id_petugas ORDER BY tb_lelang.id_lelang ASC");
      while ($d = mysqli_fetch_array($result)):
        $hq = mysqli_fetch_array(mysqli_query($koneksi, "SELECT MAX(penawaran_harga) as ph FROM history_lelang WHERE id_lelang='{$d['id_lelang']}'"));
        $d_ht = $hq['ph'];
        $pemenang = null;
        if ($d_ht) {
          $pw = mysqli_fetch_array(mysqli_query($koneksi, "SELECT tb_masyarakat.nama_lengkap FROM history_lelang JOIN tb_masyarakat ON history_lelang.id_user=tb_masyarakat.id_user WHERE penawaran_harga='$d_ht' AND history_lelang.id_lelang='{$d['id_lelang']}' LIMIT 1"));
          $pemenang = $pw['nama_lengkap'] ?? null;
        }
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><strong><?= htmlspecialchars($d['nama_barang']) ?></strong></td>
        <td><?= $d['tgl_lelang'] ?? '—' ?></td>
        <td>Rp <?= number_format($d['harga_awal']) ?></td>
        <td><strong style="color:#1D6A47"><?= $d_ht ? 'Rp '.number_format($d_ht) : '—' ?></strong></td>
        <td><?= $pemenang ? htmlspecialchars($pemenang) : ($d['status']=='dibuka' ? 'Berlangsung' : 'Tidak ada') ?></td>
        <td><?php if ($d['status']=='dibuka'): ?><span class="badge badge-open">Dibuka</span><?php elseif ($d['status']=='ditutup'): ?><span class="badge badge-closed">Selesai</span><?php else: ?><span>—</span><?php endif; ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <div class="print-footer">
    <span>&copy; <?= date('Y') ?> Pelelangan Daring &mdash; Dokumen Resmi</span>
    <span>Halaman 1 / 1</span>
  </div>

  <script>window.print();</script>
</body>
</html>
