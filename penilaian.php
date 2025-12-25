<?php
include 'components/head.php';
include 'config/database.php';
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Penilaian Mahasiswa</h4>

<div class="card">
  <div class="card-body">

    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr class="text-center">
          <th>No</th>
          <th>Nama Mahasiswa</th>
          <th>Jurusan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>

      <?php
      $no=1;
      $q=mysqli_query($conn,"
        SELECT m.*, p.id AS nilai_id
        FROM mahasiswa m
        LEFT JOIN penilaian_mahasiswa p
        ON m.id = p.mahasiswa_id
        ORDER BY m.nama ASC
      ");
      while($m=mysqli_fetch_assoc($q)):
      ?>

        <tr>
          <td class="text-center"><?= $no++ ?></td>
          <td><?= $m['nama'] ?></td>
          <td><?= $m['jurusan'] ?></td>
          <td class="text-center">
            <?php if($m['nilai_id']): ?>
              <a href="input_nilai.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-sm">
                Edit Nilai
              </a>
            <?php else: ?>
              <a href="input_nilai.php?id=<?= $m['id'] ?>" class="btn btn-primary btn-sm">
                Input Nilai
              </a>
            <?php endif; ?>
          </td>
        </tr>

      <?php endwhile; ?>

      </tbody>
    </table>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
