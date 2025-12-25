<?php
include 'components/head.php';
include 'config/database.php';

// Hitung data
$jml_kriteria   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM kriteria"))[0];
$jml_mahasiswa  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM mahasiswa"))[0];
$jml_hasil      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM penilaian_mahasiswa"))[0];
$jml_user       = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
?>
<body>

<?php include 'components/sidebar.php'; ?>

<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Dashboard</h4>

<div class="card mb-4">
  <div class="card-body">
    <h5>Hi, Admin 👋</h5>
    <p>
      Selamat datang di sistem pendukung keputusan seleksi mahasiswa
      menggunakan metode <b>AHP</b> dan <b>SAW</b>.
    </p>
  </div>
</div>

<div class="row">
  <div class="col-md-3">
    <div class="stat-card">
      <div class="icon bg-primary"><i class="fa fa-list"></i></div>
      <div>
        <small>Kriteria</small>
        <h4><?= $jml_kriteria ?></h4>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="stat-card">
      <div class="icon bg-success"><i class="fa fa-user-graduate"></i></div>
      <div>
        <small>Mahasiswa</small>
        <h4><?= $jml_mahasiswa ?></h4>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="stat-card">
      <div class="icon bg-warning"><i class="fa fa-chart-line"></i></div>
      <div>
        <small>Hasil Seleksi</small>
        <h4><?= $jml_hasil ?></h4>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="stat-card">
      <div class="icon bg-danger"><i class="fa fa-users"></i></div>
      <div>
        <small>User</small>
        <h4><?= $jml_user ?></h4>
      </div>
    </div>
  </div>
</div>
<div class="card mt-4">
  <div class="card-header">
    <strong>Statistik Data</strong>
  </div>
  <div class="card-body">
    <canvas id="dashboardChart" height="120"></canvas>
  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
