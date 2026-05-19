<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE pendaftaran
SET status_berkas='Ditolak'
WHERE id='$id'
");

header("Location: dashboard.php");
?>