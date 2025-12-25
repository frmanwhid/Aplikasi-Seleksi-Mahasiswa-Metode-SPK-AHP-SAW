<?php
include 'check_login.php';
include 'config/database.php';
include 'components/head.php';



$success = '';
$error = '';
$user_id = $_SESSION['user_id'];

// Ambil data user
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Update Profile
if (isset($_POST['update_profile'])) {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    
    if (empty($nama_lengkap) || empty($email)) {
        $error = "Nama lengkap dan email harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // Cek apakah email sudah digunakan user lain
        $sql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Email sudah digunakan oleh user lain!";
        } else {
            $sql = "UPDATE users SET nama_lengkap = ?, email = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $nama_lengkap, $email, $user_id);
            
            if ($stmt->execute()) {
                $_SESSION['nama_lengkap'] = $nama_lengkap;
                $user['nama_lengkap'] = $nama_lengkap;
                $user['email'] = $email;
                $success = "Profile berhasil diupdate!";
            } else {
                $error = "Terjadi kesalahan saat update profile!";
            }
        }
    }
}

// Update Password
if (isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Semua field password harus diisi!";
    } elseif (strlen($new_password) < 6) {
        $error = "Password baru minimal 6 karakter!";
    } elseif ($new_password !== $confirm_password) {
        $error = "Password baru dan konfirmasi tidak sama!";
    } else {
        // Verifikasi password lama
        if (password_verify($current_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            $sql = "UPDATE users SET password = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $hashed_password, $user_id);
            
            if ($stmt->execute()) {
                $success = "Password berhasil diubah!";
            } else {
                $error = "Terjadi kesalahan saat mengubah password!";
            }
        } else {
            $error = "Password lama tidak sesuai!";
        }
    }
}

?>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-1">Profile Pengguna</h4>
<small class="text-muted">Home / Profile</small>

<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show mt-3">
  <?= $success ?>
  <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show mt-3">
  <?= $error ?>
  <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row mt-4">

  <!-- PROFILE CARD -->
  <div class="col-md-4">
    <div class="card profile-card text-center">
      <div class="card-body">
        <i class="bi bi-person-circle text-primary profile-icon"></i>
        <h5 class="mt-3 mb-1"><?= htmlspecialchars($user['nama_lengkap']) ?></h5>
        <div class="text-muted small">@<?= htmlspecialchars($user['username']) ?></div>
        <div class="text-muted small"><?= htmlspecialchars($user['email']) ?></div>
        <hr>
        <small class="text-muted">
          Bergabung sejak<br>
          <?= date('d F Y', strtotime($user['created_at'])) ?>
        </small>
      </div>
    </div>
  </div>

  <!-- FORM -->
  <div class="col-md-8">

    <!-- EDIT PROFILE -->
    <div class="card mb-4">
      <div class="card-header card-header-clean">
        Edit Profile
      </div>
      <div class="card-body">
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" value="<?= $user['username'] ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" value="<?= $user['nama_lengkap'] ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
          </div>
          <button name="update_profile" class="btn btn-primary">
            Update Profile
          </button>
        </form>
      </div>
    </div>

    <!-- PASSWORD -->
    <div class="card">
      <div class="card-header card-header-clean">
        Ubah Password
      </div>
      <div class="card-body">
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Password Lama</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password" name="new_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
          </div>
          <button name="update_password" class="btn btn-outline-primary">
            Ubah Password
          </button>
        </form>
      </div>
    </div>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>



    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
<style>
/* CARD */
.card {
  border: 1px solid #e9ecef;
  border-radius: 8px;
  background-color: #fff;
}

.card-header-clean {
  background: #f8f9fa;
  border-bottom: 1px solid #e9ecef;
  font-weight: 600;
  color: #0d6efd;
}

/* PROFILE */
.profile-card {
  border-top: 4px solid #0d6efd;
}

.profile-icon {
  font-size: 90px;
}

/* FORM */
.form-label {
  font-weight: 500;
}

.form-control {
  border-radius: 6px;
}

.form-control:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.1rem rgba(13,110,253,.15);
}

/* BUTTON */
.btn {
  border-radius: 6px;
}

.btn-primary {
  background-color: #0d6efd;
  border: none;
}

.btn-outline-primary {
  border-color: #0d6efd;
  color: #0d6efd;
}

.btn-outline-primary:hover {
  background-color: #0d6efd;
  color: #fff;
}
</style>

</body>
</html>