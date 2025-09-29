
<?php
include 'includes/db.php';
if(isset($_POST['register'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass_raw = $_POST['password'];
    $pass = password_hash($pass_raw, PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(16));
    $sql = "INSERT INTO users (nama,email,password,verify_token,email_verified) VALUES ('$nama','$email','$pass','$token', 0)";
    if(mysqli_query($conn, $sql)){
        $success = 'Akun terdaftar. Link verifikasi akan dikirim (konfigurasi SMTP diperlukan). Token: '.$token;
    } else {
        $error = mysqli_error($conn);
    }
}
include 'includes/header.php';
?>
<h2>Daftar Akun</h2>
<?php if(isset($success)): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if(isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="post" style="max-width:540px;">
  <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
  <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
  <button type="submit" name="register" class="btn btn-success">Daftar</button>
</form>
<?php include 'includes/footer.php'; ?>
