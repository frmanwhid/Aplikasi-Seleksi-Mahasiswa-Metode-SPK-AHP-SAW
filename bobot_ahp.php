<?php
include 'components/head.php';
include 'config/database.php';

/* =================================================
   AMBIL DATA KRITERIA
================================================= */
$kriteria = [];
$q = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($q)) {
    $kriteria[] = $row;
}
$n = count($kriteria);

if ($n < 2) {
    die("<div class='alert alert-danger'>Minimal harus ada 2 kriteria</div>");
}

/* =================================================
   SIMPAN MATRIKS PERBANDINGAN
================================================= */
if (isset($_POST['simpan'])) {

    mysqli_query($conn, "TRUNCATE ahp_pairwise");

    for ($i = 0; $i < $n; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {

            $nilai = (float) $_POST['nilai'][$i][$j];
            $id1 = $kriteria[$i]['id'];
            $id2 = $kriteria[$j]['id'];

            // nilai asli
            mysqli_query($conn, "
                INSERT INTO ahp_pairwise (kriteria1, kriteria2, nilai)
                VALUES ($id1, $id2, $nilai)
            ");

            // nilai kebalikan
            mysqli_query($conn, "
                INSERT INTO ahp_pairwise (kriteria1, kriteria2, nilai)
                VALUES ($id2, $id1, " . (1 / $nilai) . ")
            ");
        }
    }
}

/* =================================================
   BENTUK MATRIKS AHP
================================================= */
$mat = [];
for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {

        if ($i == $j) {
            $mat[$i][$j] = 1;
        } else {
            $id1 = $kriteria[$i]['id'];
            $id2 = $kriteria[$j]['id'];

            $q = mysqli_query($conn, "
                SELECT nilai FROM ahp_pairwise
                WHERE kriteria1 = $id1 AND kriteria2 = $id2
            ");

            if ($d = mysqli_fetch_assoc($q)) {
                $mat[$i][$j] = $d['nilai'];
            } else {
                $mat[$i][$j] = 1;
            }
        }
    }
}

/* =================================================
   TOTAL KOLOM
================================================= */
$sumCol = array_fill(0, $n, 0);
for ($j = 0; $j < $n; $j++) {
    for ($i = 0; $i < $n; $i++) {
        $sumCol[$j] += $mat[$i][$j];
    }
}

/* =================================================
   NORMALISASI & BOBOT
================================================= */
$norm = [];
$bobot = array_fill(0, $n, 0);

for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $n; $j++) {
        $norm[$i][$j] = $mat[$i][$j] / $sumCol[$j];
        $bobot[$i] += $norm[$i][$j];
    }
    $bobot[$i] /= $n;
}

/* =================================================
   LAMBDA MAX, CI, CR
================================================= */
$lambda = 0;
for ($j = 0; $j < $n; $j++) {
    $lambda += $sumCol[$j] * $bobot[$j];
}

if ($n < 3) {
    $CI = 0;
    $CR = 0;
    $status = "<span class='text-warning'>CR tidak dihitung</span>";
} else {
    $CI = ($lambda - $n) / ($n - 1);

    $RI = [
        1 => 0, 2 => 0, 3 => 0.58, 4 => 0.90,
        5 => 1.12, 6 => 1.24, 7 => 1.32,
        8 => 1.41, 9 => 1.45
    ];

    $CR = $CI / $RI[$n];
    $status = ($CR < 0.1)
        ? "<span class='text-success'>Konsisten</span>"
        : "<span class='text-danger'>Tidak Konsisten</span>";
}

