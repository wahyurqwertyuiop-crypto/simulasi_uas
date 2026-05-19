<?php
session_start();
include '../koneksi.php';

/* =========================
   PAGINATION
========================= */

$limit = 5;

$page = isset($_GET['page'])
? $_GET['page']
: 1;

$start = ($page - 1) * $limit;

/* =========================
   SEARCH & FILTER
========================= */

$cari = isset($_GET['cari'])
? $_GET['cari']
: '';

$jurusan = isset($_GET['jurusan'])
? $_GET['jurusan']
: '';

$query = "

SELECT
pendaftaran.*,
users.nama

FROM pendaftaran

JOIN users
ON pendaftaran.user_id = users.id

WHERE users.nama LIKE '%$cari%'
";

/* filter jurusan */

if($jurusan != ''){

$query .= "
AND jurusan='$jurusan'
";

}

/* pagination */

$query .= "
LIMIT $start, $limit
";

$data = mysqli_query($conn,$query);

/* =========================
   STATISTIK
========================= */

$total = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
")
);

$lulus = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE status_kelulusan='Lulus'
")
);

$lunas = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE status_pembayaran='Lunas'
")
);

/* =========================
   CHART JURUSAN
========================= */

$ti = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE jurusan='Teknik Informatika'
")
);

$si = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE jurusan='Sistem Informasi'
")
);

$dkv = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE jurusan='DKV'
")
);

$manajemen = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE jurusan='Manajemen'
")
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<!-- TOASTR -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

<script src=
"https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js">
</script>

<script src=
"https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js">
</script>

<!-- CHART JS -->

<script src=
"https://cdn.jsdelivr.net/npm/chart.js">
</script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins;
}

body{
    background:#f4f7fb;
}

/* =========================
   HEADER
========================= */

.header{

    background:#0d1b2a;

    color:white;

    padding:25px 40px;
}

.container{
    padding:40px;
}

/* =========================
   SEARCH
========================= */

.search-box{

background:white;

padding:25px;

border-radius:20px;

margin-bottom:25px;

box-shadow:
0 5px 20px rgba(0,0,0,.08);
}

.search-box form{

display:flex;

gap:15px;

flex-wrap:wrap;
}

.search-box input,
.search-box select{

flex:1;

padding:15px;

border-radius:12px;

border:1px solid #ddd;
}

.search-box button{

padding:15px 25px;

border:none;

border-radius:12px;

background:#0d1b2a;

color:white;

cursor:pointer;
}

/* =========================
   STATISTIK
========================= */

.stats{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(200px,1fr));

gap:20px;

margin-bottom:30px;
}

.box{

background:white;

padding:30px;

border-radius:20px;

box-shadow:
0 5px 20px rgba(0,0,0,.08);

text-align:center;
}

.box h2{

font-size:40px;

color:#0d1b2a;
}

/* =========================
   CHART
========================= */

.chart-card{

background:white;

padding:30px;

border-radius:25px;

margin-bottom:30px;

box-shadow:
0 5px 20px rgba(0,0,0,.08);
}

/* =========================
   TABLE
========================= */

.card{

background:white;

padding:30px;

border-radius:25px;

box-shadow:
0 5px 20px rgba(0,0,0,.08);
}

table{

width:100%;

border-collapse:collapse;

margin-top:20px;
}

table th{

background:#0d1b2a;

color:white;

padding:15px;
}

table td{

padding:15px;

border-bottom:1px solid #ddd;
}

img{
border-radius:10px;
}

/* =========================
   BUTTON
========================= */

.btn{

display:inline-block;

padding:10px 15px;

border-radius:10px;

text-decoration:none;

color:white;

margin:5px 0;
}

.btn-approve{
background:green;
}

.btn-reject{
background:red;
}

.export-btn{

display:inline-block;

margin-bottom:20px;

padding:15px 20px;

background:green;

color:white;

text-decoration:none;

border-radius:12px;
}

/* =========================
   PAGINATION
========================= */

.page-btn{

display:inline-block;

padding:12px 18px;

background:#0d1b2a;

color:white;

text-decoration:none;

border-radius:10px;

margin-right:10px;
}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

