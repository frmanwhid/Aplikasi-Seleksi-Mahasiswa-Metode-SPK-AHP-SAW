<?php
session_start();
include 'components/head.php';
include 'config/database.php';

if(isset($_POST['simpan'])){
  mysqli_query($conn,"INSERT INTO mahasiswa 
    (nim,nama,jurusan,tahun_masuk) VALUES (
    '$_POST[nim]',
    '$_POST[nama]',
    '$_POST[jurusan]',
    '$_POST[tahun_masuk]'
  )");

  $_SESSION['success'] = "Data mahasiswa berhasil disimpan";
  header("Location: mahasiswa.php");
  exit;
}

?>
<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<!-- Judul -->
<h4 class="mb-1">Tambah Data Mahasiswa</h4>
<small class="text-muted">Home / Tambah Data Mahasiswa</small>

<div class="card mt-3">
  <div class="card-body">

    <h6 class="mb-4">Tambah Data Mahasiswa</h6>

    <form method="post">
      <div class="row">

        <!-- KIRI -->
        <div class="col-md-6 mb-3">
          <label class="form-label">NIM</label>
          <input type="text" name="nim" class="form-control" placeholder="Masukan NIM" required>
        </div>

        <!-- KANAN -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Nama Mahasiswa</label>
          <input type="text" name="nama" class="form-control" placeholder="Masukan mahasiswa" required>
        </div>

        <!-- KIRI -->
        <div class="col-md-6 mb-3">
          <label class="form-label">Jurusan</label>
          <input type="text" name="jurusan" class="form-control" placeholder="Masukan jurusan" required>
        </div>

        <!-- KANAN -->
        <div class="col-md-6 mb-4">
          <label class="form-label">Tahun Masuk</label>
          <select name="tahun_masuk" class="form-select" required>
            <option value="">-- Pilih --</option>
            <?php
            for($i=date('Y'); $i>=2015; $i--){
              echo "<option value='$i'>$i</option>";
            }
            ?>
          </select>
        </div>

      </div>

      <!-- Tombol -->
      <button type="submit" name="simpan" class="btn btn-success">
  <i class="bi bi-check-square"></i> Simpan
</button>

      <a href="mahasiswa.php" class="btn btn-info text-white">
        Kembali
      </a>
    </form>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>