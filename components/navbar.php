<?php
// Pastikan session sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand navbar-light topbar">
  <div class="container-fluid">
    <button class="btn btn-link d-md-none rounded-circle me-3">
      <i class="fa fa-bars"></i>
    </button>

    <span class="navbar-brand fw-semibold">
      Sistem Pendukung Keputusan
    </span>

   <ul class="navbar-nav ms-auto">
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
        <i class="fa fa-user-circle fs-4 me-2"></i>
        <span><?= isset($_SESSION['nama_lengkap']) ? htmlspecialchars($_SESSION['username']) : 'User' ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
        <li>
            <a class="dropdown-item" href="profile.php">
            <i class="fa fa-user me-2"></i> Profil
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-danger" href="logout.php">
            <i class="fa fa-sign-out-alt me-2"></i> Logout
            </a>
        </li>
        </ul>
    </li>
    </ul>
  </div>
</nav>
