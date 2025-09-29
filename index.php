<?php session_start(); if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; } include 'includes/header.php'; ?>
<h1>Dashboard (Secure)</h1>
<p>Selamat datang, <?php echo htmlspecialchars($_SESSION['user']); ?></p>
<?php include 'includes/footer.php'; ?>