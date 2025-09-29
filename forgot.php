
<?php include 'includes/db.php'; if(isset($_POST['send'])){ $email = mysqli_real_escape_string($conn,$_POST['email']); $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1"); if($row = mysqli_fetch_assoc($res)){ $token = bin2hex(random_bytes(16)); mysqli_query($conn, "UPDATE users SET reset_token='$token' WHERE id=".$row['id']); $msg='Link reset disiapkan (config SMTP needed). Token: '.$token; } else $err='Email tidak terdaftar.'; } include 'includes/header.php'; ?>
<h2>Lupa Password</h2>
<?php if(isset($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
<?php if(isset($err)): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div><button class="btn btn-primary" name="send">Kirim</button></form>
<?php include 'includes/footer.php'; ?>
