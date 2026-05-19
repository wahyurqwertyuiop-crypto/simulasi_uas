<?php
include '../koneksi.php';

header(
"Content-type: application/vnd-ms-excel"
);

header(
"Content-Disposition: attachment;
filename=data_mahasiswa.xls"
);

$data = mysqli_query($conn,"
SELECT
pendaftaran.*,
users.nama

FROM pendaftaran

JOIN users
ON pendaftaran.user_id = users.id
");
?>

<table border="1">

<tr>

<th>Nama</th>
<th>NIK</th>
<th>Jurusan</th>
<th>Status</th>

</tr>

<?php while($d =
mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['nama']; ?></td>
<td><?= $d['nik']; ?></td>
<td><?= $d['jurusan']; ?></td>
<td><?= $d['status_kelulusan']; ?></td>

</tr>

<?php } ?>

</table>