<?php
// Admin dashboard - redirect to petugas index for simplicity
// Or include the same layout
include '../layouts/header.php';
include '../layouts/navbar_admin_petugas.php';
$isAdmin = ($_SESSION['id_level'] == "1");
?>
<div class="page-header fade-up">
  <div>
    <h1 class="page-title">Dasbor Admin</h1>
    <p class="page-sub">Selamat datang, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>. Panel administrasi pusat.</p>
  </div>
  <a href="barang.php" class="btn-m btn-primary-m">
    <i class="fas fa-plus"></i> Tambah Barang
  </a>
</div>

<?php
include '../koneksi.php';
$total_barang = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_barang"));
$total_lelang_aktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_lelang WHERE status='dibuka'"));
$total_penawaran = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM history_lelang"));
$total_masyarakat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_masyarakat"));
?>

<div class="stat-grid fade-up delay-1">
  <div class="stat-card"><div class="stat-card-ico">📦</div><div class="stat-card-n"><?= $total_barang ?></div><div class="stat-card-l">Total Barang</div></div>
  <div class="stat-card"><div class="stat-card-ico">⚡</div><div class="stat-card-n"><?= $total_lelang_aktif ?></div><div class="stat-card-l">Lelang Aktif</div></div>
  <div class="stat-card"><div class="stat-card-ico">💰</div><div class="stat-card-n"><?= $total_penawaran ?></div><div class="stat-card-l">Total Penawaran</div></div>
  <div class="stat-card"><div class="stat-card-ico">👥</div><div class="stat-card-n"><?= $total_masyarakat ?></div><div class="stat-card-l">Peserta Terdaftar</div></div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.75rem" class="fade-up delay-2">
  <a href="barang.php" style="text-decoration:none"><div class="card-m" style="padding:1.5rem;display:flex;align-items:center;gap:.9rem;transition:transform .22s" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'"><div style="width:44px;height:44px;border-radius:10px;background:var(--gold-p);border:1px solid var(--gold-ln);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0">📦</div><div><div style="font-size:.9rem;font-weight:600;color:var(--ink)">Pendataan Barang</div><div style="font-size:.75rem;color:var(--ink-m)">Tambah & kelola barang</div></div></div></a>
  <a href="petugas.php" style="text-decoration:none"><div class="card-m" style="padding:1.5rem;display:flex;align-items:center;gap:.9rem;transition:transform .22s" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'"><div style="width:44px;height:44px;border-radius:10px;background:var(--gold-p);border:1px solid var(--gold-ln);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0">👥</div><div><div style="font-size:.9rem;font-weight:600;color:var(--ink)">Data Petugas</div><div style="font-size:.75rem;color:var(--ink-m)">Kelola akun petugas</div></div></div></a>
  <a href="laporan.php" style="text-decoration:none"><div class="card-m" style="padding:1.5rem;display:flex;align-items:center;gap:.9rem;transition:transform .22s" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'"><div style="width:44px;height:44px;border-radius:10px;background:var(--gold-p);border:1px solid var(--gold-ln);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0">📊</div><div><div style="font-size:.9rem;font-weight:600;color:var(--ink)">Laporan</div><div style="font-size:.75rem;color:var(--ink-m)">Hasil & statistik lelang</div></div></div></a>
</div>

<div class="card-m fade-up delay-3">
  <div class="card-m-header">
    <div class="card-m-title"><span>📋</span> Lelang Terbaru</div>
    <a href="laporan.php" class="btn-m btn-outline-m btn-sm-m">Lihat Semua →</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table-m">
      <thead><tr><th>#</th><th>Barang</th><th>Harga Awal</th><th>Harga Akhir</th><th>Status</th></tr></thead>
      <tbody>
        <?php
        $no = 1;
        $res = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang ORDER BY tb_lelang.id_lelang DESC LIMIT 8");
        while ($r = mysqli_fetch_array($res)): ?>
        <tr>
          <td style="color:var(--ink-l)"><?= $no++ ?></td>
          <td><strong><?= htmlspecialchars($r['nama_barang']) ?></strong></td>
          <td>Rp <?= number_format($r['harga_awal']) ?></td>
          <td><?= $r['harga_akhir'] ? 'Rp '.number_format($r['harga_akhir']) : '<span style="color:var(--ink-l)">—</span>' ?></td>
          <td><?php if ($r['status']=='dibuka'): ?><span class="badge-m badge-open">Dibuka</span><?php elseif ($r['status']=='ditutup'): ?><span class="badge-m badge-closed">Selesai</span><?php else: ?><span class="badge-m badge-pending">Belum Aktif</span><?php endif; ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../layouts/footer.php'; ?>
