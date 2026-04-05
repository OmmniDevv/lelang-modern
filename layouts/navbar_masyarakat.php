<?php
session_start();
if ($_SESSION['status'] != "login") {
  header("location:../login_masyarakat.php?info=login");
  exit;
}
$username = htmlspecialchars($_SESSION['username'] ?? '');
$initial = strtoupper(substr($username, 0, 1));
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="mn-nav">
  <a href="index.php" class="mn-brand">
    Pelelangan<span>Daring</span>
    <span class="mn-brand-badge">Peserta</span>
  </a>
  <ul class="mn-links" id="mn-links">
    <li><a href="index.php" class="<?= $current==='index.php'?'active':'' ?>"><i class="fas fa-home"></i> Beranda</a></li>
    <li><a href="penawaran.php" class="<?= $current==='penawaran.php'?'active':'' ?>"><i class="fas fa-gavel"></i> Penawaran</a></li>
  </ul>
  <div class="mn-right">
    <div class="mn-user">
      <div class="mn-avatar"><?= $initial ?></div>
      <span style="display:none;font-size:.82rem;font-weight:500;color:var(--ink-s)" class="mn-username"><?= $username ?></span>
    </div>
    <a href="../logout.php" class="mn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    <button class="mn-toggler" id="mn-toggler" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
<div class="page-shell">
<div class="page-inner">
