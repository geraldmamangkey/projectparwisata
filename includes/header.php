
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Informatika × Pariwisata (Secure)</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body>
<?php include 'includes/sidebar.php'; ?>
<div class="main-content">
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Informatika × Pariwisata</a>
    <div class="d-flex ms-auto align-items-center">
      <?php if(isset($_SESSION['user'])): ?>
        <span class="me-3">Hai, <?php echo htmlspecialchars($_SESSION['user']); ?></span>
        <a class="btn btn-outline-secondary btn-sm" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
      <?php else: ?>
        <a class="btn btn-primary btn-sm me-2" href="login.php">Login</a>
        <a class="btn btn-success btn-sm" href="register.php">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container-fluid p-4">
