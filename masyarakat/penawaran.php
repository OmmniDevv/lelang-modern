<?php
include '../layouts/header.php';
include '../layouts/navbar_masyarakat.php';
?>

<div class="page-header fade-up">
  <div>
    <h1 class="page-title">Penawaran Lelang</h1>
    <p class="page-sub">Ikuti lelang aktif dan ajukan penawaran terbaik Anda sebelum waktu habis.</p>
  </div>
</div>

<?php
include "../koneksi.php";
$tb_lelang = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_petugas ON tb_lelang.id_petugas=tb_petugas.id_petugas WHERE tb_lelang.status='dibuka' ORDER BY tb_lelang.id_lelang DESC");
$count_aktif = mysqli_num_rows($tb_lelang);
?>

<style>
/* ── Foto di card lelang ── */
.auction-card-img{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:10px 10px 0 0;display:block}
.auction-card-img-placeholder{width:100%;aspect-ratio:16/9;background:linear-gradient(135deg,var(--cream-d),var(--cream-dd));display:flex;align-items:center;justify-content:center;border-radius:10px 10px 0 0;font-size:2.5rem;color:var(--ink-l)}
/* ── Gallery di modal detail ── */
.gallery-main{width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:10px;margin-bottom:.6rem;cursor:zoom-in;transition:opacity .2s}
.gallery-main:hover{opacity:.92}
.gallery-thumbs{display:flex;gap:.5rem}
.gallery-thumb{width:60px;height:60px;object-fit:cover;border-radius:7px;cursor:pointer;border:2px solid transparent;transition:border-color .2s,opacity .2s;opacity:.65}
.gallery-thumb:hover,.gallery-thumb.active{border-color:var(--gold);opacity:1}
/* ── Lightbox ── */
.lightbox-overlay{position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;display:none;align-items:center;justify-content:center}
.lightbox-overlay.open{display:flex}
.lightbox-overlay img{max-width:90vw;max-height:90vh;border-radius:8px;object-fit:contain}
.lightbox-close{position:fixed;top:1.2rem;right:1.5rem;background:none;border:none;color:#fff;font-size:2rem;cursor:pointer;z-index:10000;line-height:1}
.lightbox-close:hover{color:var(--gold-l)}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
</style>

<!-- Lightbox global -->
<div class="lightbox-overlay" id="lightbox" onclick="closeLightbox()">
  <button class="lightbox-close" onclick="closeLightbox()">×</button>
  <img src="" id="lightbox-img" alt="Foto Barang">
</div>

<!-- ACTIVE AUCTIONS -->
<?php if ($count_aktif > 0): ?>
<div style="margin-bottom:.75rem" class="fade-up delay-1">
  <h2 style="font-family:'Playfair Display',serif;font-size:1.15rem;color:var(--ink);display:flex;align-items:center;gap:.6rem;margin-bottom:1rem">
    <span style="width:8px;height:8px;border-radius:50%;background:var(--success);animation:blink 2s infinite;display:inline-block"></span>
    Lelang Sedang Berlangsung
    <span class="badge-m badge-open"><?= $count_aktif ?> Aktif</span>
  </h2>
</div>

<div class="auction-grid fade-up delay-1">
  <?php
  include "../koneksi.php";
  $tb_lelang2 = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_petugas ON tb_lelang.id_petugas=tb_petugas.id_petugas WHERE tb_lelang.status='dibuka' ORDER BY tb_lelang.id_lelang DESC");
  while ($d = mysqli_fetch_array($tb_lelang2)):
    include "../koneksi.php";
    $hq = mysqli_fetch_array(mysqli_query($koneksi, "SELECT MAX(penawaran_harga) as ph FROM history_lelang WHERE id_lelang='{$d['id_lelang']}'"));
    $d_ht = $hq['ph'];
    $count_penawar = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM history_lelang WHERE id_lelang='{$d['id_lelang']}'"));

    // Ambil semua gambar barang ini
    $gq = mysqli_query($koneksi, "SELECT * FROM tb_gambar_barang WHERE id_barang='{$d['id_barang']}' ORDER BY urutan ASC");
    $gambar_arr = [];
    if ($gq) { while ($g = mysqli_fetch_assoc($gq)) $gambar_arr[] = $g; }
    $thumb = $gambar_arr[0] ?? null;
  ?>
  <div class="auction-card" style="padding:0;overflow:hidden">
    <!-- Foto utama (1 gambar) -->
    <?php if ($thumb): ?>
      <img src="../uploads/barang/<?= htmlspecialchars($thumb['nama_file']) ?>"
           class="auction-card-img"
           onclick="openDetail(<?= $d['id_lelang'] ?>)"
           title="Klik untuk lihat detail">
    <?php else: ?>
      <div class="auction-card-img-placeholder"
           onclick="openDetail(<?= $d['id_lelang'] ?>)"
           style="cursor:pointer"
           title="Klik untuk lihat detail">📦</div>
    <?php endif; ?>

    <div style="padding:1rem">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.5rem">
        <span class="auction-card-lot">Lot #<?= str_pad($d['id_lelang'],4,'0',STR_PAD_LEFT) ?></span>
        <span class="badge-m badge-open" style="font-size:.68rem">Live</span>
      </div>
      <div class="auction-card-name"><?= htmlspecialchars($d['nama_barang']) ?></div>
      <div class="auction-card-info">
        <div class="auction-card-row">
          <span class="auction-card-row-label">Harga Awal</span>
          <span class="auction-card-row-val">Rp <?= number_format($d['harga_awal']) ?></span>
        </div>
        <?php if ($d['deskripsi_barang']): ?>
        <div class="auction-card-row" style="align-items:flex-start">
          <span class="auction-card-row-label">Deskripsi</span>
          <span class="auction-card-row-val" style="font-size:.78rem;color:var(--ink-m)"><?= htmlspecialchars(substr($d['deskripsi_barang'],0,50)) ?>...</span>
        </div>
        <?php endif; ?>
        <div class="auction-card-row">
          <span class="auction-card-row-label">Penawaran</span>
          <span class="auction-card-row-val"><?= $count_penawar ?> penawar</span>
        </div>
        <?php if ($d_ht): ?>
        <div class="auction-card-row" style="margin-top:.25rem;padding-top:.5rem;border-top:1px solid var(--gold-ln2)">
          <span class="auction-card-row-label" style="font-weight:600;color:var(--success)">Tertinggi</span>
          <span class="auction-card-price">Rp <?= number_format($d_ht) ?></span>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="auction-card-footer" style="padding:.75rem 1rem">
      <div style="display:flex;gap:.5rem">
        <button class="btn-m btn-outline-m" style="flex:1;padding:.6rem" onclick="openDetail(<?= $d['id_lelang'] ?>)">
          <i class="fas fa-eye"></i> Detail
        </button>
        <button class="btn-m btn-primary-m" style="flex:2" onclick="openModal('modal-tawar<?= $d['id_lelang'] ?>')">
          <i class="fas fa-gavel"></i> Tawar
        </button>
      </div>
    </div>
  </div>


  <?php endwhile; ?>
</div><!-- /auction-grid -->

<?php
// Re-query to render modals OUTSIDE auction-grid (fix: transform ancestor breaks position:fixed)
$tb_lelang_modal = mysqli_query($koneksi, "SELECT * FROM tb_lelang INNER JOIN tb_barang ON tb_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_petugas ON tb_lelang.id_petugas=tb_petugas.id_petugas WHERE tb_lelang.status='dibuka' ORDER BY tb_lelang.id_lelang DESC");
while ($d = mysqli_fetch_array($tb_lelang_modal)):
  $hq2 = mysqli_fetch_array(mysqli_query($koneksi, "SELECT MAX(penawaran_harga) as ph FROM history_lelang WHERE id_lelang='{$d['id_lelang']}'"));
  $d_ht2 = $hq2['ph'];
  $gq2 = mysqli_query($koneksi, "SELECT * FROM tb_gambar_barang WHERE id_barang='{$d['id_barang']}' ORDER BY urutan ASC");
  $gambar_arr2 = [];
  if ($gq2) { while ($g2 = mysqli_fetch_assoc($gq2)) $gambar_arr2[] = $g2; }
  $count_penawar2 = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM history_lelang WHERE id_lelang='{$d['id_lelang']}'"));
  $mas2 = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_masyarakat WHERE username='{$_SESSION['username']}'"));
?>

<!-- MODAL DETAIL (outside auction-grid) -->
<div class="modal-m-overlay" id="modal-detail<?= $d['id_lelang'] ?>" style="z-index:1100">
  <div class="modal-m" style="max-width:560px">
    <div class="modal-m-header">
      <span class="modal-m-title">📦 Detail Barang Lelang</span>
      <button class="modal-m-close" onclick="closeModal('modal-detail<?= $d['id_lelang'] ?>')">×</button>
    </div>
    <div class="modal-m-body">
      <?php if (!empty($gambar_arr2)): ?>
      <div style="margin-bottom:1rem">
        <img src="../uploads/barang/<?= htmlspecialchars($gambar_arr2[0]['nama_file']) ?>"
             class="gallery-main" id="gallery-main-<?= $d['id_lelang'] ?>"
             onclick="openLightbox(this.src)" alt="Foto utama">
        <?php if (count($gambar_arr2) > 1): ?>
        <div class="gallery-thumbs">
          <?php foreach ($gambar_arr2 as $gi2 => $g2): ?>
          <img src="../uploads/barang/<?= htmlspecialchars($g2['nama_file']) ?>"
               class="gallery-thumb <?= $gi2 == 0 ? 'active' : '' ?>"
               onclick="switchGallery(this,'gallery-main-<?= $d['id_lelang'] ?>')"
               alt="Foto <?= $gi2+1 ?>">
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <?php else: ?>
      <div style="width:100%;aspect-ratio:16/9;background:var(--cream-d);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:3rem;color:var(--ink-l);margin-bottom:1rem">📦</div>
      <?php endif; ?>
      <div style="background:var(--gold-p);border:1px solid var(--gold-ln);border-radius:var(--rs);padding:1rem;margin-bottom:1rem">
        <div style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--ink);margin-bottom:.6rem">
          <?= htmlspecialchars($d['nama_barang']) ?>
          <span style="font-size:.75rem;font-weight:400;font-family:inherit;color:var(--ink-m);margin-left:.5rem">Lot #<?= str_pad($d['id_lelang'],4,'0',STR_PAD_LEFT) ?></span>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem;font-size:.83rem">
          <div><span style="color:var(--ink-m)">Harga Awal</span><br><strong style="color:var(--ink)">Rp <?= number_format($d['harga_awal']) ?></strong></div>
          <div><span style="color:var(--ink-m)">Penawaran Tertinggi</span><br><strong style="color:var(--success)"><?= $d_ht2 ? 'Rp ' . number_format($d_ht2) : '—' ?></strong></div>
          <div><span style="color:var(--ink-m)">Total Penawar</span><br><strong style="color:var(--ink)"><?= $count_penawar2 ?> orang</strong></div>
          <div><span style="color:var(--ink-m)">Tanggal Masuk</span><br><strong style="color:var(--ink)"><?= $d['tgl'] ?></strong></div>
        </div>
        <?php if ($d['deskripsi_barang']): ?>
        <div style="margin-top:.75rem;padding-top:.75rem;border-top:1px solid var(--gold-ln);font-size:.83rem;color:var(--ink-s);line-height:1.6">
          <span style="color:var(--ink-m);display:block;margin-bottom:.2rem">Deskripsi</span>
          <?= htmlspecialchars($d['deskripsi_barang']) ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="modal-m-footer">
      <button class="btn-m btn-outline-m" onclick="closeModal('modal-detail<?= $d['id_lelang'] ?>')">Tutup</button>
      <button class="btn-m btn-gold-m" onclick="closeModal('modal-detail<?= $d['id_lelang'] ?>');openModal('modal-tawar<?= $d['id_lelang'] ?>')">
        <i class="fas fa-gavel"></i> Ajukan Penawaran
      </button>
    </div>
  </div>
