<?php
include 'components/head.php';
include 'config/database.php';
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Seleksi Mahasiswa (Metode SAW)</h4>

<?php
/* =============================
   AMBIL BOBOT AHP
============================= */
$bobot = [];
$qw = mysqli_query($conn,"
  SELECT k.nama_kriteria, b.bobot
  FROM ahp_bobot b
  JOIN kriteria k ON b.kriteria_id = k.id
  ORDER BY k.id ASC
");
while($w = mysqli_fetch_assoc($qw)){
  $bobot[] = $w;
}

/* =============================
   AMBIL DATA PENILAIAN
============================= */
$data = [];
$qm = mysqli_query($conn,"
  SELECT m.nama,
         p.ipk, p.masa_studi, p.toefl,
         p.prestasi_non_akademik, p.keterlibatan_pengurus
  FROM penilaian_mahasiswa p
  JOIN mahasiswa m ON p.mahasiswa_id = m.id
");
while($d=mysqli_fetch_assoc($qm)){
  $data[] = $d;
}

/* =============================
   NILAI MAX & MIN
============================= */
$max = [
  'ipk' => max(array_column($data,'ipk')),
  'toefl' => max(array_column($data,'toefl')),
  'prestasi_non_akademik' => max(array_column($data,'prestasi_non_akademik')),
  'keterlibatan_pengurus' => max(array_column($data,'keterlibatan_pengurus'))
];
$min = [
  'masa_studi' => min(array_column($data,'masa_studi'))
];
?>

<!-- =======================
     TABEL 1: BOBOT
======================= -->
<div class="card mb-4">
<div class="card-body">
<h6># Bobot Preferensi (W)</h6>

<table class="table table-bordered text-center">
<tr>
  <th>Kriteria</th>
  <th>Bobot (W)</th>
</tr>
<?php foreach($bobot as $i=>$w): ?>
<tr>
  <td>K<?= $i+1 ?> (<?= $w['nama_kriteria'] ?>)</td>
  <td><?= round($w['bobot'],4) ?></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>

<!-- =======================
     TABEL 2: MATRKS KEPUTUSAN
======================= -->
<div class="card mb-4">
<div class="card-body">
<h6># Matriks Keputusan (X)</h6>

<table class="table table-bordered text-center">
<tr>
<th>No</th><th>Nama</th>
<th>K1</th><th>K2</th><th>K3</th><th>K4</th><th>K5</th>
</tr>

<?php $no=1; foreach($data as $d): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['ipk'] ?></td>
<td><?= $d['masa_studi'] ?></td>
<td><?= $d['toefl'] ?></td>
<td><?= $d['prestasi_non_akademik'] ?></td>
<td><?= $d['keterlibatan_pengurus'] ?></td>
</tr>
<?php endforeach; ?>

<tr class="table-secondary">
<td colspan="2"><b>MAX</b></td>
<td><?= $max['ipk'] ?></td>
<td>-</td>
<td><?= $max['toefl'] ?></td>
<td><?= $max['prestasi_non_akademik'] ?></td>
<td><?= $max['keterlibatan_pengurus'] ?></td>
</tr>

<tr class="table-secondary">
<td colspan="2"><b>MIN</b></td>
<td>-</td>
<td><?= $min['masa_studi'] ?></td>
<td>-</td>
<td>-</td>
<td>-</td>
</tr>
</table>
</div>
</div>

<!-- =======================
     TABEL 3: NORMALISASI
======================= -->
<div class="card mb-4">
<div class="card-body">
<h6># Matriks Ternormalisasi (R)</h6>

<table class="table table-bordered text-center">
<tr>
<th>No</th><th>Nama</th>
<th>K1</th><th>K2</th><th>K3</th><th>K4</th><th>K5</th>
</tr>

<?php
$R=[];
$no=1;
foreach($data as $i=>$d):
$R[$i][0] = $d['ipk'] / $max['ipk'];
$R[$i][1] = $min['masa_studi'] / $d['masa_studi'];
$R[$i][2] = $d['toefl'] / $max['toefl'];
$R[$i][3] = $d['prestasi_non_akademik'] / $max['prestasi_non_akademik'];
$R[$i][4] = $d['keterlibatan_pengurus'] / $max['keterlibatan_pengurus'];
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<?php for($j=0;$j<5;$j++): ?>
<td><?= round($R[$i][$j],4) ?></td>
<?php endfor; ?>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>

<!-- =======================
     TABEL 4: PERHITUNGAN V
======================= -->
<div class="card mb-4">
<div class="card-body">
<h6># Perhitungan Nilai Preferensi (V)</h6>

<table class="table table-bordered text-center">
<tr>
<th>No</th><th>Nama</th>
<th>K1</th><th>K2</th><th>K3</th><th>K4</th><th>K5</th>
</tr>

<?php
$V=[];
$no=1;
foreach($R as $i=>$r):
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $data[$i]['nama'] ?></td>
<?php
for ($j = 0; $j < count($bobot); $j++) {
    if (!isset($r[$j]) || !isset($bobot[$j]['bobot'])) {
        $val = 0;
    } else {
        $val = $r[$j] * $bobot[$j]['bobot'];
    }
    $V[$i][] = $val;
    echo "<td>" . round($val, 4) . "</td>";
}

?>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>

<!-- =======================
     TABEL 5: NILAI AKHIR
======================= -->
<div class="card mb-4">
<div class="card-body">
<h6># Nilai Preferensi Akhir</h6>

<table class="table table-bordered text-center">
<tr>
<th>No</th><th>Nama</th><th>Nilai Preferensi</th>
</tr>

<?php
$no=1;
foreach($V as $i=>$v):
$hasil = array_sum($v);
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $data[$i]['nama'] ?></td>
<td><b><?= round($hasil,4) ?></b></td>
</tr>
<?php endforeach; ?>

</table>
</div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
