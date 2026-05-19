<?php
session_start();
include 'koneksi.php';

$user = $_SESSION['user'];

$data = mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE user_id='$user[id]'
");

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pengumuman</title>

<style>

body{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#f4f7fb;
font-family:Poppins;
}

.box{

background:white;

padding:60px;

border-radius:30px;

text-align:center;

box-shadow:
0 10px 30px rgba(0,0,0,.1);
}

.status{

font-size:50px;

margin:20px 0;
}

.lulus{
color:green;
}

.gagal{
color:red;
}

</style>
</head>
<body>

<div class="box">

<h2>🎓 Pengumuman PMB</h2>

<div class="status
<?= $d['status_kelulusan']
== 'Lulus'
? 'lulus'
: 'gagal';
?>">

<?= $d['status_kelulusan']; ?>

</div>

<p>
Nilai Ujian:
<b>
<?= $d['nilai_ujian']; ?>
</b>
</p>

</div>
<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){

header("Location: login.php");

}

$user = $_SESSION['user'];

$data = mysqli_query($conn,"

SELECT * FROM pendaftaran

WHERE user_id='$user[id]'

");

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Pengumuman PMB</title>

<link href=
"https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{

display:flex;

justify-content:center;
align-items:center;

height:100vh;

background:
linear-gradient(
135deg,
#f4f7fb,
#dfe9f3
);
}

.box{

width:500px;

background:white;

padding:60px;

border-radius:30px;

text-align:center;

box-shadow:
0 10px 40px rgba(0,0,0,.1);

animation:fade .8s ease;
}

@keyframes fade{

from{
opacity:0;
transform:translateY(20px);
}

to{
opacity:1;
transform:translateY(0);
}

}

.box h2{

margin-bottom:20px;

color:#0d1b2a;
}

.status{

font-size:55px;

font-weight:bold;

margin:25px 0;
}

.lulus{
color:green;
}

.gagal{
color:red;
}

.nilai{

margin-top:20px;

font-size:22px;
}

.back{

display:inline-block;

margin-top:30px;

padding:15px 25px;

background:#0d1b2a;

color:white;

text-decoration:none;

border-radius:14px;

transition:.3s;
}

.back:hover{

transform:translateY(-3px);
}

</style>
</head>
<body>

<div class="box">

<h2>🎓 Pengumuman PMB</h2>

<p>
Halo,
<b><?= $user['nama']; ?></b>
</p>

<div class="status
<?= $d['status_kelulusan']
== 'Lulus'
? 'lulus'
: 'gagal';
?>">

<?= $d['status_kelulusan']; ?>

</div>

<div class="nilai">

Nilai Ujian:
<b>
<?= $d['nilai_ujian']; ?>
</b>

</div>

<br>

<p>

<?php

if($d['status_kelulusan']
== 'Lulus'){

echo "
Selamat 🎉
Anda dinyatakan lulus PMB.
";

}else{

echo "
Maaf,
Anda belum dinyatakan lulus.
";

}

?>

</p>

<a class="back"
href="dashboard.php">

⬅ Kembali Dashboard

</a>

</div>

</body>
</html>
</body>
</html>