</div>

<!-- MODAL TAWAR (outside auction-grid) -->
<div class="modal-m-overlay" id="modal-tawar<?= $d['id_lelang'] ?>" style="z-index:1100">
  <div class="modal-m">
    <div class="modal-m-header">
      <span class="modal-m-title">Ajukan Penawaran</span>
      <button class="modal-m-close" onclick="closeModal('modal-tawar<?= $d['id_lelang'] ?>')">×</button>
    </div>
    <form method="post" action="simpan_penawaran.php">
      <div class="modal-m-body">
        <div style="background:var(--gold-p);border:1px solid var(--gold-ln);border-radius:var(--rs);padding:1rem;margin-bottom:1.25rem">
          <div style="font-size:.8rem;color:var(--ink-m);margin-bottom:.2rem">Barang</div>
          <div style="font-weight:700;color:var(--ink);font-family:'Playfair Display',serif"><?= htmlspecialchars($d['nama_barang']) ?></div>
          <div style="margin-top:.5rem;display:flex;justify-content:space-between;font-size:.8rem">
            <span style="color:var(--ink-m)">Harga Awal: <strong>Rp <?= number_format($d['harga_awal']) ?></strong></span>
            <?php if ($d_ht2): ?>
            <span style="color:var(--success)">Tertinggi: <strong>Rp <?= number_format($d_ht2) ?></strong></span>
            <?php endif; ?>
          </div>
        </div>
        <input type="hidden" name="id_lelang" value="<?= $d['id_lelang'] ?>">
        <input type="hidden" name="id_barang"  value="<?= $d['id_barang'] ?>">
        <input type="hidden" name="id_user"    value="<?= $mas2['id_user'] ?? '' ?>">
        <div class="form-group-m">
          <label class="form-label-m">Nominal Penawaran (Rp)</label>
          <input type="number" class="form-control-m" style="padding-left:1rem;font-size:1.1rem;font-weight:600"
                 name="penawaran_harga" placeholder="Masukkan jumlah tawaran..."
                 min="<?= $d['harga_awal'] ?>" required>
          <div style="font-size:.72rem;color:var(--ink-l);margin-top:.3rem">Minimal: Rp <?= number_format($d['harga_awal']) ?></div>
        </div>
      </div>
      <div class="modal-m-footer">
        <button type="button" class="btn-m btn-outline-m" onclick="closeModal('modal-tawar<?= $d['id_lelang'] ?>')">Batal</button>
        <button type="submit" class="btn-m btn-gold-m"><i class="fas fa-gavel"></i> Kirim Penawaran</button>
      </div>
    </form>
  </div>
