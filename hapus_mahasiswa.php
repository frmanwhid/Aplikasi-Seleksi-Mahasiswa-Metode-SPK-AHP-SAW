<?php
include 'config/database.php';
$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM mahasiswa WHERE id='$id'");
header("Location: mahasiswa.php");
