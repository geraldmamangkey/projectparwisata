
<?php if(session_status()===PHP_SESSION_NONE) session_start(); ?>
<link href="assets/css/style.css" rel="stylesheet">
<div class="sidebar bg-dark text-white p-3">
  <div class="logo mb-3"><i class="fa fa-umbrella-beach"></i> <strong>Informatika × Pariwisata</strong></div>
  <div class="profile mb-3">
    <?php if(isset($_SESSION['user'])): ?>
      <div class="mb-1"><i class="fa fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user']); ?></div>
      <div class="small text-muted">Role: <?php echo isset($_SESSION['role'])?htmlspecialchars($_SESSION['role']):'pengunjung'; ?></div>
    <?php else: ?>
      <div><a href="login.php" class="text-white">Login</a></div>
    <?php endif; ?>
  </div>
  <a class="d-block py-2" href="index.php"><i class="fa fa-home me-2"></i>Dashboard</a>
  <a class="d-block py-2" href="profile.php"><i class="fa fa-user me-2"></i>Profil</a>
  <a class="d-block py-2" href="kuliner_list.php"><i class="fa fa-utensils me-2"></i>Kuliner UMKM</a>
  <a class="d-block py-2" href="cenderamata_list.php"><i class="fa fa-gift me-2"></i>Cenderamata</a>
  <a class="d-block py-2" href="pariwisata_list.php"><i class="fa fa-map-marked-alt me-2"></i>Pariwisata</a>
  <a class="d-block py-2" href="settings.php"><i class="fa fa-cog me-2"></i>Setting</a>
  <a class="d-block py-2 text-danger" href="logout.php"><i class="fa fa-sign-out-alt me-2"></i>Logout</a>
</div>
