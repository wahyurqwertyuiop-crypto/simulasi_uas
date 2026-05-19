<?php
include 'koneksi.php';

if(isset($_POST['register'])){

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];

mysqli_query($conn,"

INSERT INTO users
(nama,email,password,role)

VALUES

(
'$nama',
'$email',
'$password',
'user'
)

");

echo "

<script>

alert('Register Berhasil!');

window.location='login.php';

</script>

";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href=
"https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{

height:100vh;

display:flex;

justify-content:center;
align-items:center;

background:
linear-gradient(
135deg,
#0d1b2a,
#1b263b
);
}

.box{

width:400px;

background:white;

padding:40px;

border-radius:25px;

box-shadow:
0 10px 30px rgba(0,0,0,.2);
}

h1{

text-align:center;

margin-bottom:30px;
}

input{

width:100%;

padding:15px;

margin-bottom:20px;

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

cursor:pointer;
}

</style>
</head>
<body>

<div class="box">

<h1>🎓 Register PMB</h1>

<form method="POST">

<input type="text"
name="nama"
placeholder="Nama"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button name="register">

Register

</button>

</form>

</div>

</body>
</html>