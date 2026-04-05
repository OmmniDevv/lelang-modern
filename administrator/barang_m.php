<?php
include '../layouts/header.php';
include '../layouts/navbar_admin_petugas.php';
?>

<div class="page-header fade-up">
  <div>
    <h1 class="page-title">Pendataan Barang</h1>
    <p class="page-sub">Kelola semua barang yang akan dilelang di platform ini.</p>
  </div>
  <button class="btn-m btn-primary-m" onclick="openModal('modal-tambah')">
    <i class="fas fa-plus"></i> Tambah Barang
  </button>
</div>

<?php
if (isset($_GET['info'])) {
  if ($_GET['info'] == "hapus") { ?>
    <div class="alert-m alert-success-m fade-up"><i class="fas fa-check-circle alert-m-icon"></i><span>Data barang berhasil dihapus.</span><button class="alert-close" onclick="this.closest('.alert-m').remove()">×</button></div>
  <?php } else if ($_GET['info'] == "simpan") { ?>
    <div class="alert-m alert-success-m fade-up"><i class="fas fa-check-circle alert-m-icon"></i><span>Data barang berhasil disimpan.</span><button class="alert-close" onclick="this.closest('.alert-m').remove()">×</button></div>
  <?php } else if ($_GET['info'] == "update") { ?>
    <div class="alert-m alert-success-m fade-up"><i class="fas fa-check-circle alert-m-icon"></i><span>Data barang berhasil diperbarui.</span><button class="alert-close" onclick="this.closest('.alert-m').remove()">×</button></div>
  <?php }
} ?>

<div class="card-m fade-up delay-1">
  <div class="card-m-header">
    <div class="card-m-title"><span>📦</span> Daftar Barang Lelang</div>
  </div>
  <div style="overflow-x:auto">
    <table class="table-m">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Barang</th>
          <th>Tanggal</th>
          <th>Harga Awal</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        include "../koneksi.php";
        $tb_barang = mysqli_query($koneksi, "SELECT * FROM tb_barang ORDER BY id_barang DESC");
        if (mysqli_num_rows($tb_barang) == 0): ?>
          <tr><td colspan="6" style="text-align:center;padding:3rem;color:var(--ink-m)">
            <div style="font-size:2rem;opacity:.25;margin-bottom:.5rem">📦</div>
            Belum ada data barang
          </td></tr>
        <?php else:
          while ($d = mysqli_fetch_array($tb_barang)): ?>
          <tr>
            <td style="color:var(--ink-l);font-size:.8rem"><?= $no++ ?></td>
            <td><strong style="color:var(--ink)"><?= htmlspecialchars($d['nama_barang']) ?></strong></td>
            <td style="color:var(--ink-m)"><?= $d['tgl'] ?></td>
            <td style="font-weight:600;color:var(--success)">Rp <?= number_format($d['harga_awal']) ?></td>
            <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--ink-m)"><?= htmlspecialchars($d['deskripsi_barang'] ?: '—') ?></td>
            <td>
              <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                <button class="btn-m btn-warn-m btn-sm-m" onclick="openModal('modal-ubah<?= $d['id_barang'] ?>')">
                  <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btn-m btn-danger-m btn-sm-m" onclick="openModal('modal-hapus<?= $d['id_barang'] ?>')">
                  <i class="fas fa-trash"></i> Hapus
                </button>
              </div>
            </td>
          </tr>
          <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
// Re-query for modals
include "../koneksi.php";
$tb_barang2 = mysqli_query($koneksi, "SELECT * FROM tb_barang ORDER BY id_barang DESC");
while ($d = mysqli_fetch_array($tb_barang2)):
?>
<!-- MODAL HAPUS -->
<div class="modal-m-overlay" id="modal-hapus<?= $d['id_barang'] ?>">
  <div class="modal-m">
    <div class="modal-m-header">
      <span class="modal-m-title">Konfirmasi Hapus</span>
      <button class="modal-m-close" onclick="closeModal('modal-hapus<?= $d['id_barang'] ?>')">×</button>
    </div>
    <div class="modal-m-body">
      <div style="text-align:center;padding:1rem 0">
        <div style="font-size:2.5rem;margin-bottom:.75rem">🗑️</div>
        <p style="font-size:.9rem;color:var(--ink-s)">Yakin ingin menghapus barang <strong><?= htmlspecialchars($d['nama_barang']) ?></strong>? Tindakan ini tidak dapat dibatalkan.</p>
      </div>
    </div>
    <div class="modal-m-footer">
      <button class="btn-m btn-outline-m" onclick="closeModal('modal-hapus<?= $d['id_barang'] ?>')">Batal</button>
      <a href="hapus_barang.php?id_barang=<?= $d['id_barang'] ?>" class="btn-m btn-danger-m">Ya, Hapus</a>
    </div>
  </div>
