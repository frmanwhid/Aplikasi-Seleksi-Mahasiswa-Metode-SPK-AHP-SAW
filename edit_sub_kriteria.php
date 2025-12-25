<?php
include 'components/head.php';
include 'config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM sub_kriteria WHERE id='$id'")
);

if(isset($_POST['update'])){
  mysqli_query($conn,"UPDATE sub_kriteria SET
    nama_subkriteria='$_POST[nama]',
    nilai='$_POST[nilai]'
    WHERE id='$id'
  ");

  header("Location: sub_kriteria.php");
  exit;
}
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-1">Edit Sub Kriteria</h4>
<small class="text-muted">Kriteria : <?= $data['kriteria'] ?></small>

<div class="card mt-3">
  <div class="card-body">

    <form method="post">
      <div class="row">

        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Sub Kriteria</label>
          <input type="text" name="nama"
                 value="<?= $data['nama_subkriteria'] ?>"
                 class="form-control" required>
        </div>

        <div class="col-md-6 mb-4">
          <label class="form-label">Nilai</label>
          <input type="number" name="nilai"
                 value="<?= $data['nilai'] ?>"
                 class="form-control" required>
        </div>

      </div>

      <button class="btn btn-warning" name="update">
        Update
      </button>
      <a href="sub_kriteria.php" class="btn btn-secondary">
        Batal
      </a>
    </form>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
