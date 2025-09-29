
<?php include 'includes/db.php'; $token = $_GET['token'] ?? ''; if(isset($_POST['reset'])){ $token = mysqli_real_escape_string($conn,$_POST['token']); $new = $_POST['new_password']; $res = mysqli_query($conn, "SELECT * FROM users WHERE reset_token='$token' LIMIT 1"); if($row = mysqli_fetch_assoc($res)){ mysqli_query($conn, "UPDATE users SET password='".password_hash($new,PASSWORD_DEFAULT)."', reset_token=NULL WHERE id=".$row['id']); $msg='Password direset.'; } else $err='Token tidak valid.'; } include 'includes/header.php'; ?>
<h2>Reset Password</h2>
<?php if(isset($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
<?php if(isset($err)): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>"><div class="mb-3"><label>Password Baru</label><input type="password" name="new_password" class="form-control" required></div><button class="btn btn-success" name="reset">Reset</button></form>
<?php include 'includes/footer.php'; ?>
