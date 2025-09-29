
<?php include 'includes/db.php'; $token = $_GET['token'] ?? ''; if($token){ $tok = mysqli_real_escape_string($conn,$token); $res = mysqli_query($conn, "SELECT * FROM users WHERE verify_token='$tok' LIMIT 1"); if($row = mysqli_fetch_assoc($res)){ mysqli_query($conn, "UPDATE users SET email_verified=1, verify_token=NULL WHERE id=".$row['id']); $msg='Verifikasi berhasil.'; } else $msg='Token tidak valid.'; } else $msg='Token kosong.'; ?>
<!doctype html><html><body><p><?php echo $msg; ?></p><p><a href="login.php">Ke login</a></p></body></html>
