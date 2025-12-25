<?php
include 'components/head.php';
include 'config/database.php';

$id = $_GET['id'];

// data mahasiswa
$m = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM mahasiswa WHERE id=$id")
);

// cek nilai
$nilai = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM penilaian_mahasiswa WHERE mahasiswa_id=$id")
);

// simpan
if(isset($_POST['simpan'])){
  if($nilai){
    mysqli_query($conn,"
      UPDATE penilaian_mahasiswa SET
        ipk='$_POST[ipk]',
        masa_studi='$_POST[masa_studi]',
        toefl='$_POST[toefl]',
        prestasi_non_akademik='$_POST[prestasi]',
        keterlibatan_pengurus='$_POST[pengurus]'
      WHERE mahasiswa_id=$id
    ");
  }else{
    mysqli_query($conn,"
      INSERT INTO penilaian_mahasiswa
      (mahasiswa_id, ipk, masa_studi, toefl, prestasi_non_akademik, keterlibatan_pengurus)
      VALUES (
        $id,
        '$_POST[ipk]',
        '$_POST[masa_studi]',
        '$_POST[toefl]',
        '$_POST[prestasi]',
        '$_POST[pengurus]'
      )
    ");
  }
  header("Location: penilaian.php");
}
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Input Nilai Mahasiswa</h4>

<div class="card">
<div class="card-body">

<h6 class="mb-3"><?= $m['nama'] ?> (<?= $m['jurusan'] ?>)</h6>

<form method="post">

<div class="row">
<div class="col-md-6 mb-3">
<label>IPK</label>
<input type="number" step="0.01" name="ipk" class="form-control"
value="<?= $nilai['ipk'] ?? '' ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Masa Studi (Tahun)</label>
<input type="number" name="masa_studi" class="form-control"
value="<?= $nilai['masa_studi'] ?? '' ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Skor TOEFL</label>
<input type="number" name="toefl" class="form-control"
value="<?= $nilai['toefl'] ?? '' ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Prestasi Non Akademik</label>
<select name="prestasi" class="form-select" required>
<option value="">-- Pilih --</option>
<option value="5" <?= ($nilai['prestasi_non_akademik']??'')==5?'selected':'' ?>>Internasional</option>
<option value="4" <?= ($nilai['prestasi_non_akademik']??'')==4?'selected':'' ?>>Nasional</option>
<option value="3" <?= ($nilai['prestasi_non_akademik']??'')==3?'selected':'' ?>>Provinsi</option>
<option value="2" <?= ($nilai['prestasi_non_akademik']??'')==2?'selected':'' ?>>Kab/Kota</option>
</select>
</div>

<div class="col-md-6 mb-4">
<label>Keterlibatan Pengurus</label>
<select name="pengurus" class="form-select" required>
<option value="">-- Pilih --</option>
<option value="5" <?= ($nilai['keterlibatan_pengurus']??'')==5?'selected':'' ?>>Pengurus Inti</option>
<option value="3" <?= ($nilai['keterlibatan_pengurus']??'')==3?'selected':'' ?>>Anggota</option>
<option value="1" <?= ($nilai['keterlibatan_pengurus']??'')==1?'selected':'' ?>>Tidak Aktif</option>
</select>
</div>
</div>

<button class="btn btn-success" name="simpan">Simpan</button>
<a href="penilaian.php" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
