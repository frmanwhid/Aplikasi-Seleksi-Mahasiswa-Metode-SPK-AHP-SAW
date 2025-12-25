<?php
include 'components/head.php';
include 'config/database.php';
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Data Sub Kriteria</h4>

<?php
function tampilTabel($conn, $judul){
?>
<div class="card mb-4">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="mb-0">Kriteria : <?= $judul ?></h6>
      <a href="tambah_sub_kriteria.php?kriteria=<?= urlencode($judul) ?>" 
         class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Tambah
      </a>
    </div>

    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr class="text-center">
          <th>No</th>
          <th>Nama Subkriteria</th>
          <th>Nilai</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $q = mysqli_query($conn,
          "SELECT * FROM sub_kriteria WHERE kriteria='$judul'"
        );
        if(mysqli_num_rows($q) == 0){
          echo "<tr>
                  <td colspan='4' class='text-center text-muted'>
                    Belum ada data
                  </td>
                </tr>";
        }
        while($d = mysqli_fetch_assoc($q)){
        ?>
        <tr>
          <td class="text-center"><?= $no++ ?></td>
          <td><?= $d['nama_subkriteria'] ?></td>
          <td class="text-center"><?= $d['nilai'] ?></td>
          <td class="text-center">
            <a href="edit_sub_kriteria.php?id=<?= $d['id'] ?>" 
               class="btn btn-warning btn-sm">
              <img width="16" height="16"
                   src="https://img.icons8.com/tiny-glyph/16/FFFFFF/create-new.png"/>
            </a>
            <a href="hapus_sub_kriteria.php?id=<?= $d['id'] ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus data ini?')">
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
<?php } ?>

<?php
tampilTabel($conn, "Masa Studi");
tampilTabel($conn, "Prestasi Non Akademik");
tampilTabel($conn, "Keterlibatan Organisasi");
?>

<?php include 'components/footer.php'; ?>
</div>
</body>
