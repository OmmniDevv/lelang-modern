<?php
session_start();
if ($_SESSION['id_level'] == "") {
  header("location:../login.php?info=login");
  exit;
}
$username = htmlspecialchars($_SESSION['username'] ?? 'Admin');
$initial = strtoupper(substr($username, 0, 1));
$isAdmin = ($_SESSION['id_level'] == "1");
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="mn-nav">
  <a href="index.php" class="mn-brand">
    Pelelangan<span>Daring</span>
    <span class="mn-brand-badge"><?= $isAdmin ? 'Admin' : 'Petugas' ?></span>
  </a>
  <ul class="mn-links" id="mn-links">
    <li><a href="index.php" class="<?= $current==='index.php'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dasbor</a></li>
    <li><a href="barang.php" class="<?= $current==='barang.php'?'active':'' ?>"><i class="fas fa-box"></i> Pendataan Barang</a></li>
    <?php if ($isAdmin): ?>
    <li><a href="petugas.php" class="<?= $current==='petugas.php'?'active':'' ?>"><i class="fas fa-users"></i> Data Petugas</a></li>
    <?php else: ?>
    <li><a href="aktivasi.php" class="<?= $current==='aktivasi.php'?'active':'' ?>"><i class="fas fa-play-circle"></i> Aktivasi Lelang</a></li>
    <?php endif; ?>
    <li><a href="laporan.php" class="<?= $current==='laporan.php'?'active':'' ?>"><i class="fas fa-chart-bar"></i> Laporan</a></li>
  </ul>
  <div class="mn-right">
    <div class="mn-user">
      <div class="mn-avatar" style="background:var(--ink);color:var(--gold-l);border-color:rgba(184,134,11,.3)"><?= $initial ?></div>
    </div>
    <a href="../logout.php" class="mn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <button class="mn-toggler" id="mn-toggler" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
<div class="page-shell">
<div class="page-inner">
