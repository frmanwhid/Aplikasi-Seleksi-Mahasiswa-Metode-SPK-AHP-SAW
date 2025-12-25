<?php
session_start();
include 'config/database.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM kriteria WHERE id='$id'")
);

if(isset($_POST['update'])){
  mysqli_query($conn,"UPDATE kriteria SET
    kode_kriteria='$_POST[kode]',
    nama_kriteria='$_POST[nama]',
    tipe='$_POST[tipe]',
    cara_penilaian='$_POST[cara]'
    WHERE id='$id'
  ");

  $_SESSION['success'] = "Data kriteria berhasil diperbarui";
  header("Location: kriteria.php");
  exit;
}

include 'components/head.php';
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-1">Edit Data Kriteria</h4>
<small class="text-muted">Home / Edit Data Kriteria</small>

<div class="card mt-3">
  <div class="card-body">

    <h6 class="mb-4">Edit Data Kriteria</h6>

    <form method="post">
      <div class="row">

        <div class="col-md-6 mb-3">
          <label class="form-label">Kode Kriteria</label>
          <input type="text" name="kode" class="form-control"
                 value="<?= $data['kode_kriteria'] ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Kriteria</label>
          <input type="text" name="nama" class="form-control"
                 value="<?= $data['nama_kriteria'] ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Tipe</label>
          <select name="tipe" class="form-select" required>
            <option value="benefit" <?= $data['tipe']=='benefit'?'selected':'' ?>>Benefit</option>
            <option value="cost" <?= $data['tipe']=='cost'?'selected':'' ?>>Cost</option>
          </select>
        </div>

        <div class="col-md-6 mb-4">
          <label class="form-label">Cara Penilaian</label>
          <input type="text" name="cara" class="form-control"
                 value="<?= $data['cara_penilaian'] ?>" required>
        </div>

      </div>

      <button type="submit" name="update" class="btn btn-warning">
        <i class="bi bi-pencil-square"></i> Update
      </button>
      <a href="kriteria.php" class="btn btn-info text-white">
        Batal
      </a>
    </form>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