</div>

<?php endwhile; ?>

<?php else: ?>
<div class="card-m fade-up delay-1" style="margin-bottom:2rem">
  <div class="card-m-body">
    <div class="empty-state">
      <div class="empty-icon">🔍</div>
      <h4>Tidak Ada Lelang Aktif</h4>
      <p>Saat ini tidak ada lelang yang sedang berlangsung. Pantau terus untuk lelang berikutnya!</p>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- HISTORY TABLE -->
<div class="card-m fade-up delay-2">
  <div class="card-m-header">
    <div class="card-m-title"><span>📋</span> Riwayat Penawaran Saya</div>
  </div>
  <div style="overflow-x:auto">
    <table class="table-m">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Barang</th>
          <th>Harga Awal</th>
          <th>Penawaran Saya</th>
          <th>Hasil</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        include "../koneksi.php";
        $history = mysqli_query($koneksi, "SELECT * FROM history_lelang INNER JOIN tb_barang ON history_lelang.id_barang=tb_barang.id_barang INNER JOIN tb_masyarakat ON history_lelang.id_user=tb_masyarakat.id_user INNER JOIN tb_lelang ON history_lelang.id_lelang=tb_lelang.id_lelang ORDER BY history_lelang.id_history DESC");
        $has_data = false;
        while ($h = mysqli_fetch_array($history)):
          if ($h['username'] != $_SESSION['username']) continue;
          $has_data = true;
        ?>
          <tr>
            <td style="color:var(--ink-l)"><?= $no++ ?></td>
            <td><strong style="color:var(--ink)"><?= htmlspecialchars($h['nama_barang']) ?></strong></td>
            <td style="color:var(--ink-m)">Rp <?= number_format($h['harga_awal']) ?></td>
            <td style="font-weight:600;color:var(--ink)">Rp <?= number_format($h['penawaran_harga']) ?></td>
            <td>
              <?php if ($h['penawaran_harga'] == $h['harga_akhir'] && $h['harga_akhir'] > 0): ?>
                <span class="win-badge">Pemenang!</span>
              <?php elseif ($h['status'] == 'ditutup'): ?>
                <span class="badge-m badge-closed">Kalah</span>
              <?php else: ?>
                <span class="badge-m badge-open">Berlangsung</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($h['status'] == 'dibuka'): ?>
              <div style="display:flex;gap:.4rem">
                <button class="btn-m btn-warn-m btn-sm-m" onclick="openModal('modal-ubah<?= $h['id_history'] ?>')">
                  <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn-m btn-danger-m btn-sm-m" onclick="openModal('modal-hapus<?= $h['id_history'] ?>')">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
              <?php else: ?>
                <span style="color:var(--ink-l);font-size:.78rem">—</span>
              <?php endif; ?>
            </td>
          </tr>

          <!-- MODAL EDIT -->
          <?php if ($h['status'] == 'dibuka'): ?>
          <div class="modal-m-overlay" id="modal-ubah<?= $h['id_history'] ?>">
            <div class="modal-m">
              <div class="modal-m-header">
                <span class="modal-m-title">Edit Penawaran</span>
                <button class="modal-m-close" onclick="closeModal('modal-ubah<?= $h['id_history'] ?>')">×</button>
              </div>
              <form method="post" action="update_penawaran.php">
                <div class="modal-m-body">
                  <div style="background:var(--gold-p);border:1px solid var(--gold-ln);border-radius:var(--rs);padding:.85rem;margin-bottom:1rem;font-size:.83rem">
                    Barang: <strong><?= htmlspecialchars($h['nama_barang']) ?></strong>
                  </div>
                  <input type="hidden" name="id_history" value="<?= $h['id_history'] ?>">
                  <div class="form-group-m">
                    <label class="form-label-m">Penawaran Baru (Rp)</label>
                    <input type="number" class="form-control-m" style="padding-left:1rem" name="penawaran_harga" value="<?= $h['penawaran_harga'] ?>" required>
                  </div>
                </div>
                <div class="modal-m-footer">
                  <button type="button" class="btn-m btn-outline-m" onclick="closeModal('modal-ubah<?= $h['id_history'] ?>')">Batal</button>
                  <button type="submit" class="btn-m btn-primary-m"><i class="fas fa-save"></i> Simpan</button>
                </div>
              </form>
            </div>
          </div>

          <!-- MODAL HAPUS -->
          <div class="modal-m-overlay" id="modal-hapus<?= $h['id_history'] ?>">
            <div class="modal-m">
              <div class="modal-m-header">
                <span class="modal-m-title">Hapus Penawaran</span>
                <button class="modal-m-close" onclick="closeModal('modal-hapus<?= $h['id_history'] ?>')">×</button>
              </div>
              <div class="modal-m-body" style="text-align:center;padding:1.5rem">
                <div style="font-size:2.5rem;margin-bottom:.75rem">🗑️</div>
                <p style="font-size:.9rem;color:var(--ink-s)">Hapus penawaran Anda untuk <strong><?= htmlspecialchars($h['nama_barang']) ?></strong>?</p>
              </div>
              <div class="modal-m-footer">
                <button class="btn-m btn-outline-m" onclick="closeModal('modal-hapus<?= $h['id_history'] ?>')">Batal</button>
                <a href="hapus_penawaran.php?id_history=<?= $h['id_history'] ?>" class="btn-m btn-danger-m">Ya, Hapus</a>
              </div>
            </div>
          </div>
          <?php endif; ?>
        <?php endwhile; ?>
        <?php if (!$has_data): ?>
          <tr><td colspan="6" style="text-align:center;padding:3rem;color:var(--ink-m)">
            <div style="font-size:2rem;opacity:.25;margin-bottom:.5rem">📋</div>
            Anda belum memiliki riwayat penawaran.
          </td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function openModal(id){
  document.getElementById(id).classList.add('show');
  document.body.style.overflow='hidden';
}
function closeModal(id){
  document.getElementById(id).classList.remove('show');
  // Only restore scroll if no other modals are open
  if(!document.querySelector('.modal-m-overlay.show')) document.body.style.overflow='';
}
function closeAllModals(){
  document.querySelectorAll('.modal-m-overlay.show').forEach(m=>m.classList.remove('show'));
  document.body.style.overflow='';
}
function openDetail(id){
  closeAllModals();
  openModal('modal-detail'+id);
}
document.querySelectorAll('.modal-m-overlay').forEach(o=>o.addEventListener('click',function(e){if(e.target===this)closeModal(this.id)}));
document.addEventListener('keydown',e=>{if(e.key==='Escape'){document.querySelectorAll('.modal-m-overlay.show').forEach(m=>closeModal(m.id));closeLightbox()}});

// Gallery switch
function switchGallery(thumb, mainId) {
  const main = document.getElementById(mainId);
  if (!main) return;
  main.src = thumb.src;
  // Update active thumb
  const thumbs = thumb.closest('.gallery-thumbs');
  if (thumbs) thumbs.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
  thumb.classList.add('active');
}

// Lightbox
function openLightbox(src) {
  document.getElementById('lightbox-img').src = src;
  document.getElementById('lightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('lightbox').classList.remove('open');
  document.body.style.overflow = '';
}
</script>

<?php include '../layouts/footer.php'; ?>