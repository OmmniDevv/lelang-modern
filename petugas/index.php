<?php
include '../layouts/header.php';
include '../layouts/navbar_admin_petugas.php';
$isAdmin = ($_SESSION['id_level'] == "1");
$roleLabel = $isAdmin ? 'Admin' : 'Petugas';
?>

<div class="page-header fade-up">
  <div>
    <h1 class="page-title">Dasbor <?= $roleLabel ?></h1>
    <p class="page-sub">Selamat datang, <?php echo htmlspecialchars($_SESSION['username'] ?? $roleLabel); ?>. Pantau dan kelola seluruh aktivitas lelang dari sini.</p>
  </div>
  <a href="<?= $isAdmin ? 'barang.php' : 'aktivasi.php' ?>" class="btn-m btn-primary-m">
    <i class="fas fa-<?= $isAdmin ? 'plus' : 'play-circle' ?>"></i>
    <?= $isAdmin ? 'Tambah Barang' : 'Aktivasi Lelang' ?>
  </a>
</div>

<!-- STATS -->
<?php
include '../koneksi.php';
$total_barang = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_barang"));
$total_lelang_aktif = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_lelang WHERE status='dibuka'"));
$total_penawaran = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM history_lelang"));
$total_masyarakat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tb_masyarakat"));
?>
<div class="stat-grid fade-up delay-1">
  <div class="stat-card">
    <div class="stat-card-ico">📦</div>
    <div class="stat-card-n"><?= $total_barang ?></div>
    <div class="stat-card-l">Total Barang</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">⚡</div>
    <div class="stat-card-n"><?= $total_lelang_aktif ?></div>
    <div class="stat-card-l">Lelang Aktif</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">💰</div>
    <div class="stat-card-n"><?= $total_penawaran ?></div>
    <div class="stat-card-l">Total Penawaran</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">👥</div>
    <div class="stat-card-n"><?= $total_masyarakat ?></div>
    <div class="stat-card-l">Peserta Terdaftar</div>
  </div>
</div>

<!-- QUICK ACTIONS -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:1.75rem" class="fade-up delay-2">
  <a href="barang.php" style="text-decoration:none">
    <div class="card-m" style="padding:1.5rem;display:flex;align-items:center;gap:.9rem;transition:transform .22s" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'">
      <div style="width:44px;height:44px;border-radius:10px;background:var(--gold-p);border:1px solid var(--gold-ln);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0">📦</div>
      <div><div style="font-size:.9rem;font-weight:600;color:var(--ink)">Pendataan Barang</div><div style="font-size:.75rem;color:var(--ink-m)">Tambah & kelola barang</div></div>
    </div>
  </a>
  <a href="<?= $isAdmin ? 'petugas.php' : 'aktivasi.php' ?>" style="text-decoration:none">
    <div class="card-m" style="padding:1.5rem;display:flex;align-items:center;gap:.9rem;transition:transform .22s" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'">
      <div style="width:44px;height:44px;border-radius:10px;background:var(--gold-p);border:1px solid var(--gold-ln);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0"><?= $isAdmin ? '👥' : '⚡' ?></div>
      <div><div style="font-size:.9rem;font-weight:600;color:var(--ink)"><?= $isAdmin ? 'Data Petugas' : 'Aktivasi Lelang' ?></div><div style="font-size:.75rem;color:var(--ink-m)"><?= $isAdmin ? 'Kelola akun petugas' : 'Buka & tutup lelang' ?></div></div>
    </div>
  </a>
  <a href="laporan.php" style="text-decoration:none">
    <div class="card-m" style="padding:1.5rem;display:flex;align-items:center;gap:.9rem;transition:transform .22s" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'">
      <div style="width:44px;height:44px;border-radius:10px;background:var(--gold-p);border:1px solid var(--gold-ln);display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0">📊</div>
      <div><div style="font-size:.9rem;font-weight:600;color:var(--ink)">Laporan</div><div style="font-size:.75rem;color:var(--ink-m)">Lihat hasil lelang</div></div>
    </div>
  </a>
</div>

<!-- RECENT AUCTIONS TABLE -->
<div class="card-m fade-up delay-3">
  <div class="card-m-header">
    <div class="card-m-title"><span>📋</span> Daftar Lelang Terbaru</div>
    <a href="aktivasi.php" class="btn-m btn-outline-m btn-sm-m">Kelola Semua →</a>
  </div>
  <div style="overflow-x:auto">
    <table class="table-m">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Barang</th>
          <th>Harga Awal</th>
          <th>Harga Akhir</th>
          <th>Status</th>
          <th>Dibuka Oleh</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $result = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_petugas ON tb_lelang.id_petugas=tb_petugas.id_petugas ORDER BY tb_lelang.id_lelang DESC LIMIT 8");
        if (mysqli_num_rows($result) == 0): ?>
          <tr><td colspan="6" style="text-align:center;padding:2.5rem;color:var(--ink-m)"><i class="fas fa-inbox" style="font-size:1.5rem;opacity:.3;display:block;margin-bottom:.5rem"></i>Belum ada data lelang</td></tr>
        <?php else:
          while ($row = mysqli_fetch_array($result)): ?>
          <tr>
            <td style="color:var(--ink-l);font-size:.8rem"><?= $no++ ?></td>
            <td><strong style="color:var(--ink)"><?= htmlspecialchars($row['nama_barang']) ?></strong></td>
            <td>Rp <?= number_format($row['harga_awal']) ?></td>
            <td><?= $row['harga_akhir'] ? 'Rp ' . number_format($row['harga_akhir']) : '<span style="color:var(--ink-l)">—</span>' ?></td>
            <td>
              <?php if ($row['status'] == 'dibuka'): ?>
                <span class="badge-m badge-open"><i class="fas fa-circle" style="font-size:.5rem"></i> Dibuka</span>
              <?php else: ?>
                <span class="badge-m badge-closed">Ditutup</span>
              <?php endif; ?>
            </td>
            <td style="font-size:.82rem;color:var(--ink-m)"><?= htmlspecialchars($row['nama_petugas'] ?? $row['username'] ?? '—') ?></td>
          </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include '../layouts/footer.php'; ?>
