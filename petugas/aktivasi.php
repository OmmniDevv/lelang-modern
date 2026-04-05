<?php
include '../layouts/header.php';
include '../layouts/navbar_admin_petugas.php';
?>

<div class="page-header fade-up">
  <div>
    <h1 class="page-title">Aktivasi Lelang</h1>
    <p class="page-sub">Kelola sesi lelang — buka dan tutup lelang, pantau pemenang secara real-time.</p>
  </div>
  <button class="btn-m btn-primary-m" onclick="openModal('modal-tambah')">
    <i class="fas fa-plus"></i> Tambah Lelang
  </button>
</div>

<?php
if (isset($_GET['info'])) {
  $msgs = ['hapus'=>'Data lelang berhasil dihapus.','simpan'=>'Data lelang berhasil ditambahkan.','update'=>'Status lelang berhasil diperbarui.'];
  if (isset($msgs[$_GET['info']])): ?>
    <div class="alert-m alert-success-m fade-up"><i class="fas fa-check-circle alert-m-icon"></i><span><?= $msgs[$_GET['info']] ?></span><button class="alert-close" onclick="this.closest('.alert-m').remove()">×</button></div>
  <?php endif;
} ?>

<!-- TABLE LELANG -->
<div class="card-m fade-up delay-1">
  <div class="card-m-header">
    <div class="card-m-title"><span>⚡</span> Daftar Sesi Lelang</div>
  </div>
  <div style="overflow-x:auto">
    <table class="table-m">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Barang</th>
          <th>Tgl Lelang</th>
          <th>Penawaran Tertinggi</th>
          <th>Pemenang</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        include "../koneksi.php";

        // Ambil semua data ke array dulu
        $rows_lelang = [];
        $q = mysqli_query($koneksi, "SELECT * FROM tb_lelang
              INNER JOIN tb_barang  ON tb_lelang.id_barang  = tb_barang.id_barang
              INNER JOIN tb_petugas ON tb_lelang.id_petugas = tb_petugas.id_petugas
              ORDER BY tb_lelang.id_lelang DESC");

        if ($q && mysqli_num_rows($q) > 0) {
          while ($row = mysqli_fetch_assoc($q)) {
            // Hitung penawaran tertinggi & pemenang per baris
            $hq = mysqli_fetch_assoc(mysqli_query($koneksi,
              "SELECT MAX(penawaran_harga) AS ph FROM history_lelang WHERE id_lelang='{$row['id_lelang']}'"));
            $row['_harga_tertinggi'] = $hq['ph'] ?? null;
            $row['_pemenang']        = null;
            $row['_id_user_pw']      = '';
            if ($row['_harga_tertinggi']) {
              $pw = mysqli_fetch_assoc(mysqli_query($koneksi,
                "SELECT tm.nama_lengkap, hl.id_user
                 FROM history_lelang hl
                 JOIN tb_masyarakat tm ON hl.id_user = tm.id_user
                 WHERE hl.penawaran_harga='{$row['_harga_tertinggi']}'
                   AND hl.id_lelang='{$row['id_lelang']}'
                 LIMIT 1"));
              $row['_pemenang']   = $pw['nama_lengkap'] ?? null;
              $row['_id_user_pw'] = $pw['id_user']      ?? '';
            }
            $rows_lelang[] = $row;
          }
        }
        ?>

        <?php if (empty($rows_lelang)): ?>
          <tr><td colspan="7" style="text-align:center;padding:3rem;color:var(--ink-m)">
            <div style="font-size:2rem;opacity:.25;margin-bottom:.5rem">⚡</div>Belum ada sesi lelang
          </td></tr>
        <?php else: ?>
          <?php foreach ($rows_lelang as $d): ?>
          <tr>
            <td style="color:var(--ink-l);font-size:.8rem"><?= $no++ ?></td>
            <td><strong style="color:var(--ink)"><?= htmlspecialchars($d['nama_barang']) ?></strong></td>
            <td style="color:var(--ink-m)"><?= $d['tgl_lelang'] ?? '—' ?></td>
            <td style="font-weight:600;color:var(--success)">
              <?= $d['_harga_tertinggi']
                  ? 'Rp ' . number_format($d['_harga_tertinggi'])
                  : '<span style="color:var(--ink-l)">Belum ada</span>' ?>
            </td>
            <td>
              <?php if ($d['status'] == 'dibuka'): ?>
                <span style="color:var(--ink-l);font-size:.8rem">— (Berlangsung)</span>
              <?php elseif ($d['_pemenang']): ?>
                <span style="font-size:.82rem;color:var(--ink-s);font-weight:500">🏆 <?= htmlspecialchars($d['_pemenang']) ?></span>
              <?php else: ?>
                <span style="color:var(--ink-l);font-size:.8rem">Tidak ada pemenang</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($d['status'] == ''): ?>
                <span class="badge-m badge-pending">Belum Aktif</span>
              <?php elseif ($d['status'] == 'dibuka'): ?>
                <span class="badge-m badge-open"><i class="fas fa-circle" style="font-size:.45rem"></i> Dibuka</span>
              <?php else: ?>
                <span class="badge-m badge-closed">Ditutup</span>
              <?php endif; ?>
            </td>
            <td>
              <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                <button class="btn-m btn-success-m btn-sm-m" onclick="openModal('modal-buka<?= $d['id_lelang'] ?>')">
                  <i class="fas fa-play"></i> Buka
                </button>
                <button class="btn-m btn-danger-m btn-sm-m" onclick="openModal('modal-tutup<?= $d['id_lelang'] ?>')">
                  <i class="fas fa-stop"></i> Tutup
                </button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ============================================================
     SEMUA MODAL DI SINI — DI LUAR TABEL (fix modal masuk ke dalam card)
     ============================================================ -->
<?php foreach ($rows_lelang as $d): ?>

<!-- Modal Buka -->
<div class="modal-m-overlay" id="modal-buka<?= $d['id_lelang'] ?>">
  <div class="modal-m">
    <div class="modal-m-header">
      <span class="modal-m-title">Buka Sesi Lelang</span>
      <button class="modal-m-close" onclick="closeModal('modal-buka<?= $d['id_lelang'] ?>')">×</button>
    </div>
    <div class="modal-m-body" style="text-align:center;padding:1.5rem">
      <div style="font-size:2.5rem;margin-bottom:.75rem">🔓</div>
      <p style="font-size:.9rem;color:var(--ink-s)">Buka sesi lelang untuk barang <strong><?= htmlspecialchars($d['nama_barang']) ?></strong>? Peserta dapat langsung mengajukan penawaran.</p>
    </div>
    <form method="post" action="update_lelang_buka.php">
      <input type="hidden" name="status"      value="dibuka">
      <input type="hidden" name="id_user"     value="">
      <input type="hidden" name="harga_akhir" value="">
      <input type="hidden" name="id_lelang"   value="<?= $d['id_lelang'] ?>">
      <div class="modal-m-footer">
        <button type="button" class="btn-m btn-outline-m" onclick="closeModal('modal-buka<?= $d['id_lelang'] ?>')">Batal</button>
        <button type="submit" class="btn-m btn-success-m"><i class="fas fa-play"></i> Ya, Buka Lelang</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Tutup -->
<div class="modal-m-overlay" id="modal-tutup<?= $d['id_lelang'] ?>">
  <div class="modal-m">
    <div class="modal-m-header">
      <span class="modal-m-title">Tutup Sesi Lelang</span>
      <button class="modal-m-close" onclick="closeModal('modal-tutup<?= $d['id_lelang'] ?>')">×</button>
    </div>
    <div class="modal-m-body" style="text-align:center;padding:1.5rem">
      <div style="font-size:2.5rem;margin-bottom:.75rem">🔒</div>
      <p style="font-size:.9rem;color:var(--ink-s)">Tutup sesi lelang <strong><?= htmlspecialchars($d['nama_barang']) ?></strong>? Pemenang akan ditetapkan berdasarkan penawaran tertinggi saat ini.</p>
      <?php if ($d['_pemenang']): ?>
      <div style="margin-top:1rem;background:var(--gold-p);border:1px solid var(--gold-ln);border-radius:var(--rs);padding:.85rem;font-size:.85rem;color:var(--ink-s)">
        🏆 Pemenang saat ini: <strong><?= htmlspecialchars($d['_pemenang']) ?></strong> — <strong>Rp <?= number_format($d['_harga_tertinggi']) ?></strong>
      </div>
      <?php endif; ?>
    </div>
    <form method="post" action="update_lelang_tutup.php">
      <input type="hidden" name="status"      value="ditutup">
      <input type="hidden" name="id_user"     value="<?= $d['_id_user_pw'] ?>">
      <input type="hidden" name="harga_akhir" value="<?= $d['_harga_tertinggi'] ?>">
      <input type="hidden" name="id_lelang"   value="<?= $d['id_lelang'] ?>">
      <div class="modal-m-footer">
        <button type="button" class="btn-m btn-outline-m" onclick="closeModal('modal-tutup<?= $d['id_lelang'] ?>')">Batal</button>
        <button type="submit" class="btn-m btn-danger-m"><i class="fas fa-stop"></i> Ya, Tutup Lelang</button>
      </div>
    </form>
  </div>
</div>

<?php endforeach; ?>

<!-- REALTIME TABLE -->
<div class="card-m fade-up delay-2">
  <div class="card-m-header">
    <div class="card-m-title">
      <span>📡</span> Penawaran Real-Time
      <span style="font-size:.7rem;font-weight:400;color:var(--gold);margin-left:.5rem;animation:blink 2s infinite">● LIVE</span>
    </div>
  </div>
  <div id="realtime-div" style="padding:.5rem 0">
    <?php include "isi.php"; ?>
  </div>
</div>

<!-- MODAL TAMBAH LELANG -->
<div class="modal-m-overlay" id="modal-tambah">
  <div class="modal-m">
    <div class="modal-m-header">
      <span class="modal-m-title">Tambah Sesi Lelang</span>
      <button class="modal-m-close" onclick="closeModal('modal-tambah')">×</button>
    </div>
    <form method="post" action="simpan_lelang.php">
      <div class="modal-m-body">
        <div class="form-group-m">
          <label class="form-label-m">Pilih Barang</label>
          <select name="id_barang" class="form-control-m" style="padding-left:1rem" required>
            <option value="" disabled selected>— Pilih Barang —</option>
            <?php
            $tb_barang = mysqli_query($koneksi, "SELECT * FROM tb_barang ORDER BY nama_barang");
            while ($b = mysqli_fetch_array($tb_barang)): ?>
              <option value="<?= $b['id_barang'] ?>"><?= htmlspecialchars($b['nama_barang']) ?> — Rp <?= number_format($b['harga_awal']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <?php
        $tp = mysqli_query($koneksi, "SELECT * FROM tb_petugas WHERE username='{$_SESSION['username']}'");
        $dp = mysqli_fetch_array($tp); ?>
        <input type="hidden" name="id_petugas" value="<?= $dp['id_petugas'] ?? '' ?>">
      </div>
      <div class="modal-m-footer">
        <button type="button" class="btn-m btn-outline-m" onclick="closeModal('modal-tambah')">Batal</button>
        <button type="submit" class="btn-m btn-primary-m"><i class="fas fa-plus"></i> Buat Sesi Lelang</button>
      </div>
    </form>
  </div>
</div>

<style>
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
</style>
<script>
function openModal(id){document.getElementById(id).classList.add('show');document.body.style.overflow='hidden'}
function closeModal(id){document.getElementById(id).classList.remove('show');document.body.style.overflow=''}
document.querySelectorAll('.modal-m-overlay').forEach(o=>o.addEventListener('click',function(e){if(e.target===this)closeModal(this.id)}));
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.modal-m-overlay.show').forEach(m=>closeModal(m.id))});

// Realtime refresh
setInterval(function(){
  fetch('isi.php').then(r=>r.text()).then(html=>{document.getElementById('realtime-div').innerHTML=html});
}, 3000);
</script>

<?php include '../layouts/footer.php'; ?>