</div>

<!-- MODAL EDIT -->
<div class="modal-m-overlay" id="modal-ubah<?= $d['id_barang'] ?>">
  <div class="modal-m">
    <div class="modal-m-header">
      <span class="modal-m-title">Edit Barang</span>
      <button class="modal-m-close" onclick="closeModal('modal-ubah<?= $d['id_barang'] ?>')">×</button>
    </div>
    <form method="post" action="update_barang.php">
      <div class="modal-m-body">
        <input type="hidden" name="id_barang" value="<?= $d['id_barang'] ?>">
        <div class="form-group-m">
          <label class="form-label-m">Nama Barang</label>
          <input type="text" class="form-control-m" name="nama_barang" value="<?= htmlspecialchars($d['nama_barang']) ?>" required>
        </div>
        <div class="form-group-m">
          <label class="form-label-m">Tanggal Barang</label>
          <input type="date" class="form-control-m" style="padding-left:1rem" name="tgl" value="<?= $d['tgl'] ?>" required>
        </div>
        <div class="form-group-m">
          <label class="form-label-m">Harga Awal (Rp)</label>
          <input type="number" class="form-control-m" style="padding-left:1rem" name="harga_awal" value="<?= $d['harga_awal'] ?>" min="0" required>
        </div>
        <div class="form-group-m">
          <label class="form-label-m">Deskripsi Barang</label>
          <textarea class="form-control-m" style="padding-left:1rem;resize:vertical;min-height:80px" name="deskripsi_barang"><?= htmlspecialchars($d['deskripsi_barang']) ?></textarea>
        </div>
      </div>
      <div class="modal-m-footer">
        <button type="button" class="btn-m btn-outline-m" onclick="closeModal('modal-ubah<?= $d['id_barang'] ?>')">Batal</button>
        <button type="submit" class="btn-m btn-primary-m"><i class="fas fa-save"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
<?php endwhile; ?>

<!-- MODAL TAMBAH -->
<div class="modal-m-overlay" id="modal-tambah">
  <div class="modal-m">
    <div class="modal-m-header">
      <span class="modal-m-title">Tambah Barang Baru</span>
      <button class="modal-m-close" onclick="closeModal('modal-tambah')">×</button>
    </div>
    <form method="post" action="simpan_barang.php">
      <div class="modal-m-body">
        <div class="form-group-m">
          <label class="form-label-m">Nama Barang</label>
          <input type="text" class="form-control-m" name="nama_barang" placeholder="Nama barang lelang..." required>
        </div>
        <div class="form-group-m">
          <label class="form-label-m">Tanggal Barang</label>
          <input type="date" class="form-control-m" style="padding-left:1rem" name="tgl" required>
        </div>
        <div class="form-group-m">
          <label class="form-label-m">Harga Awal (Rp)</label>
          <input type="number" class="form-control-m" style="padding-left:1rem" name="harga_awal" placeholder="0" min="0" required>
        </div>
        <div class="form-group-m">
          <label class="form-label-m">Deskripsi Barang</label>
          <textarea class="form-control-m" style="padding-left:1rem;resize:vertical;min-height:80px" name="deskripsi_barang" placeholder="Deskripsi singkat barang..."></textarea>
        </div>
      </div>
      <div class="modal-m-footer">
        <button type="button" class="btn-m btn-outline-m" onclick="closeModal('modal-tambah')">Batal</button>
        <button type="submit" class="btn-m btn-primary-m"><i class="fas fa-plus"></i> Tambah Barang</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(id) {
  document.getElementById(id).classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeModal(id) {
  document.getElementById(id).classList.remove('show');
  document.body.style.overflow = '';
}
document.querySelectorAll('.modal-m-overlay').forEach(overlay => {
  overlay.addEventListener('click', function(e) {
    if (e.target === this) closeModal(this.id);
  });
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') document.querySelectorAll('.modal-m-overlay.show').forEach(m => closeModal(m.id));
});
</script>

<?php include '../layouts/footer.php'; ?>
