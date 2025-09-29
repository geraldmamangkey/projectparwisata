
<?php
session_start();
include 'includes/db.php';
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if($row = mysqli_fetch_assoc($res)){
        if(!empty($row['password']) && password_verify($pass, $row['password'])){
            if($row['email_verified'] == 0){
                $error = 'Email belum terverifikasi. Periksa email Anda.';
            } else {
                $_SESSION['user'] = $row['nama'];
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = $row['role'];
                header('Location: index.php'); exit;
            }
        } else {
            $error = 'Email atau password salah.';
        }
    } else {
        $error = 'Akun tidak ditemukan.';
    }
}
include 'includes/header.php';
$google_auth_url = 'google-signin-placeholder';
?>
<h2>Login</h2>
<?php if(isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="post" style="max-width:420px;">
  <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
  <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
  <button class="btn btn-primary" name="login">Login</button>
  <a href="register.php" class="btn btn-link">Daftar</a>
  <a href="forgot.php" class="btn btn-link">Lupa Password</a>
</form>
<hr>
<p>Atau masuk dengan Google:</p>
<a class="btn btn-outline-danger" href="google-auth.php"><i class="fa fa-google"></i> Sign in with Google</a>
<?php include 'includes/footer.php'; ?>
