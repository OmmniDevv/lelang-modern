<?php
include '../layouts/header.php';
include '../layouts/navbar_masyarakat.php';

include '../koneksi.php';

// Ambil data lelang aktif + gambar
$sql = "SELECT tl.id_lelang, tl.tgl_lelang, tl.id_barang, tb.nama_barang, tb.harga_awal, tb.deskripsi_barang,
               (SELECT MAX(penawaran_harga) FROM history_lelang WHERE id_lelang = tl.id_lelang) AS penawaran_tertinggi,
               (SELECT COUNT(*) FROM history_lelang WHERE id_lelang = tl.id_lelang) AS jumlah_penawar
        FROM tb_lelang tl
        JOIN tb_barang tb ON tl.id_barang = tb.id_barang
        WHERE tl.status = 'dibuka'
        ORDER BY tl.id_lelang DESC
        LIMIT 5";
$result = mysqli_query($koneksi, $sql);
$rows = [];
if ($result) {
  while ($r = mysqli_fetch_assoc($result)) {
    // Ambil foto utama barang
    $gq = mysqli_query($koneksi, "SELECT nama_file FROM tb_gambar_barang WHERE id_barang='{$r['id_barang']}' ORDER BY urutan ASC LIMIT 1");
    $r['foto'] = ($gq && $g = mysqli_fetch_assoc($gq)) ? $g['nama_file'] : null;
    $rows[] = $r;
  }
}

// Hitung penawaran user
$username = $_SESSION['username'] ?? '';
$us = mysqli_real_escape_string($koneksi, $username);
$count_res = mysqli_query($koneksi, "SELECT COUNT(*) as c FROM history_lelang hl JOIN tb_masyarakat tm ON hl.id_user=tm.id_user WHERE tm.username='$us'");
$count_row = $count_res ? mysqli_fetch_assoc($count_res) : null;
$jumlah_penawaran = $count_row ? $count_row['c'] : 0;
$jumlah_aktif = count($rows);
?>

<div class="page-header fade-up">
  <div>
    <h1 class="page-title">Selamat Datang, <?= htmlspecialchars($_SESSION['username'] ?? 'Peserta') ?>! 👋</h1>
    <p class="page-sub">Anda sudah login sebagai peserta lelang. Mulai ajukan penawaran sekarang.</p>
  </div>
</div>

<!-- STAT CARDS -->
<div class="stat-grid fade-up delay-1">
  <div class="stat-card">
    <div class="stat-card-ico">🏆</div>
    <div class="stat-card-n"><?= $jumlah_aktif ?></div>
    <div class="stat-card-l">Lelang Aktif</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">📋</div>
    <div class="stat-card-n"><?= $jumlah_penawaran ?></div>
    <div class="stat-card-l">Penawaran Saya</div>
  </div>
  <div class="stat-card">
    <div class="stat-card-ico">✅</div>
    <div class="stat-card-n">Aktif</div>
    <div class="stat-card-l">Status Akun</div>
  </div>
</div>

<!-- PANDUAN CEPAT -->
<div class="card-m fade-up delay-2" style="margin-bottom:1.5rem">
  <div class="card-m-header">
    <div class="card-m-title"><span>🎯</span> Panduan Cepat</div>
  </div>
  <div class="card-m-body">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem">
      <a href="penawaran.php" style="text-decoration:none">
        <div style="background:var(--gold-p);border:1px solid var(--gold-ln);border-radius:var(--rs);padding:1.25rem;transition:transform .22s;cursor:pointer" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='none'">
          <div style="font-size:1.75rem;margin-bottom:.5rem">🔨</div>
          <div style="font-size:.9rem;font-weight:600;color:var(--ink);margin-bottom:.2rem">Lihat & Ikuti Lelang</div>
          <div style="font-size:.78rem;color:var(--ink-m)">Temukan barang lelang aktif dan ajukan penawaran terbaik Anda</div>
        </div>
      </a>
      <div style="background:var(--cream);border:1px solid var(--cream-dd);border-radius:var(--rs);padding:1.25rem">
        <div style="font-size:1.75rem;margin-bottom:.5rem">📊</div>
        <div style="font-size:.9rem;font-weight:600;color:var(--ink);margin-bottom:.2rem">Pantau Penawaran</div>
        <div style="font-size:.78rem;color:var(--ink-m)">Lihat histori dan status penawaran Anda di halaman Penawaran</div>
      </div>
      <div style="background:var(--cream);border:1px solid var(--cream-dd);border-radius:var(--rs);padding:1.25rem">
        <div style="font-size:1.75rem;margin-bottom:.5rem">🏅</div>
        <div style="font-size:.9rem;font-weight:600;color:var(--ink);margin-bottom:.2rem">Menangkan Lelang</div>
        <div style="font-size:.78rem;color:var(--ink-m)">Penawar tertinggi saat waktu habis menjadi pemenang resmi</div>
      </div>
    </div>
    <div style="margin-top:1.5rem">
      <a href="penawaran.php" class="btn-m btn-primary-m btn-lg-m">
        <i class="fas fa-gavel"></i> Mulai Ikuti Lelang →
      </a>
    </div>
  </div>
