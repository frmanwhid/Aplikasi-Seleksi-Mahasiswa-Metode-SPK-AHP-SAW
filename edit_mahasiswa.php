<?php
include 'components/head.php';
include 'config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM mahasiswa WHERE id='$id'")
);

if(isset($_POST['update'])){
  mysqli_query($conn,"UPDATE mahasiswa SET
    nim='$_POST[nim]',
    nama='$_POST[nama]',
    jurusan='$_POST[jurusan]',
    tahun_masuk='$_POST[tahun_masuk]'
    WHERE id='$id'
  ");
  header("Location: mahasiswa.php");
  exit;
}
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<!-- Judul -->
<h4 class="mb-1">Edit Data Mahasiswa</h4>
<small class="text-muted">Home / Edit Data Mahasiswa</small>

<div class="card mt-3">
  <div class="card-body">

    <h6 class="mb-4">Edit Data Mahasiswa</h6>

    <form method="post">
      <div class="row">

        <!-- KIRI -->
        <div class="col-md-6 mb-3">
          <label class="form-label">NIM</label>
          <input type="text" name="nim" class="form-control"
                 value="<?= $data['nim'] ?>" required>
        </div>

        <!-- KANAN -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Mahasiswa</label>
          <input type="text" name="nama" class="form-control"
                 value="<?= $data['nama'] ?>" required>
        </div>

        <!-- KIRI -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Jurusan</label>
          <input type="text" name="jurusan" class="form-control"
                 value="<?= $data['jurusan'] ?>" required>
        </div>

        <!-- KANAN -->
        <div class="col-md-6 mb-4">
          <label class="form-label">Tahun Masuk</label>
          <select name="tahun_masuk" class="form-select" required>
            <?php
            for($i=date('Y'); $i>=2015; $i--){
              $selected = ($data['tahun_masuk']==$i) ? 'selected' : '';
              echo "<option value='$i' $selected>$i</option>";
            }
            ?>
          </select>
        </div>

      </div>

      <!-- Tombol -->
      <button type="submit" name="update" class="btn btn-warning">
        <i class="bi bi-pencil-square"></i> Update
      </button>
      <a href="mahasiswa.php" class="btn btn-info text-white">
        Batal
      </a>
    </form>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
