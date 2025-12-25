<?php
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

usort($hasil, function($a,$b){
  return $b['nilai'] <=> $a['nilai'];
});
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cetak Hasil Seleksi</title>
<style>
body{
  font-family:Arial, Helvetica, sans-serif;
}
h2{
  text-align:center;
  margin-bottom:5px;
}
p{
  text-align:center;
  margin-top:0;
  font-size:13px;
}
table{
  width:100%;
  border-collapse:collapse;
  margin-top:20px;
}
th, td{
  border:1px solid #000;
  padding:8px;
}
th{
  background:#f0f0f0;
}
.text-center{
  text-align:center;
}
@media print{
  body{
    margin:0;
  }
}
</style>
</head>

<body onload="window.print()">

<h2>HASIL SELEKSI MAHASISWA TERBAIK</h2>
<p>Sistem Pendukung Keputusan Metode AHP & SAW</p>

<table>
<tr class="text-center">
  <th>No</th>
  <th>Nama Mahasiswa</th>
  <th>Nilai Preferensi</th>
  <th>Peringkat</th>
</tr>

<?php
$no = 1;
$rank = 1;
foreach($hasil as $h){
  echo "<tr>
    <td class='text-center'>$no</td>
    <td>{$h['nama']}</td>
    <td class='text-center'>".round($h['nilai'],4)."</td>
    <td class='text-center'>$rank</td>
  </tr>";
  $no++;
  $rank++;
}
?>

</table>

</body>
</html>
