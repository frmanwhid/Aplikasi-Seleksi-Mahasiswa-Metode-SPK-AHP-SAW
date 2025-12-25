<?php
session_start();
include 'config/database.php';

if(isset($_POST['simpan'])){
  mysqli_query($conn,"INSERT INTO kriteria
    (kode_kriteria,nama_kriteria,tipe,cara_penilaian) VALUES (
    '$_POST[kode]',
    '$_POST[nama]',
    '$_POST[tipe]',
    '$_POST[cara]'
  )");

  $_SESSION['success'] = "Data kriteria berhasil disimpan";
  header("Location: kriteria.php");
  exit;
}

include 'components/head.php';
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-1">Tambah Data Kriteria</h4>
<small class="text-muted">Home / Tambah Data Kriteria</small>

<div class="card mt-3">
  <div class="card-body">

    <h6 class="mb-4">Tambah Data Kriteria</h6>

    <form method="post">
      <div class="row">

        <!-- KIRI -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Kode Kriteria</label>
          <input type="text" name="kode" class="form-control"
                 placeholder="Contoh: C1" required>
        </div>

        <!-- KANAN -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Kriteria</label>
          <input type="text" name="nama" class="form-control"
                 placeholder="Masukkan kriteria" required>
        </div>

        <!-- KIRI -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Tipe</label>
          <select name="tipe" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="benefit">Benefit</option>
            <option value="cost">Cost</option>
          </select>
        </div>

        <!-- KANAN -->
        <div class="col-md-6 mb-4">
          <label class="form-label">Cara Penilaian</label>
          <input type="text" name="cara" class="form-control"
                 placeholder="Contoh: Skala / Range" required>
        </div>

      </div>

      <button type="submit" name="simpan" class="btn btn-success">
        <i class="bi bi-check-square"></i> Simpan
      </button>
      <a href="kriteria.php" class="btn btn-info text-white">
        Kembali
      </a>
    </form>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
