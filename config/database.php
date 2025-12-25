<?php
/* ================================
   KONFIGURASI DATABASE
   ================================ */

$host     = "localhost";
$username = "root";       // default XAMPP
$password = "";           // default XAMPP kosong
$database = "spk_ahp_saw";

/* ================================
   KONEKSI MYSQLI
   ================================ */
$conn = mysqli_connect($host, $username, $password, $database);

/* ================================
   CEK KONEKSI
   ================================ */
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

/* ================================
   SET CHARSET (ANTI ERROR AKSEN)
   ================================ */
mysqli_set_charset($conn, "utf8");
?>
