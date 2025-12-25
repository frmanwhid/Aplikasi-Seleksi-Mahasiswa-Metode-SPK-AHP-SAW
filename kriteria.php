<?php
session_start();
include 'components/head.php';
include 'config/database.php';
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Data Kriteria</h4>

<div class="card">
  <div class="card-body">

    <!-- Tombol Tambah -->
    <div class="d-flex justify-content-end mb-3">
      <a href="tambah_kriteria.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah
      </a>
    </div>

    <!-- Tabel -->
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr class="text-center">
          <th>No</th>
          <th>Kode</th>
          <th>Kriteria</th>
          <th>Tipe</th>
          <th>Cara Penilaian</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $q = mysqli_query($conn, "SELECT * FROM kriteria");
        while ($d = mysqli_fetch_assoc($q)) {
        ?>
        <tr>
          <td class="text-center"><?= $no++ ?></td>
          <td><?= $d['kode_kriteria'] ?></td>
          <td><?= $d['nama_kriteria'] ?></td>
          <td class="text-center">
            <span class="badge <?= $d['tipe']=='benefit'?'bg-success':'bg-danger' ?>">
              <?= ucfirst($d['tipe']) ?>
            </span>
          </td>
          <td class="text-center"><?= $d['cara_penilaian'] ?></td>
          <td class="text-center">

            <!-- Edit -->
            <a href="edit_kriteria.php?id=<?= $d['id'] ?>"
               class="btn btn-warning btn-sm">
              <img width="16" height="16"
                   src="https://img.icons8.com/tiny-glyph/16/FFFFFF/create-new.png"/>
            </a>

            <!-- Hapus -->
            <a href="hapus_kriteria.php?id=<?= $d['id'] ?>"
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