</div>

<!-- LELANG AKTIF HORIZONTAL CARDS + GAMBAR -->
<div class="card-m fade-up delay-3">
  <div class="card-m-header">
    <div class="card-m-title"><span>⚡</span> Lelang Aktif Saat Ini</div>
    <a href="penawaran.php" class="btn-m btn-outline-m btn-sm-m">Lihat Semua →</a>
  </div>
  <div class="card-m-body" style="padding:1rem">

    <?php if (empty($rows)): ?>
      <div style="text-align:center;padding:2.5rem;color:var(--ink-m)">
        <div style="font-size:2rem;opacity:.3;margin-bottom:.5rem">📦</div>
        <div style="font-size:.88rem">Belum ada lelang yang sedang berjalan.</div>
        <div style="font-size:.78rem;margin-top:.3rem;color:var(--ink-l)">Pantau terus halaman ini untuk update terbaru.</div>
      </div>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:.75rem">
        <?php foreach ($rows as $l):
          $harga_tampil = $l['penawaran_tertinggi'] ?? $l['harga_awal'];
          $ada_penawaran = !is_null($l['penawaran_tertinggi']);
        ?>
        <div style="display:flex;align-items:center;gap:1rem;background:var(--cream);border:1px solid var(--gold-ln);border-radius:var(--rs);overflow:hidden;transition:box-shadow .22s,transform .22s"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(184,134,11,.12)'"
             onmouseout="this.style.transform='none';this.style.boxShadow='none'">

          <!-- FOTO -->
          <div style="flex-shrink:0;width:90px;height:90px;overflow:hidden">
            <?php if ($l['foto']): ?>
              <img src="../uploads/barang/<?= htmlspecialchars($l['foto']) ?>"
                   style="width:90px;height:90px;object-fit:cover;display:block" alt="<?= htmlspecialchars($l['nama_barang']) ?>">
            <?php else: ?>
              <div style="width:90px;height:90px;background:var(--cream-d);display:flex;align-items:center;justify-content:center;font-size:2rem;color:var(--ink-l)">📦</div>
            <?php endif; ?>
          </div>

          <!-- INFO -->
          <div style="flex:1;min-width:0;padding:.75rem 0">
            <div style="font-size:.67rem;color:var(--ink-m);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.15rem">
              Lot #<?= str_pad($l['id_lelang'], 4, '0', STR_PAD_LEFT) ?> · <?= date('d M Y', strtotime($l['tgl_lelang'])) ?>
            </div>
            <div style="font-family:'Playfair Display',serif;font-weight:700;color:var(--ink);font-size:1rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
              <?= htmlspecialchars($l['nama_barang']) ?>
            </div>
            <div style="font-size:.72rem;color:var(--ink-m);margin-top:.2rem">
              <?= $l['jumlah_penawar'] ?> penawar
            </div>
          </div>

          <!-- HARGA -->
          <div style="text-align:right;flex-shrink:0;padding:.75rem">
            <div style="font-size:.67rem;color:var(--ink-m);margin-bottom:.1rem"><?= $ada_penawaran ? 'Tertinggi' : 'Harga Awal' ?></div>
            <div style="font-family:'Playfair Display',serif;font-size:1.05rem;color:var(--success);font-weight:700">
              Rp <?= number_format($harga_tampil, 0, ',', '.') ?>
            </div>
          </div>

          <!-- TOMBOL -->
          <div style="flex-shrink:0;padding:.75rem">
            <a href="penawaran.php" class="btn-m btn-primary-m btn-sm-m">
              <i class="fas fa-gavel"></i> Tawar
            </a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</div>

<?php include '../layouts/footer.php'; ?>