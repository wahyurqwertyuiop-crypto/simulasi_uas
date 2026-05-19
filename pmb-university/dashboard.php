<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];

/* =========================
   AMBIL DATA PENDAFTARAN
========================= */

$cek = mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE user_id='$user[id]'
");

$d = mysqli_fetch_array($cek);

/* STATUS */

$status_berkas =
$d['status_berkas'] ?? 'Belum Upload';

$status_kelulusan =
$d['status_kelulusan'] ?? 'Belum Ada';

$status_pembayaran =
$d['status_pembayaran'] ?? 'Belum Bayar';

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard PMB</title>

<!-- FONT -->

<link href=
"https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<!-- AOS -->

<link rel="stylesheet"
href=
"https://unpkg.com/aos@2.3.1/dist/aos.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f7fb;
    display:flex;
    transition:.3s;
    overflow-x:hidden;
}

/* =========================
   SIDEBAR
========================= */

.sidebar{

    width:260px;
    height:100vh;

    background:#0d1b2a;

    color:white;

    padding:30px;

    transition:.3s;

    position:fixed;

    left:0;
    top:0;

    overflow-y:auto;
}

.sidebar.hide{
    margin-left:-260px;
}

.sidebar h2{

    margin-bottom:40px;

    text-align:center;
}

.sidebar a{

    display:block;

    color:white;

    text-decoration:none;

    padding:15px;

    border-radius:14px;

    margin-bottom:10px;

    transition:.3s;

    font-weight:500;
}

.sidebar a:hover{

    background:#1b263b;

    transform:translateX(5px);
}

/* ACTIVE MENU */

.active{

background:#1b263b;
}

/* =========================
   MAIN
========================= */

.main{

    flex:1;

    padding:40px;

    margin-left:260px;

    transition:.3s;
}

/* =========================
   TOPBAR
========================= */

.topbar{

    background:white;

    padding:25px;

    border-radius:20px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:
    0 5px 20px rgba(0,0,0,.08);

    transition:.3s;
}

/* =========================
   BUTTON
========================= */

#darkBtn{

padding:12px 20px;

border:none;

border-radius:12px;

background:#0d1b2a;

color:white;

cursor:pointer;

font-weight:bold;

transition:.3s;
}

#darkBtn:hover{

transform:translateY(-2px);
}

/* =========================
   SIDEBAR BUTTON
========================= */

#toggleSidebar{

position:fixed;

top:20px;
left:20px;

z-index:1000;

padding:12px 18px;

border:none;

border-radius:12px;

background:gold;

cursor:pointer;

font-size:18px;

box-shadow:
0 5px 15px rgba(0,0,0,.2);
}

/* =========================
   CARDS
========================= */

.cards{

    margin-top:30px;

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:20px;
}

.card{

    background:white;

    padding:30px;

    border-radius:20px;

    box-shadow:
    0 5px 20px rgba(0,0,0,.08);

    transition:.3s;

    min-height:180px;
}

.card:hover{

    transform:translateY(-5px);
}

.card h2{

    margin-bottom:15px;

    color:#0d1b2a;
}

.card p{

font-size:17px;

line-height:1.6;
}

/* =========================
   STATUS COLOR
========================= */

.success{
color:green;
font-weight:bold;
}

.warning{
color:orange;
font-weight:bold;
}

.danger{
color:red;
font-weight:bold;
}

/* =========================
   PROGRESS
========================= */

.progress{

    margin-top:40px;

    background:white;

    padding:30px;

    border-radius:25px;

    box-shadow:
    0 5px 20px rgba(0,0,0,.08);
}

.progress h2{

margin-bottom:25px;
}

.step{

    display:flex;

    align-items:center;

    margin-bottom:20px;
}

.circle{

    width:45px;
    height:45px;

    border-radius:50%;

    background:gold;

    display:flex;

    justify-content:center;
    align-items:center;

    margin-right:20px;

    font-weight:bold;
}

/* =========================
   DARK MODE
========================= */

.dark-mode{

background:#121212;

color:white;
}

.dark-mode .card,
.dark-mode .topbar,
.dark-mode .progress{

background:#1e1e1e;

color:white;
}

.dark-mode .card h2{

color:white;
}

.dark-mode .sidebar{
background:black;
}

.dark-mode #darkBtn{

background:gold;

color:black;
}

/* =========================
   LOADER
========================= */

#loader{

position:fixed;

width:100%;
height:100vh;

background:white;

display:flex;

justify-content:center;
align-items:center;

z-index:9999;
}

