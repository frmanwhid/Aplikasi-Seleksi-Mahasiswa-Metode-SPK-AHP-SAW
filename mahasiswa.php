<?php
session_start();
include 'components/head.php';
include 'config/database.php';
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Data Mahasiswa</h4>

<!-- ✅ NOTIFIKASI -->
<?php if(isset($_SESSION['success'])) { ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= $_SESSION['success']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php unset($_SESSION['success']); } ?>

<div class="card">
  <div class="card-body">

    <!-- Tombol Tambah -->
    <div class="d-flex justify-content-end mb-3">
      <a href="tambah_mahasiswa.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah
      </a>
    </div>

    <!-- Tabel -->
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr class="text-center">
          <th>No</th>
          <th>NIM</th>
          <th>Nama Mahasiswa</th>
          <th>Jurusan</th>
          <th>Tahun Masuk</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM mahasiswa");
        while ($d = mysqli_fetch_assoc($q)) {
        ?>
        <tr>
          <td class="text-center"><?= $no++ ?></td>
          <td><?= $d['nim'] ?></td>
          <td><?= $d['nama'] ?></td>
          <td><?= $d['jurusan'] ?></td>
          <td class="text-center"><?= $d['tahun_masuk'] ?></td>
          <td class="text-center">

            <!-- Edit -->
            <a href="edit_mahasiswa.php?id=<?= $d['id'] ?>" 
               class="btn btn-warning btn-sm">
              <img width="16" height="16"
                   src="https://img.icons8.com/tiny-glyph/16/FFFFFF/create-new.png"/>
            </a>

            <!-- Hapus -->
            <a href="hapus_mahasiswa.php?id=<?= $d['id'] ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin ingin menghapus data ini?')">
              <img width="16" height="16"
                   src="https://img.icons8.com/material-sharp/24/FFFFFF/filled-trash.png"/>
            </a>

          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
