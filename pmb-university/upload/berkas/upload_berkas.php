<?php
session_start();
include 'koneksi.php';

$user = $_SESSION['user'];

if(isset($_POST['upload'])){

    $nik = $_POST['nik'];
    $asal = $_POST['asal'];
    $jurusan = $_POST['jurusan'];

    $foto = $_FILES['foto']['name'];
    $tmpFoto = $_FILES['foto']['tmp_name'];

    $pdf = $_FILES['pdf']['name'];
    $tmpPdf = $_FILES['pdf']['tmp_name'];

    move_uploaded_file(
        $tmpFoto,
        "uploads/foto/".$foto
    );

    move_uploaded_file(
        $tmpPdf,
        "uploads/berkas/".$pdf
    );

    mysqli_query($conn,"
    
    INSERT INTO pendaftaran(
        user_id,
        nik,
        asal_sekolah,
        jurusan,
        foto,
        berkas_pdf
    )

    VALUES(
        '$user[id]',
        '$nik',
        '$asal',
        '$jurusan',
        '$foto',
        '$pdf'
    )

    ");

    echo "
    <script>
        alert('Upload berhasil!');
        window.location='dashboard.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">

<title>Upload Berkas</title>

<style>

body{
    background:#f4f7fb;
    font-family:Poppins;
}

.container{

    width:600px;

    margin:50px auto;

    background:white;

    padding:40px;

    border-radius:25px;

    box-shadow:
    0 10px 30px rgba(0,0,0,.1);
}

h1{
    margin-bottom:30px;
}

.input-box{
    margin-bottom:20px;
}

input, select{

    width:100%;

    padding:15px;

    border-radius:12px;

    border:1px solid #ddd;
}

button{

    width:100%;

    padding:15px;

    border:none;

    border-radius:12px;

    background:#0d1b2a;

    color:white;

    font-size:16px;

    cursor:pointer;
}

button:hover{
    background:#1b263b;
}

</style>
</head>
<body>

<div class="container">

<h1>📂 Upload Berkas PMB</h1>

<form method="POST"
enctype="multipart/form-data">

<div class="input-box">
<input type="text"
name="nik"
placeholder="NIK"
required>
</div>

<div class="input-box">
<input type="text"
name="asal"
placeholder="Asal Sekolah"
required>
</div>

<div class="input-box">

<select name="jurusan">

<option>Teknik Informatika</option>
<option>Sistem Informasi</option>
<option>DKV</option>
<option>Manajemen</option>

</select>

</div>

<div class="input-box">
<input type="file"
name="foto"
required>
</div>

<div class="input-box">
<input type="file"
name="pdf"
required>
</div>

<button name="upload">
Upload Berkas
</button>

</form>

</div>

</body>
</html>