/* =================================================
   SIMPAN BOBOT
================================================= */
mysqli_query($conn, "TRUNCATE ahp_bobot");
for ($i = 0; $i < $n; $i++) {
    mysqli_query($conn, "
        INSERT INTO ahp_bobot (kriteria_id, bobot)
        VALUES (" . $kriteria[$i]['id'] . ", " . $bobot[$i] . ")
    ");
}
?>

<body>
<?php include 'components/sidebar.php'; ?>
<div class="main-content" id="page-content">
<?php include 'components/navbar.php'; ?>

<h4 class="mb-3">Perhitungan BOBOT dengan AHP</h4>

<div class="row">
<!-- ================= INPUT ================= -->
<div class="col-md-9">
<div class="card mb-4">
<div class="card-body">

<form method="post">
<table class="table table-bordered text-center align-middle">
<thead class="table-light">
<tr>
<th>Kriteria</th>
<?php foreach ($kriteria as $k): ?>
<th><?= $k['nama_kriteria'] ?></th>
<?php endforeach; ?>
</tr>
</thead>
<tbody>

<?php for ($i = 0; $i < $n; $i++): ?>
<tr>
<th><?= $kriteria[$i]['nama_kriteria'] ?></th>

<?php for ($j = 0; $j < $n; $j++): ?>
<td>
<?php if ($i == $j): ?>
<input class="form-control text-center" value="1" readonly>

<?php elseif ($i < $j): ?>
<select name="nilai[<?= $i ?>][<?= $j ?>]" class="form-select">
<?php for ($x = 1; $x <= 9; $x++): ?>
<option value="<?= $x ?>"><?= $x ?></option>
<?php endfor; ?>
</select>

<?php else: ?>
<input class="form-control text-center"
       value="<?= round(1 / $mat[$j][$i], 2) ?>" readonly>
<?php endif; ?>
</td>
<?php endfor; ?>

</tr>
<?php endfor; ?>

</tbody>
</table>

<button name="simpan" class="btn btn-primary">
  <i class="bi bi-save"></i> Simpan Matriks
</button>
</form>

</div>
</div>
</div>

<!-- ================= SKALA ================= -->
<div class="col-md-3">
<div class="card">
<div class="card-body">
<h6>Skala Kepentingan</h6>
<ol class="mb-0">
<li>Sama penting</li>
<li>Mendekati sedikit lebih penting</li>
<li>Sedikit lebih penting</li>
<li>Mendekati lebih penting</li>
<li>Lebih penting</li>
<li>Mendekati sangat penting</li>
<li>Sangat penting</li>
<li>Mendekati mutlak</li>
<li>Mutlak sangat penting</li>
</ol>
</div>
</div>
</div>
</div>

<!-- ================= MATRIKS ================= -->
<div class="card mb-4">
<div class="card-body">
<h6 class="mb-3">Matriks Berpasangan</h6>

<div class="table-responsive">
<table class="table table-bordered table-sm text-center text-nowrap align-middle">

<thead class="table-light">
<tr>
<th>Kriteria</th>
<?php foreach ($kriteria as $k): ?>
<th><?= $k['nama_kriteria'] ?></th>
<?php endforeach; ?>
</tr>
</thead>

<tbody>
<?php for ($i = 0; $i < $n; $i++): ?>
<tr>
<th class="text-start"><?= $kriteria[$i]['nama_kriteria'] ?></th>
<?php for ($j = 0; $j < $n; $j++): ?>
<td><?= number_format($mat[$i][$j], 3) ?></td>
<?php endfor; ?>
</tr>
<?php endfor; ?>
</tbody>

</table>
</div>

</div>
</div>
<!-- ================= NORMALISASI ================= -->
<div class="card mb-4">
<div class="card-body">
<h6 class="mb-3">Eigen Vektor Normalisasi</h6>

<div class="table-responsive">
<table class="table table-bordered table-sm text-center text-nowrap align-middle">

<thead class="table-light">
<tr>
<th>Kriteria</th>
<?php foreach ($kriteria as $k): ?>
<th><?= $k['nama_kriteria'] ?></th>
<?php endforeach; ?>
</tr>
</thead>

<tbody>
<?php for ($i = 0; $i < $n; $i++): ?>
<tr>
<th class="text-start"><?= $kriteria[$i]['nama_kriteria'] ?></th>
<?php for ($j = 0; $j < $n; $j++): ?>
<td><?= number_format($norm[$i][$j], 3) ?></td>
<?php endfor; ?>
</tr>
<?php endfor; ?>
</tbody>

</table>
</div>

</div>
</div>


<!-- ================= HASIL ================= -->
<div class="card">
<div class="card-body">
<h6>Hasil Perhitungan AHP</h6>
<p><b>Vektor Prioritas:</b>
<?php foreach ($bobot as $b) echo round($b, 3) . " | "; ?>
</p>
<p><b>Lambda Max:</b> <?= round($lambda, 4) ?></p>
<p><b>CI:</b> <?= round($CI, 4) ?></p>
<p><b>CR:</b> <?= round($CR, 4) ?></p>
<p><b>Konsistensi:</b> <?= $status ?></p>
</div>
</div>

<?php include 'components/footer.php'; ?>
</div>
</body>
