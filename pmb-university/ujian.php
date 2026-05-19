<?php
session_start();
include 'koneksi.php';

$user = $_SESSION['user'];

$soal = mysqli_query($conn,"
SELECT * FROM soal
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">

<title>CBT Ujian</title>

<style>

body{
    background:#f4f7fb;
    font-family:Poppins;
}

.container{

    width:80%;

    margin:40px auto;

    background:white;

    padding:40px;

    border-radius:25px;

    box-shadow:
    0 10px 30px rgba(0,0,0,.1);
}

.soal{
    margin-bottom:30px;
}

.soal h3{
    margin-bottom:15px;
}

.opsi{
    margin:10px 0;
}

.timer{

    position:fixed;

    top:20px;
    right:20px;

    background:#0d1b2a;

    color:white;

    padding:20px;

    border-radius:15px;

    font-size:20px;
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

<div class="timer">
⏰ <span id="time">10:00</span>
</div>

<div class="container">

<h1>📖 Computer Based Test</h1>

<br>

<form action="proses_ujian.php"
method="POST">

<?php
$no = 1;

while($s = mysqli_fetch_array($soal)){
?>

<div class="soal">

<h3>
<?= $no++; ?>.
<?= $s['pertanyaan']; ?>
</h3>

<div class="opsi">
<input type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="A">

<?= $s['opsi_a']; ?>
</div>

<div class="opsi">
<input type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="B">

<?= $s['opsi_b']; ?>
</div>

<div class="opsi">
<input type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="C">

<?= $s['opsi_c']; ?>
</div>

<div class="opsi">
<input type="radio"
name="jawaban[<?= $s['id']; ?>]"
value="D">

<?= $s['opsi_d']; ?>
</div>

</div>

<?php } ?>

<button>
Submit Ujian
</button>

</form>

</div>

<script>

let time = 600;

setInterval(() => {

    let menit = Math.floor(time / 60);
    let detik = time % 60;

    document.getElementById("time")
    .innerHTML =
    menit + ":" +
    (detik < 10 ? "0"+detik : detik);

    time--;

    if(time < 0){

        alert("Waktu habis!");

        location.href='dashboard.php';
    }

},1000);

</script>

</body>
</html>