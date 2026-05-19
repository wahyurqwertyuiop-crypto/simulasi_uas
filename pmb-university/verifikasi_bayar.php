<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"

UPDATE pendaftaran

SET
status_pembayaran='Lunas',
daftar_ulang='Sudah'

WHERE id='$id'

");

header("Location: dashboard.php");
?>