.spinner{

width:70px;
height:70px;

border:8px solid #ddd;

border-top:8px solid gold;

border-radius:50%;

animation:spin 1s linear infinite;
}

@keyframes spin{

100%{
transform:rotate(360deg);
}

}

/* =========================
   RESPONSIVE
========================= */

@media(max-width:768px){

.sidebar{
z-index:999;
}

.main{

margin-left:0;

padding:20px;
}

.cards{

grid-template-columns:1fr;
}

.topbar{

flex-direction:column;

gap:20px;

text-align:center;
}

}

</style>
</head>

<body>

<!-- LOADER -->

<div id="loader">

<div class="spinner"></div>

</div>

<!-- TOGGLE -->

<button id="toggleSidebar">

☰

</button>

<!-- SIDEBAR -->

<div class="sidebar">

<h2>🎓 PMB</h2>

<a class="active"
href="dashboard.php">

🏠 Dashboard

</a>

<a href="pendaftaran.php">

📝 Pendaftaran

</a>

<a href="upload_berkas.php">

📂 Upload Berkas

</a>

<a href="ujian.php">

📖 Ujian CBT

</a>

<a href="pengumuman.php">

🎉 Pengumuman

</a>

<a href="pembayaran.php">

💳 Daftar Ulang

</a>

<a href="logout.php">

🚪 Logout

</a>

</div>

<!-- MAIN -->

<div class="main">

<!-- TOPBAR -->

<div class="topbar">

<button id="darkBtn">

🌙 Dark Mode

</button>

<div>

<h1>

Halo,
<?= $user['nama']; ?> 👋

</h1>

<p>
Selamat datang di sistem PMB University
</p>

</div>

<div>

🎓 PMB University

</div>

</div>

<!-- CARDS -->

<div class="cards">

<!-- STATUS BERKAS -->

<div class="card"
data-aos="fade-up">

<h2>📝 Status Berkas</h2>

<p class="
<?= $status_berkas == 'Diterima'
? 'success'
: 'warning';
?>
">

<?= $status_berkas; ?>

</p>

</div>

<!-- UJIAN -->

<div class="card"
data-aos="fade-up">

<h2>📖 Jadwal Ujian</h2>

<p>
20 Mei 2026
</p>

</div>

<!-- PENGUMUMAN -->

<div class="card"
data-aos="fade-up">

<h2>🎉 Pengumuman</h2>

<p class="
<?= $status_kelulusan == 'Lulus'
? 'success'
: 'danger';
?>
">

<?= $status_kelulusan; ?>

</p>

</div>

<!-- PEMBAYARAN -->

<div class="card"
data-aos="zoom-in">

<h2>💳 Pembayaran</h2>

<p class="
<?= $status_pembayaran == 'Lunas'
? 'success'
: 'warning';
?>
">

<?= $status_pembayaran; ?>

</p>

</div>

</div>

<!-- PROGRESS -->

<div class="progress">

<h2>📌 Progress PMB</h2>

<div class="step">

<div class="circle">1</div>

<div>
Pendaftaran Online
</div>

</div>

<div class="step">

<div class="circle">2</div>

<div>
Seleksi Berkas
</div>

</div>

<div class="step">

<div class="circle">3</div>

<div>
Ujian Masuk
</div>

</div>

<div class="step">

<div class="circle">4</div>

<div>
Pengumuman Hasil
</div>

</div>

<div class="step">

<div class="circle">5</div>

<div>
Daftar Ulang
</div>

</div>

<div class="step">

<div class="circle">6</div>

<div>
OSPEK
</div>

</div>

</div>

</div>

<!-- AOS -->

<script src=
"https://unpkg.com/aos@2.3.1/dist/aos.js">
</script>

<script>

AOS.init();

</script>

<!-- DARK MODE -->

<script>

const btn =
document.getElementById("darkBtn");

btn.onclick = function(){

document.body.classList.toggle(
"dark-mode"
);

localStorage.setItem(

"darkMode",

document.body.classList.contains(
"dark-mode"
)

);

};

if(localStorage.getItem(
"darkMode"
) === "true"){

document.body.classList.add(
"dark-mode"
);

}

</script>

<!-- SIDEBAR -->

<script>

const sidebar =
document.querySelector(".sidebar");

const toggleBtn =
document.getElementById("toggleSidebar");

toggleBtn.onclick = function(){

sidebar.classList.toggle("hide");

};

</script>

<!-- LOADER -->

<script>

window.addEventListener("load", function(){

const loader =
document.getElementById("loader");

if(loader){

loader.style.display = "none";

}

});

</script>

</body>
</html>