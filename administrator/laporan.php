<?php
include '../layouts/header.php';
include '../layouts/navbar_admin_petugas.php';
?>

<div class="page-header fade-up">
  <div>
    <h1 class="page-title">Laporan Hasil Lelang</h1>
    <p class="page-sub">Rekap seluruh hasil lelang yang telah selesai dijalankan.</p>
  </div>
  <a href="../petugas/print.php" target="_blank" class="btn-m btn-primary-m">
    <i class="fas fa-print"></i> Cetak Laporan
  </a>
</div>

<?php
include "../koneksi.php";
$total_selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_lelang WHERE status='ditutup'"));
$total_aktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_lelang WHERE status='dibuka'"));
$total_penawaran = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM history_lelang"));
$total_nilai = mysqli_fetch_array(mysqli_query($koneksi, "SELECT SUM(harga_akhir) as total FROM tb_lelang WHERE status='ditutup'"));
?>

<div class="stat-grid fade-up delay-1">
  <div class="stat-card">
    <div class="stat-card-ico">✅</div>
    <div class="stat-card-n"><?= $total_selesai ?></div>
    <div class="stat-card-l">Lelang Selesai</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">⚡</div>
    <div class="stat-card-n"><?= $total_aktif ?></div>
    <div class="stat-card-l">Lelang Aktif</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">💰</div>
    <div class="stat-card-n"><?= $total_penawaran ?></div>
    <div class="stat-card-l">Total Penawaran</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">🏆</div>
    <div class="stat-card-n" style="font-size:1.3rem">Rp <?= number_format($total_nilai['total'] ?? 0, 0, ',', '.') ?></div>
    <div class="stat-card-l">Nilai Transaksi</div>
  </div>
</div>

<div class="card-m fade-up delay-2">
  <div class="card-m-header">
    <div class="card-m-title"><span>📊</span> Data Hasil Lelang</div>
  </div>
  <div style="overflow-x:auto">
    <table class="table-m">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Barang</th>
          <th>Tanggal Lelang</th>
          <th>Pemenang</th>
          <th>Harga Awal</th>
          <th>Harga Akhir</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        include "../koneksi.php";
        $tb_lelang = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_petugas ON tb_lelang.id_petugas=tb_petugas.id_petugas ORDER BY tb_lelang.id_lelang DESC");
        if (mysqli_num_rows($tb_lelang) == 0): ?>
          <tr><td colspan="7" style="text-align:center;padding:3rem;color:var(--ink-m)">Belum ada data lelang.</td></tr>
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
            <td><strong style="color:var(--ink)"><?= htmlspecialchars($d['nama_barang']) ?></strong></td>
            <td style="color:var(--ink-m)"><?= $d['tgl_lelang'] ?? '—' ?></td>
            <td>
              <?php if ($d['status'] == 'dibuka'): ?>
                <span style="color:var(--ink-l);font-size:.8rem">Masih berlangsung</span>
              <?php elseif ($pemenang): ?>
                <span style="font-size:.82rem;font-weight:500">🏆 <?= htmlspecialchars($pemenang) ?></span>
              <?php else: ?>
                <span style="color:var(--ink-l);font-size:.8rem">Tidak ada pemenang</span>
              <?php endif; ?>
            </td>
            <td style="color:var(--ink-m)">Rp <?= number_format($d['harga_awal']) ?></td>
            <td style="font-weight:600;color:var(--success)">
              <?= ($d['status'] == 'ditutup' && $d_ht) ? 'Rp ' . number_format($d_ht) : '<span style="color:var(--ink-l)">—</span>' ?>
            </td>
            <td>
              <?php if ($d['status'] == ''): ?>
                <span class="badge-m badge-pending">Belum Aktif</span>
              <?php elseif ($d['status'] == 'dibuka'): ?>
                <span class="badge-m badge-open"><i class="fas fa-circle" style="font-size:.45rem"></i> Dibuka</span>
              <?php else: ?>
                <span class="badge-m badge-closed">Selesai</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../layouts/footer.php'; ?>
