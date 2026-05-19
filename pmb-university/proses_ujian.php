<?php
session_start();
include 'koneksi.php';

$user = $_SESSION['user'];

$jawaban = $_POST['jawaban'];

$nilai = 0;

foreach($jawaban as $id_soal => $pilihan){

    $query = mysqli_query($conn,"
    SELECT * FROM soal
    WHERE id='$id_soal'
    ");

    $soal = mysqli_fetch_array($query);

    if($pilihan == $soal['jawaban']){

        $nilai += 10;
    }
}

mysqli_query($conn,"
INSERT INTO hasil_ujian(
user_id,
nilai
)

VALUES(
'$user[id]',
'$nilai'
)
");

mysqli_query($conn,"
UPDATE pendaftaran
SET nilai_ujian='$nilai'
WHERE user_id='$user[id]'
");

echo "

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
padding:50px;
border-radius:25px;
box-shadow:0 10px 30px rgba(0,0,0,.1);
text-align:center;
}

h1{
font-size:60px;
color:#0d1b2a;
}

a{
display:inline-block;
margin-top:20px;
padding:15px 30px;
background:gold;
text-decoration:none;
color:black;
border-radius:12px;
font-weight:bold;
}

</style>

<div class='box'>

<h2>🎉 Ujian Selesai</h2>

<h1>$nilai</h1>

<p>Nilai berhasil disimpan</p>

<a href='dashboard.php'>
Kembali Dashboard
</a>

</div>

";
?>