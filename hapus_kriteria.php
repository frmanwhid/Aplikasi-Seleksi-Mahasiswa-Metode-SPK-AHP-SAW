<?php
session_start();
include 'config/database.php';

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM kriteria WHERE id='$id'");

$_SESSION['success'] = "Data kriteria berhasil dihapus";
header("Location: kriteria.php");
exit;
