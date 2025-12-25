<?php
include 'components/head.php';
include 'config/database.php';

/* ======================
   AMBIL BOBOT AHP
====================== */
$bobot = [];
$q = mysqli_query($conn,"SELECT * FROM ahp_bobot");
while($d = mysqli_fetch_assoc($q)){
  $bobot[$d['kriteria_id']] = $d['bobot'];
}

/* ======================
   AMBIL KRITERIA
====================== */
$kriteria = [];
$qk = mysqli_query($conn,"SELECT * FROM kriteria");
while($k = mysqli_fetch_assoc($qk)){
  $kriteria[] = $k;
}

/* ======================
   CARI MAX & MIN
====================== */
$max = [];
$min = [];
foreach($kriteria as $k){
  $id = $k['id'];
  $q2 = mysqli_query($conn,"
    SELECT MAX(nilai) AS max_nilai, MIN(nilai) AS min_nilai
    FROM nilai_mahasiswa
    WHERE kriteria_id = $id
  ");
  $d = mysqli_fetch_assoc($q2);
  $max[$id] = $d['max_nilai'];
  $min[$id] = $d['min_nilai'];
}

/* ======================
   HITUNG SAW
====================== */
$hasil = [];
$mhs = mysqli_query($conn,"SELECT * FROM mahasiswa");

while($m = mysqli_fetch_assoc($mhs)){
  $total = 0;

  foreach($kriteria as $k){
    $idk = $k['id'];

    $qnilai = mysqli_query($conn,"
      SELECT nilai FROM nilai_mahasiswa
      WHERE mahasiswa_id = $m[id] AND kriteria_id = $idk
    ");
    $n = mysqli_fetch_assoc($qnilai);

    if(!$n || $n['nilai'] == 0) continue;

    if($k['tipe'] == 'benefit'){
      $r = $n['nilai'] / $max[$idk];
    } else {
      $r = $min[$idk] / $n['nilai'];
    }

    $total += $r * ($bobot[$idk] ?? 0);
  }

  $hasil[] = [
    'nama' => $m['nama'],
    'nilai' => $total
  ];
}

/* ======================
   RANKING
====================== */
usort($hasil, function($a,$b){
  return $b['nilai'] <=> $a['nilai'];
});
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Peringkat Mahasiswa Terbaik</h4>

<div class="card">
  <div class="card-body">

    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-end mb-3">
      <a href="cetak_hasil.php" target="_blank" class="btn btn-success me-2">
        <i class="bi bi-printer"></i> Cetak
      </a>
      <a href="export_excel.php" class="btn btn-primary">
        <i class="bi bi-file-earmark-excel"></i> Export Excel
      </a>
    </div>

    <!-- Tabel -->
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-light">
        <tr class="text-center">
          <th>No</th>
          <th>Nama Mahasiswa</th>
          <th>Nilai Preferensi</th>
          <th>Peringkat</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $rank = 1;
        foreach($hasil as $h){
          echo "<tr>
            <td class='text-center'>$no</td>
            <td>{$h['nama']}</td>
            <td class='text-center'>".round($h['nilai'],4)."</td>
            <td class='text-center'><span class='badge bg-success'>#$rank</span></td>
          </tr>";
          $no++;
          $rank++;
        }
        ?>
      </tbody>
    </table>

  </div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