.container{
padding:20px;
}

table{
font-size:12px;
overflow:auto;
display:block;
}

.search-box form{
flex-direction:column;
}

.stats{
grid-template-columns:1fr;
}

}

</style>
</head>
<body>

<div class="header">

<h1>🎓 Admin PMB Dashboard</h1>

</div>

<div class="container">

<!-- SEARCH -->

<div class="search-box">

<form method="GET">

<input type="text"
name="cari"
placeholder="Cari nama mahasiswa...">

<select name="jurusan">

<option value="">
Semua Jurusan
</option>

<option>
Teknik Informatika
</option>

<option>
Sistem Informasi
</option>

<option>
DKV
</option>

<option>
Manajemen
</option>

</select>

<button>
Cari
</button>

</form>

</div>

<!-- CHART -->

<div class="chart-card">

<h2>📊 Statistik Jurusan</h2>

<br>

<canvas id="myChart"></canvas>

</div>

<!-- STATISTIK -->

<div class="stats">

<div class="box">
<h2><?= $total; ?></h2>
<p>Total Pendaftar</p>
</div>

<div class="box">
<h2><?= $lulus; ?></h2>
<p>Mahasiswa Lulus</p>
</div>

<div class="box">
<h2><?= $lunas; ?></h2>
<p>Pembayaran Lunas</p>
</div>

</div>

<!-- TABLE -->

<div class="card">

<h2>Data Pendaftaran Mahasiswa</h2>

<br>

<a class="export-btn"
href="export_excel.php">

📄 Export Excel

</a>

<table>

<tr>

<th>Nama</th>
<th>NIK</th>
<th>Jurusan</th>
<th>Foto</th>
<th>PDF</th>
<th>Status Berkas</th>
<th>Status Pembayaran</th>
<th>Bukti</th>
<th>Aksi</th>

</tr>

<?php while($d = mysqli_fetch_array($data)) { ?>

<tr>

<td><?= $d['nama']; ?></td>

<td><?= $d['nik']; ?></td>

<td><?= $d['jurusan']; ?></td>

<td>

<img
src="../uploads/foto/<?= $d['foto']; ?>"
width="80">

</td>

<td>

<a target="_blank"
href="../uploads/berkas/<?= $d['berkas_pdf']; ?>">

Lihat PDF

</a>

</td>

<td>

<?= $d['status_berkas']; ?>

</td>

<td>

<?= $d['status_pembayaran']; ?>

</td>

<td>

<a target="_blank"
href="../uploads/pembayaran/<?= $d['bukti_pembayaran']; ?>">

Lihat Bukti

</a>

</td>

<td>

<a class="btn btn-approve"
href="approve.php?id=<?= $d['id']; ?>">

Approve

</a>

<br>

<a class="btn btn-reject"
href="reject.php?id=<?= $d['id']; ?>">

Reject

</a>

<br>

<a class="btn btn-approve"
href="lulus.php?id=<?= $d['id']; ?>">

Lulus

</a>

<br>

<a class="btn btn-approve"
href="verifikasi_bayar.php?id=<?= $d['id']; ?>">

Verifikasi

</a>

</td>

</tr>

<?php } ?>

</table>

<!-- PAGINATION -->

<br><br>

<?php

$total_data = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
")
);

$total_page =
ceil($total_data / $limit);

for($i=1; $i <= $total_page; $i++){
?>

<a class="page-btn"
href="?page=<?= $i; ?>">

<?= $i; ?>

</a>

<?php } ?>

</div>

</div>

<!-- CHART SCRIPT -->

<script>

const ctx =
document.getElementById('myChart');

new Chart(ctx, {

type: 'bar',

data: {

labels: [

'Teknik Informatika',
'Sistem Informasi',
'DKV',
'Manajemen'

],

datasets: [{

label: 'Jumlah Mahasiswa',

data: [

<?= $ti; ?>,
<?= $si; ?>,
<?= $dkv; ?>,
<?= $manajemen; ?>

],

borderWidth: 1

}]

},

options: {

responsive: true,

scales: {

y: {

beginAtZero: true

}

}

}

});

</script>

</body>
</html>