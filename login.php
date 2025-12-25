<?php
session_start();

// Jika sudah login, redirect ke index
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'config/database.php';

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK AHP & SAW</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">

    <style>
body{
  background:#f8fafc;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  font-family:'Segoe UI',sans-serif;
  opacity: 1;
  transition: opacity 0.35s ease;
}

body.fade-out{
  opacity: 0;
}

.login-card{
  width:100%;
  max-width:420px;
  background:#fff;
  border-radius:14px;
  padding:35px;
  box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.login-header{
  text-align:center;
  margin-bottom:30px;
}

.login-header i{
  font-size:48px;
  color:#2563eb;
  margin-bottom:10px;
}

.login-header h4{
  font-weight:700;
  margin-bottom:4px;
  color: #4154f1;
}

.login-header small{
  color:#6b7280;
}

.form-control{
  height:45px;
  border-radius:8px;
}

.form-control:focus{
  border-color:#2563eb;
  box-shadow:0 0 0 .15rem rgba(37,99,235,.25);
}

.btn-login{
  background:#2563eb;
  color: white;
  border:none;
  height:45px;
  border-radius:8px;
  font-weight:500;
}

.btn-login i{
  color:white;
}

.btn-login:hover{
  background:#1d4ed8;
  color: white;
}

.footer-text{
  text-align: center;
  margin-top: 20px;
  font-size: 13px;
  color: #6b7280;
}

.footer-text a{
  color: #2563eb;
  font-weight: 500;
  text-decoration: none;
  position: relative;
  transition: color 0.25s ease, transform 0.2s ease;
}

.footer-text a:hover{
  color: #1e40af;
  transform: translateY(-1px);
}

/* underline animasi */
.footer-text a::after{
  content: "";
  position: absolute;
  left: 0;
  bottom: -2px;
  width: 0;
  height: 1px;
  background-color: #2563eb;
  transition: width 0.25s ease;
}

.footer-text a:hover::after{
  width: 100%;
}

</style>
</head>

<body>

<div class="login-card">

  <div class="login-header">
    <i class="fas fa-graduation-cap"></i>
    <h4>SPK Seleksi Mahasiswa</h4>
    <small>Metode AHP & SAW</small>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle"></i> <?= $error ?>
    </div>
  <?php endif; ?>

  <form method="POST">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
    </div>

    <button name="login" class="btn btn-login btn-block">
      <i class="fas fa-sign-in-alt"></i> Login
    </button>
  </form>

  <div class="footer-text">
    Belum punya akun? <a href="register.php" class="smooth-link">Daftar</a>
  </div>

</div>

<script>
  document.querySelectorAll('.smooth-link').forEach(link => {
    link.addEventListener('click', function(e){
      e.preventDefault();
      const target = this.href;
      document.body.classList.add('fade-out');

      setTimeout(() => {
        window.location.href = target;
      }, 300);
    });
  });
</script>


</body>
</html>