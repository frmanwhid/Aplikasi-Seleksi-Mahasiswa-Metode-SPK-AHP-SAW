<?php
session_start();
include 'components/head.php';
include 'config/database.php';

$kriteria = $_GET['kriteria'];

if(isset($_POST['simpan'])){
  mysqli_query($conn,"INSERT INTO sub_kriteria 
    (kriteria,nama_subkriteria,nilai)
    VALUES (
      '$kriteria',
      '$_POST[nama]',
      '$_POST[nilai]'
    )
  ");

  header("Location: sub_kriteria.php");
  exit;
}
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-1">Tambah Sub Kriteria</h4>
<small class="text-muted">Kriteria : <?= $kriteria ?></small>

<div class="card mt-3">
  <div class="card-body">

    <form method="post">
      <div class="row">

        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Sub Kriteria</label>
          <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="col-md-6 mb-4">
          <label class="form-label">Nilai</label>
          <input type="number" name="nilai" class="form-control" required>
        </div>

      </div>

      <button class="btn btn-success" name="simpan">
        Simpan
      </button>
      <a href="sub_kriteria.php" class="btn btn-secondary">
        Kembali
      </a>
    </form>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
