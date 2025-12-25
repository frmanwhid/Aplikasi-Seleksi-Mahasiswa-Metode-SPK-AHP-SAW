<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
include 'config/database.php';

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $email        = $_POST['email'];
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $confirm      = $_POST['confirm_password'];

    if (!$nama_lengkap || !$email || !$username || !$password || !$confirm) {
        $error = "Semua field wajib diisi!";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi password tidak sesuai!";
    } else {
        $cek = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $cek->bind_param("ss", $username, $email);
        $cek->execute();

        if ($cek->get_result()->num_rows > 0) {
            $error = "Username atau email sudah digunakan!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare(
                "INSERT INTO users (nama_lengkap,email,username,password)
                 VALUES (?,?,?,?)"
            );
            $stmt->bind_param("ssss",$nama_lengkap,$email,$username,$hash);
            $stmt->execute();
            $success = "Registrasi berhasil, silakan login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register | SPK Seleksi Mahasiswa</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">

<style>
body{
    font-family:'Inter','Segoe UI',sans-serif;
    background:#f4f6fb;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
      opacity: 1;
  transition: opacity 0.35s ease;
}

body.fade-out{
  opacity: 0;
}
/* CARD */
.register-card{
    width:100%;
    max-width:720px;
    background:#fff;
    border-radius:14px;
    padding:35px 40px;
    box-shadow:0 18px 45px rgba(0,0,0,.08);
}

/* HEADER */
.register-header{
    display:flex;
    align-items:center;
    margin-bottom:25px;
}
.register-header i{
    font-size:36px;
    color:#2563eb;
    margin-right:15px;
}
.register-header h2{
    margin:0;
    font-size:22px;
    font-weight:700;
    color:#4154f1;
}
.register-header span{
    font-size:13px;
    color:#6b7280;
}

/* GRID FORM */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

/* FULL WIDTH */
.form-full{
    grid-column:1 / 3;
}

label{
    font-size:13px;
    font-weight:600;
    color:#374151;
}

.form-control{
    height:44px;
    border-radius:10px;
    border:1.7px solid #e5e7eb;
    font-size:14px;
}

.form-control:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,.15);
}

/* BUTTON */
.btn-register{
    margin-top:25px;
    width:100%;
    height:46px;
    border-radius:10px;
    background:#2563eb;
    color:#fff;
    font-weight:600;
    border:none;
}

.btn-register:hover{
    background:#1e40af;
}

/* FOOTER */
.register-footer{
  text-align: center;
  margin-top: 20px;
  font-size: 13px;
  color: #6b7280;
}

.register-footer a{
  color: #2563eb;
  font-weight: 500;
  text-decoration: none;
  position: relative;
  transition: color 0.25s ease, transform 0.2s ease;
}

.register-footer a:hover{
  color: #1e40af;
  transform: translateY(-1px);
}

/* underline animasi */
.register-footer a::after{
  content: "";
  position: absolute;
  left: 0;
  bottom: -2px;
  width: 0;
  height: 1px;
  background-color: #2563eb;
  transition: width 0.25s ease;
}

.register-footer a:hover::after{
  width: 100%;
}


/* ALERT */
.alert{
    border-radius:10px;
    font-size:13px;
}

/* RESPONSIVE */
@media(max-width:768px){
    .register-card{
        padding:30px;
    }
    .form-grid{
        grid-template-columns:1fr;
    }
    .form-full{
        grid-column:auto;
    }
}
</style>
</head>

<body>

<div class="register-card">

    <div class="register-header">
        <i class="fas fa-user-graduate"></i>
        <div>
            <h2>SPK Seleksi Mahasiswa</h2>
            <span>Registrasi akun baru</span>
        </div>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-grid">

            <div>
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div>
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div>
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-full">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>

        </div>

        <button type="submit" name="register" class="btn-register">
            Daftar
        </button>
    </form>

    <div class="register-footer">
        Sudah punya akun? <a href="login.php" class="smooth-link">Login</a>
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
