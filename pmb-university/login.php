<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$cek = mysqli_query($conn,"

SELECT * FROM users

WHERE email='$email'
AND password='$password'

");

if(mysqli_num_rows($cek) > 0){

$data = mysqli_fetch_array($cek);

/* SIMPAN SESSION */

$_SESSION['user'] = $data;

/* CEK ROLE */

if($data['role'] == 'admin'){

header("Location: admin/dashboard.php");

}else{

header("Location: dashboard.php");

}

}else{

echo "

<script>

alert('Email atau Password Salah!');

window.location='login.php';

</script>

";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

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

a{

text-decoration:none;

color:#0d1b2a;

font-weight:bold;
}

.text{

margin-top:20px;

text-align:center;
}

</style>
</head>
<body>

<div class="box">

<h1>🎓 Login PMB</h1>

<form method="POST">

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button name="login">

Login

</button>

</form>

<div class="text">

Belum punya akun?

<a href="register.php">

Daftar

</a>

</div>

</div>

</body>
</html>