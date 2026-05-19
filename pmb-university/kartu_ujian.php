<?php
session_start();
include 'koneksi.php';

$user = $_SESSION['user'];

$data = mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE user_id='$user[id]'
");

$d = mysqli_fetch_array($data);

$nomor = "PMB2026".$user['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Kartu Ujian</title>

<style>

body{
background:#f4f7fb;
font-family:Poppins;
}

.card{

width:700px;

margin:50px auto;

background:white;

border-radius:25px;

overflow:hidden;

box-shadow:
0 10px 30px rgba(0,0,0,.1);
}

.header{

background:#0d1b2a;

color:white;

padding:30px;

text-align:center;
}

.content{

padding:40px;

display:flex;

justify-content:space-between;
}

.left p{
margin:15px 0;
}

.photo img{

width:140px;
height:180px;

object-fit:cover;

border-radius:15px;
}

.footer{

background:#f4f7fb;

padding:25px;

text-align:center;
}

button{

padding:15px 30px;

border:none;

border-radius:12px;

background:gold;

font-weight:bold;

cursor:pointer;
}

</style>
</head>
<body>

<div class="card">

<div class="header">

<h1>🎓 KARTU PESERTA UJIAN</h1>

<h3>PMB UNIVERSITY 2026</h3>

</div>

<div class="content">

<div class="left">

<p>
<b>Nama:</b>
<?= $user['nama']; ?>
</p>

<p>
<b>No Ujian:</b>
<?= $nomor; ?>
</p>

<p>
<b>Jurusan:</b>
<?= $d['jurusan']; ?>
</p>

<p>
<b>Asal Sekolah:</b>
<?= $d['asal_sekolah']; ?>
</p>

<p>
<b>Jadwal:</b>
20 Mei 2026
</p>

</div>

<div class="photo">

<img src="
uploads/foto/<?= $d['foto']; ?>
">

</div>

</div>

<div class="footer">

<button onclick="window.print()">
🖨️ Print Kartu
</button>

</div>

</div>

</body>
</html>