<?php
session_start();
include 'koneksi.php';

$user = $_SESSION['user'];

if(isset($_POST['upload'])){

    $bukti = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "uploads/pembayaran/".$bukti
    );

    mysqli_query($conn,"
    
    UPDATE pendaftaran

    SET
    bukti_pembayaran='$bukti',
    status_pembayaran='Menunggu Verifikasi'

    WHERE user_id='$user[id]'
    
    ");

    echo "
    <script>
        alert('Bukti pembayaran berhasil diupload!');
        window.location='dashboard.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>

<style>

body{
background:#f4f7fb;
font-family:Poppins;
}

.container{

width:500px;

margin:80px auto;

background:white;

padding:40px;

border-radius:25px;

box-shadow:
0 10px 30px rgba(0,0,0,.1);
}

h1{
margin-bottom:20px;
}

.payment-box{

background:#0d1b2a;

color:white;

padding:25px;

border-radius:20px;

margin-bottom:30px;
}

.payment-box h2{
margin-bottom:10px;
}

.input-box{
margin-bottom:20px;
}

input{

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

background:gold;

font-weight:bold;

cursor:pointer;
}

</style>
</head>
<body>

<div class="container">

<h1>💳 Pembayaran Daftar Ulang</h1>

<div class="payment-box">

<h2>Transfer ke:</h2>

<p>
BANK BCA
</p>

<p>
1234567890
</p>

<p>
a.n PMB UNIVERSITY
</p>

<br>

<h3>
Nominal:
Rp 2.500.000
</h3>

</div>

<form method="POST"
enctype="multipart/form-data">

<div class="input-box">

<input type="file"
name="bukti"
required>

</div>

<button name="upload">
Upload Bukti Pembayaran
</button>

</form>

</div>

</body>
</html>